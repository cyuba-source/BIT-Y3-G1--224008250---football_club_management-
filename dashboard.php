<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$players = (int) $pdo->query('SELECT COUNT(*) FROM players')->fetchColumn();
$matches = (int) $pdo->query('SELECT COUNT(*) FROM matches')->fetchColumn();
$trainings = (int) $pdo->query('SELECT COUNT(*) FROM trainings')->fetchColumn();
$nextMatch = $pdo->query(
    'SELECT opponent, match_date, venue, opponent_logo
     FROM matches
     WHERE match_date >= CURRENT_DATE
     ORDER BY match_date ASC, match_id ASC
     LIMIT 1'
)->fetch() ?: null;
$nextTraining = $pdo->query(
    'SELECT training_date, focus_area, attendance_count
     FROM trainings
     WHERE training_date >= CURRENT_DATE
     ORDER BY training_date ASC, training_id ASC
     LIMIT 1'
)->fetch() ?: null;
$recentResults = $pdo->query(
    "SELECT opponent, match_date, result, opponent_logo
     FROM matches
     WHERE match_date < CURRENT_DATE
       AND LOWER(TRIM(result)) <> 'pending'
     ORDER BY match_date DESC, match_id DESC
     LIMIT 3"
)->fetchAll();

$nextMatchDate = $nextMatch ? new DateTimeImmutable($nextMatch['match_date']) : null;
$daysUntilNextMatch = $nextMatchDate
    ? (int) (new DateTimeImmutable('today'))->diff($nextMatchDate)->format('%a')
    : null;
$nextTrainingDate = $nextTraining ? new DateTimeImmutable($nextTraining['training_date']) : null;

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="welcome dashboard-background">
    <p class="eyebrow">CLUB OVERVIEW</p>
    <h1>Welcome, <?= e($_SESSION['username'] ?? 'User') ?>.</h1>
    <p>Manage your squad, fixtures and training activities from one place.</p>
</section>
<section class="stats">
    <article class="stat"><span>Players</span><strong><?= $players ?></strong><a href="players.php">Manage players →</a></article>
    <article class="stat"><span>Matches</span><strong><?= $matches ?></strong><a href="matches.php">Manage matches →</a></article>
    <article class="stat"><span>Trainings</span><strong><?= $trainings ?></strong><a href="trainings.php">Manage trainings →</a></article>
</section>
<section class="dashboard-highlights">
    <article class="panel highlight-card">
        <div class="widget-heading">
            <div><p class="eyebrow">FIXTURE WATCH</p><h2>Next match</h2></div>
            <a href="matches.php">All fixtures →</a>
        </div>
        <?php if ($nextMatch): ?>
            <div class="fixture-highlight">
                <div class="countdown-badge">
                    <strong><?= $daysUntilNextMatch === 0 ? 'TODAY' : 'IN ' . $daysUntilNextMatch . ' ' . ($daysUntilNextMatch === 1 ? 'DAY' : 'DAYS') ?></strong>
                    <span>until kickoff</span>
                </div>
                <div class="fixture-opponent">
                    <img class="team-logo" src="assets/images/teams/<?= e($nextMatch['opponent_logo'] ?: 'default-team.svg') ?>" alt="<?= e($nextMatch['opponent']) ?> logo">
                    <div>
                        <span class="widget-overline">UPCOMING FIXTURE</span>
                        <h3>vs <?= e($nextMatch['opponent']) ?></h3>
                        <p><?= e($nextMatchDate->format('l, F j, Y')) ?></p>
                    </div>
                </div>
            </div>
            <div class="fixture-venue"><span>Venue</span><strong><?= e($nextMatch['venue']) ?></strong></div>
        <?php else: ?>
            <div class="widget-empty">
                <p>No upcoming fixtures yet.</p>
                <a class="button secondary" href="matches.php">Schedule a match</a>
            </div>
        <?php endif; ?>
    </article>

    <article class="panel highlight-card">
        <div class="widget-heading">
            <div><p class="eyebrow">TEAM PREPARATION</p><h2>Next training</h2></div>
            <a href="trainings.php">Training plan →</a>
        </div>
        <?php if ($nextTraining): ?>
            <div class="training-highlight">
                <div class="training-date-badge">
                    <strong><?= e($nextTrainingDate->format('d')) ?></strong>
                    <span><?= e($nextTrainingDate->format('M')) ?></span>
                </div>
                <div>
                    <span class="widget-overline"><?= e($nextTrainingDate->format('l')) ?> SESSION</span>
                    <h3><?= e($nextTraining['focus_area']) ?></h3>
                    <p><?= (int) $nextTraining['attendance_count'] ?> players expected</p>
                </div>
            </div>
        <?php else: ?>
            <div class="widget-empty">
                <p>No training sessions scheduled.</p>
                <a class="button secondary" href="trainings.php">Plan a session</a>
            </div>
        <?php endif; ?>
    </article>

    <article class="panel highlight-card recent-results">
        <div class="widget-heading">
            <div><p class="eyebrow">FORM GUIDE</p><h2>Latest results</h2></div>
            <a href="matches.php">Match history →</a>
        </div>
        <?php if ($recentResults): ?>
            <ul class="result-list">
                <?php foreach ($recentResults as $result): ?>
                    <?php $resultDate = new DateTimeImmutable($result['match_date']); ?>
                    <li>
                        <img class="team-logo" src="assets/images/teams/<?= e($result['opponent_logo'] ?: 'default-team.svg') ?>" alt="<?= e($result['opponent']) ?> logo">
                        <div class="result-opponent">
                            <strong>vs <?= e($result['opponent']) ?></strong>
                            <span><?= e($resultDate->format('M j, Y')) ?></span>
                        </div>
                        <span class="result-score"><?= e($result['result']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="widget-empty">
                <p>Completed results will show here.</p>
                <a class="button secondary" href="matches.php">View matches</a>
            </div>
        <?php endif; ?>
    </article>
</section>
<section class="panel">
    <h2>Quick actions</h2>
    <div class="actions">
        <a class="button" href="players.php">Add / view players</a>
        <a class="button secondary" href="matches.php">Add / view matches</a>
        <a class="button secondary" href="trainings.php">Add / view trainings</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
