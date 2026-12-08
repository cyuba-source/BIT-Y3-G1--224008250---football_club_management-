<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$errors = [];
$edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['match_id'] ?? 0);
    if ($action === 'delete') {
        $stmt = $pdo->prepare('SELECT opponent_logo FROM matches WHERE match_id=:id');
        $stmt->execute(['id'=>$id]);
        $oldLogo = $stmt->fetchColumn();
        $stmt = $pdo->prepare('DELETE FROM matches WHERE match_id=:id');
        $stmt->execute(['id'=>$id]);
        delete_club_image($oldLogo ?: null, 'teams');
        flash('success', 'Match deleted.');
        redirect('matches.php');
    }

    $opponent = trim($_POST['opponent'] ?? '');
    $date = $_POST['match_date'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    $result = trim($_POST['result'] ?? '');
    $newLogo = null;
    if ($opponent === '') $errors[] = 'Opponent is required.';
    if ($date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) $errors[] = 'A valid match date is required.';
    if ($venue === '') $errors[] = 'Venue is required.';
    if ($result === '') $errors[] = 'Result is required (e.g. 2-1 or Pending).';

    if (!$errors) {
        try {
            $newLogo = upload_club_image('opponent_logo', 'teams');
            if ($action === 'update') {
                $stmt = $pdo->prepare('SELECT opponent_logo FROM matches WHERE match_id=:id');
                $stmt->execute(['id'=>$id]);
                $oldLogo = $stmt->fetchColumn();

                if ($newLogo) {
                    $stmt = $pdo->prepare('UPDATE matches SET opponent=:opponent, match_date=:date, venue=:venue, result=:result, opponent_logo=:logo WHERE match_id=:id');
                    $stmt->execute(['opponent'=>$opponent,'date'=>$date,'venue'=>$venue,'result'=>$result,'logo'=>$newLogo,'id'=>$id]);
                    delete_club_image($oldLogo ?: null, 'teams');
                } else {
                    $stmt = $pdo->prepare('UPDATE matches SET opponent=:opponent, match_date=:date, venue=:venue, result=:result WHERE match_id=:id');
                    $stmt->execute(['opponent'=>$opponent,'date'=>$date,'venue'=>$venue,'result'=>$result,'id'=>$id]);
                }
                flash('success', 'Match updated.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO matches (opponent, match_date, venue, result, opponent_logo, created_by) VALUES (:opponent,:date,:venue,:result,:logo,:user)');
                $stmt->execute(['opponent'=>$opponent,'date'=>$date,'venue'=>$venue,'result'=>$result,'logo'=>$newLogo,'user'=>current_user_id()]);
                flash('success', 'Match added.');
            }
            redirect('matches.php');
        } catch (RuntimeException $ex) {
            if ($newLogo) delete_club_image($newLogo, 'teams');
            $errors[] = $ex->getMessage();
        } catch (PDOException $ex) {
            if ($newLogo) delete_club_image($newLogo, 'teams');
            $errors[] = 'Could not save the match. Make sure the database image-column update has been imported.';
        }
    }
}
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM matches WHERE match_id=:id');
    $stmt->execute(['id'=>(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$rows = $pdo->query('SELECT * FROM matches ORDER BY match_date DESC, match_id DESC')->fetchAll();
$pageTitle = 'Matches';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">FIXTURES & RESULTS</p><h1>Matches</h1></div></div>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<section class="panel">
<h2><?= $edit ? 'Edit match' : 'Add a match' ?></h2>
<form method="post" class="form-grid" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
<?php if ($edit): ?><input type="hidden" name="match_id" value="<?= (int)$edit['match_id'] ?>"><?php endif; ?>
<label>Opponent team<input name="opponent" required value="<?= e($edit['opponent'] ?? '') ?>"></label>
<label>Match date<input type="date" name="match_date" required value="<?= e($edit['match_date'] ?? '') ?>"></label>
<label>Venue<input name="venue" required value="<?= e($edit['venue'] ?? '') ?>"></label>
<label>Result<input name="result" required placeholder="e.g. 2-1 or Pending" value="<?= e($edit['result'] ?? '') ?>"></label>
<label class="file-field">Opponent team logo
    <input type="file" name="opponent_logo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
    <small>Optional. JPG, PNG or WEBP; maximum 3 MB. Leave empty to keep the current logo.</small>
</label>
<?php if ($edit && !empty($edit['opponent_logo'])): ?>
    <div class="current-image"><span>Current opponent logo</span><img src="assets/images/teams/<?= e($edit['opponent_logo']) ?>" alt="Current opponent team logo"></div>
<?php endif; ?>
<div class="form-actions"><button><?= $edit ? 'Save changes' : 'Add match' ?></button><?php if ($edit): ?><a class="button secondary" href="matches.php">Cancel</a><?php endif; ?></div>
</form>
</section>
<section class="panel"><h2>Match list</h2><div class="table-wrap"><table><thead><tr><th>Opponent logo</th><th>Opponent</th><th>Date</th><th>Venue</th><th>Result</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr>
<td><img class="team-logo" src="assets/images/teams/<?= e($row['opponent_logo'] ?: 'default-team.svg') ?>" alt="<?= e($row['opponent']) ?> logo"></td>
<td><?= e($row['opponent']) ?></td><td><?= e($row['match_date']) ?></td><td><?= e($row['venue']) ?></td><td><?= e($row['result']) ?></td>
<td class="row-actions"><a href="matches.php?edit=<?= (int)$row['match_id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this match?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="match_id" value="<?= (int)$row['match_id'] ?>"><button class="link danger">Delete</button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6">No matches recorded.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
