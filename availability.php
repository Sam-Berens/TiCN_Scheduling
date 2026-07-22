<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
requireLogin();

$error = null;
$lecturers = [];
$schedule = [];
$selectedLecturer = '';
$preferences = array_fill_keys(SCHEDULE_WEEKS, null) + ['DateTime_Write' => null];

try {
    $lecturers = loadLecturers();
    $schedule = loadSchedule();
    $requestedLecturer = trim((string)($_GET['lecturer'] ?? ''));

    if ($requestedLecturer !== '' && in_array($requestedLecturer, $lecturers, true)) {
        $selectedLecturer = $requestedLecturer;
        $preferences = loadPreferences($selectedLecturer);
    }
} catch (Throwable $exception) {
    error_log($exception->__toString());
    $error = 'The application could not load the scheduling data. Please contact Sam.';
}

$saved = isset($_GET['saved']) && $_GET['saved'] === '1';
?>
<!doctype html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div>
        <div class="eyebrow">Topics in Cognitive Neuroscience</div>
        <h1>Lecturer availability</h1>
    </div>
    <form method="post" action="logout.php">
        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
        <button type="submit" class="button button-secondary">Log out</button>
    </form>
</header>

<main class="page-shell">
    <?php if ($saved): ?>
        <div class="alert alert-success" role="status">
            Your availability has been saved. You may revise it below at any time.
        </div>
    <?php endif; ?>

    <?php if ($error !== null): ?>
        <div class="alert alert-error" role="alert"><?= h($error) ?></div>
    <?php else: ?>
        <section class="panel intro-panel">
            <h2>Choose your name</h2>
            <p>Selecting your name will load any response you submitted previously.</p>
            <form method="get" class="name-form">
                <label for="lecturer">Lecturer</label>
                <div class="name-controls">
                    <select id="lecturer" name="lecturer" required onchange="this.form.submit()">
                        <option value="">Select your name…</option>
                        <?php foreach ($lecturers as $lecturer): ?>
                            <option value="<?= h($lecturer) ?>" <?= $lecturer === $selectedLecturer ? 'selected' : '' ?>>
                                <?= h($lecturer) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <noscript><button type="submit" class="button button-secondary">Load</button></noscript>
                </div>
            </form>
        </section>

        <?php if ($selectedLecturer !== ''): ?>
            <form method="post" action="save_availability.php" class="panel availability-form">
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                <input type="hidden" name="lecturer" value="<?= h($selectedLecturer) ?>">

                <div class="form-heading">
                    <div>
                        <h2><?= h($selectedLecturer) ?></h2>
                        <p>For each Wednesday session, select one response. All sessions run from 09:00 to 11:00 in Arundel 230.</p>
                    </div>
                    <?php if (!empty($preferences['DateTime_Write'])): ?>
                        <p class="last-updated">Last saved: <?= h((string)$preferences['DateTime_Write']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="legend" aria-label="Preference meanings">
                    <span><strong>Available:</strong> you could teach then</span>
                    <span><strong>Preferred:</strong> this date suits you especially well</span>
                    <span><strong>Unavailable:</strong> you cannot teach then</span>
                </div>

                <div class="schedule-list">
                    <?php foreach (SCHEDULE_WEEKS as $week): ?>
                        <?php $current = (string)($preferences[$week] ?? ''); ?>
                        <fieldset class="schedule-row">
                            <legend>
                                <span class="week-label"><?= h($week) ?></span>
                                <span class="date-label"><?= h($schedule[$week]['date']) ?>, 09:00–11:00</span>
                            </legend>
                            <div class="preference-options">
                                <?php foreach (VALID_PREFERENCES as $preference): ?>
                                    <label class="preference-choice preference-<?= h($preference) ?>">
                                        <input
                                            type="radio"
                                            name="preferences[<?= h($week) ?>]"
                                            value="<?= h($preference) ?>"
                                            <?= $current === $preference ? 'checked' : '' ?>
                                            required
                                        >
                                        <span><?= h(preferenceLabel($preference)) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                    <?php endforeach; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="button button-primary">Save availability</button>
                </div>
            </form>
        <?php else: ?>
            <section class="empty-state" aria-live="polite">
                <h2>No lecturer selected</h2>
                <p>Choose your name above to complete or amend your availability.</p>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</main>
</body>
</html>
