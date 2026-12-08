<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$errors = [];
$edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['training_id'] ?? 0);
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM trainings WHERE training_id=:id');
        $stmt->execute(['id'=>$id]);
        flash('success', 'Training deleted.');
        redirect('trainings.php');
    }
    $date = $_POST['training_date'] ?? '';
    $focus = trim($_POST['focus_area'] ?? '');
    $attendance = filter_var($_POST['attendance_count'] ?? '', FILTER_VALIDATE_INT);
    if ($date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) $errors[] = 'A valid training date is required.';
    if ($focus === '') $errors[] = 'Focus area is required.';
    if ($attendance === false || $attendance < 0) $errors[] = 'Attendance must be zero or a positive whole number.';
    if (!$errors) {
        if ($action === 'update') {
            $stmt = $pdo->prepare('UPDATE trainings SET training_date=:date, focus_area=:focus, attendance_count=:attendance WHERE training_id=:id');
            $stmt->execute(['date'=>$date,'focus'=>$focus,'attendance'=>$attendance,'id'=>$id]);
            flash('success', 'Training updated.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO trainings (training_date, focus_area, attendance_count, created_by) VALUES (:date,:focus,:attendance,:user)');
            $stmt->execute(['date'=>$date,'focus'=>$focus,'attendance'=>$attendance,'user'=>current_user_id()]);
            flash('success', 'Training added.');
        }
        redirect('trainings.php');
    }
}
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM trainings WHERE training_id=:id');
    $stmt->execute(['id'=>(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$rows = $pdo->query('SELECT * FROM trainings ORDER BY training_date DESC, training_id DESC')->fetchAll();
$pageTitle = 'Trainings';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">TEAM DEVELOPMENT</p><h1>Trainings</h1></div></div>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<section class="panel">
<h2><?= $edit ? 'Edit training' : 'Add a training session' ?></h2>
<form method="post" class="form-grid">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
<?php if ($edit): ?><input type="hidden" name="training_id" value="<?= (int)$edit['training_id'] ?>"><?php endif; ?>
<label>Training date<input type="date" name="training_date" required value="<?= e($edit['training_date'] ?? '') ?>"></label>
<label>Focus area<input name="focus_area" required placeholder="e.g. Passing and ball control" value="<?= e($edit['focus_area'] ?? '') ?>"></label>
<label>Attendance count<input type="number" name="attendance_count" min="0" required value="<?= e(isset($edit['attendance_count']) ? (string)$edit['attendance_count'] : '0') ?>"></label>
<div class="form-actions"><button><?= $edit ? 'Save changes' : 'Add training' ?></button><?php if ($edit): ?><a class="button secondary" href="trainings.php">Cancel</a><?php endif; ?></div>
</form>
</section>
<section class="panel"><h2>Training history</h2><div class="table-wrap"><table><thead><tr><th>Date</th><th>Focus area</th><th>Attendance</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['training_date']) ?></td><td><?= e($row['focus_area']) ?></td><td><?= (int)$row['attendance_count'] ?></td><td class="row-actions"><a href="trainings.php?edit=<?= (int)$row['training_id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this training?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="training_id" value="<?= (int)$row['training_id'] ?>"><button class="link danger">Delete</button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="4">No training sessions recorded.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
