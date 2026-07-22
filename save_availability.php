<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Your session expired. Return to the form and try again.');
}

try {
    $lecturers = loadLecturers();
    $lecturer = trim((string)($_POST['lecturer'] ?? ''));

    if (!in_array($lecturer, $lecturers, true)) {
        throw new InvalidArgumentException('Please select a valid lecturer.');
    }

    $postedPreferences = $_POST['preferences'] ?? null;
    if (!is_array($postedPreferences)) {
        throw new InvalidArgumentException('No availability responses were submitted.');
    }

    $preferences = [];
    foreach (SCHEDULE_WEEKS as $week) {
        $value = (string)($postedPreferences[$week] ?? '');
        if (!in_array($value, VALID_PREFERENCES, true)) {
            throw new InvalidArgumentException("Please provide a valid response for {$week}.");
        }
        $preferences[$week] = $value;
    }

    $sql = <<<'SQL'
INSERT INTO Availability
    (Lecturer, W02, W03, W04, W05, W06, W07, W08, W09, W10, DateTime_Write)
VALUES
    (:Lecturer, :W02, :W03, :W04, :W05, :W06, :W07, :W08, :W09, :W10, NOW())
ON DUPLICATE KEY UPDATE
    W02 = VALUES(W02),
    W03 = VALUES(W03),
    W04 = VALUES(W04),
    W05 = VALUES(W05),
    W06 = VALUES(W06),
    W07 = VALUES(W07),
    W08 = VALUES(W08),
    W09 = VALUES(W09),
    W10 = VALUES(W10),
    DateTime_Write = NOW()
SQL;

    $statement = database()->prepare($sql);
    $statement->execute(['Lecturer' => $lecturer] + $preferences);

    redirect('availability.php?' . http_build_query([
        'lecturer' => $lecturer,
        'saved' => '1',
    ]));
} catch (InvalidArgumentException $exception) {
    http_response_code(422);
    echo '<!doctype html><html lang="en-GB"><meta charset="utf-8"><title>Invalid response</title>';
    echo '<link rel="stylesheet" href="assets/style.css"><main class="login-card">';
    echo '<h1>Unable to save</h1><p>' . h($exception->getMessage()) . '</p>';
    echo '<p><a class="button button-secondary" href="availability.php">Return to the form</a></p></main></html>';
} catch (Throwable $exception) {
    error_log($exception->__toString());
    http_response_code(500);
    echo '<!doctype html><html lang="en-GB"><meta charset="utf-8"><title>Save failed</title>';
    echo '<link rel="stylesheet" href="assets/style.css"><main class="login-card">';
    echo '<h1>Unable to save</h1><p>The database could not be updated. Please contact Sam.</p>';
    echo '<p><a class="button button-secondary" href="availability.php">Return to the form</a></p></main></html>';
}
