<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$errors = [];
$edit = null;
$positions = ['Goalkeeper', 'Defender', 'Midfielder', 'Forward'];
$position = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['player_id'] ?? 0);

    if ($action === 'delete') {
        $stmt = $pdo->prepare('SELECT profile_picture FROM players WHERE player_id = :id');
        $stmt->execute(['id' => $id]);
        $oldPicture = $stmt->fetchColumn();
        $stmt = $pdo->prepare('DELETE FROM players WHERE player_id = :id');
        $stmt->execute(['id' => $id]);
        delete_club_image($oldPicture ?: null, 'players');
        flash('success', 'Player deleted.');
        redirect('players.php');
    }

    $name = trim($_POST['full_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $jersey = filter_var($_POST['jersey_no'] ?? '', FILTER_VALIDATE_INT);
    $dob = $_POST['dob'] ?? '';
    $newPicture = null;

    if ($name === '') $errors[] = 'Player name is required.';
    if (!in_array($position, $positions, true)) $errors[] = 'Choose a valid player position.';
    if ($jersey === false || $jersey < 1 || $jersey > 99) $errors[] = 'Jersey number must be between 1 and 99.';
    if ($dob !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob) || $dob > date('Y-m-d'))) $errors[] = 'Enter a valid date of birth that is not in the future.';

    if (!$errors) {
        try {
            $newPicture = upload_club_image('profile_picture', 'players');

            if ($action === 'update') {
                $stmt = $pdo->prepare('SELECT profile_picture FROM players WHERE player_id=:id');
                $stmt->execute(['id' => $id]);
                $oldPicture = $stmt->fetchColumn();

                if ($newPicture) {
                    $stmt = $pdo->prepare('UPDATE players SET full_name=:name, position=:position, jersey_no=:jersey, dob=:dob, profile_picture=:picture WHERE player_id=:id');
                    $stmt->execute(['name'=>$name, 'position'=>$position, 'jersey'=>$jersey, 'dob'=>$dob ?: null, 'picture'=>$newPicture, 'id'=>$id]);
                    delete_club_image($oldPicture ?: null, 'players');
                } else {
                    $stmt = $pdo->prepare('UPDATE players SET full_name=:name, position=:position, jersey_no=:jersey, dob=:dob WHERE player_id=:id');
                    $stmt->execute(['name'=>$name, 'position'=>$position, 'jersey'=>$jersey, 'dob'=>$dob ?: null, 'id'=>$id]);
                }
                flash('success', 'Player updated.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO players (full_name, position, jersey_no, dob, profile_picture, created_by) VALUES (:name,:position,:jersey,:dob,:picture,:user)');
                $stmt->execute(['name'=>$name, 'position'=>$position, 'jersey'=>$jersey, 'dob'=>$dob ?: null, 'picture'=>$newPicture, 'user'=>current_user_id()]);
                flash('success', 'Player added.');
            }
            redirect('players.php');
        } catch (RuntimeException $ex) {
            if ($newPicture) delete_club_image($newPicture, 'players');
            $errors[] = $ex->getMessage();
        } catch (PDOException $ex) {
            if ($newPicture) delete_club_image($newPicture, 'players');
            $errors[] = 'That jersey number is already in use, or the database needs the image-column update.';
        }
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM players WHERE player_id=:id');
    $stmt->execute(['id'=>(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM players WHERE full_name LIKE :q OR position LIKE :q ORDER BY player_id DESC');
    $stmt->execute(['q'=>'%' . $q . '%']);
    $rows = $stmt->fetchAll();
} else {
    $rows = $pdo->query('SELECT * FROM players ORDER BY player_id DESC')->fetchAll();
}
$pageTitle = 'Players';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">SQUAD</p><h1>Players</h1></div></div>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<section class="panel">
    <h2><?= $edit ? 'Edit player' : 'Add a player' ?></h2>
    <form method="post" class="form-grid" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
        <?php if ($edit): ?><input type="hidden" name="player_id" value="<?= (int)$edit['player_id'] ?>"><?php endif; ?>
        <label>Full name<input name="full_name" required value="<?= e($edit['full_name'] ?? '') ?>"></label>
        <label>Position
            <select name="position" required>
                <option value="" disabled <?= $position === '' && empty($edit['position']) ? 'selected' : '' ?>>Choose a position</option>
                <?php foreach ($positions as $option): ?>
                    <option value="<?= e($option) ?>" <?= ($position !== '' ? $position : ($edit['position'] ?? '')) === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Jersey number<input type="number" name="jersey_no" min="1" max="99" required value="<?= e(isset($edit['jersey_no']) ? (string)$edit['jersey_no'] : '') ?>"></label>
        <label>Date of birth<input type="date" name="dob" max="<?= date('Y-m-d') ?>" value="<?= e($edit['dob'] ?? '') ?>"></label>
        <label class="file-field">Player profile picture
            <input type="file" name="profile_picture" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <small>Optional. JPG, PNG or WEBP; maximum 3 MB. Leave empty to keep the current picture.</small>
        </label>
        <?php if ($edit && !empty($edit['profile_picture'])): ?>
            <div class="current-image"><span>Current picture</span><img src="assets/images/players/<?= e($edit['profile_picture']) ?>" alt="Current player profile picture"></div>
        <?php endif; ?>
        <div class="form-actions"><button type="submit"><?= $edit ? 'Save changes' : 'Add player' ?></button><?php if ($edit): ?><a class="button secondary" href="players.php">Cancel</a><?php endif; ?></div>
    </form>
</section>
<section class="panel">
    <div class="table-heading"><h2>Player list</h2>
        <form method="get" class="search-form" onsubmit="return false;"><input id="playerSearch" name="q" placeholder="Search players..." value="<?= e($q) ?>" autocomplete="off"><button type="submit">Search</button></form>
    </div>
    <p id="searchMessage" class="search-message" aria-live="polite">Type a name or position to search instantly.</p>
    <div class="table-wrap"><table><thead><tr><th>Picture</th><th>Name</th><th>Position</th><th>Jersey</th><th>Date of birth</th><th>Actions</th></tr></thead><tbody id="playersTableBody">
    <?php foreach ($rows as $row): ?><tr>
        <td><img class="avatar" src="assets/images/players/<?= e($row['profile_picture'] ?: 'default.svg') ?>" alt="<?= e($row['full_name']) ?> profile picture"></td>
        <td><?= e($row['full_name']) ?></td><td><?= e($row['position']) ?></td><td><?= (int)$row['jersey_no'] ?></td><td><?= e($row['dob'] ?? '') ?></td>
        <td class="row-actions"><a href="players.php?edit=<?= (int)$row['player_id'] ?>">Edit</a>
        <form method="post" onsubmit="return confirm('Delete this player?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="player_id" value="<?= (int)$row['player_id'] ?>"><button class="link danger">Delete</button></form></td>
    </tr><?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6">No players found.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
