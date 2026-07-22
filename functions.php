<?php
declare(strict_types=1);

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $location): never
{
    header('Location: ' . $location);
    exit;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string)$_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals((string)$_SESSION['csrf_token'], $token);
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['authenticated']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        redirect('index.php');
    }
}

/** @return list<string> */
function loadLecturers(): array
{
    $lines = @file(LECTURERS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        throw new RuntimeException('Lecturers.txt could not be read.');
    }

    $lecturers = array_values(array_unique(array_filter(
        array_map(static fn(string $name): string => trim($name), $lines),
        static fn(string $name): bool => $name !== ''
    )));

    if ($lecturers === []) {
        throw new RuntimeException('Lecturers.txt does not contain any lecturer names.');
    }

    return $lecturers;
}

/**
 * @return array<string, array{week:string,date:string,lecturer:string,topic:string}>
 */
function loadSchedule(): array
{
    $handle = @fopen(SCHEDULE_FILE, 'rb');
    if ($handle === false) {
        throw new RuntimeException('Schedule.csv could not be read.');
    }

    try {
        $header = fgetcsv($handle);
        if ($header === false) {
            throw new RuntimeException('Schedule.csv is empty.');
        }

        $header = array_map(static fn(string $value): string => trim($value), $header);
        $required = ['Week', 'Date', 'Lecturer', 'Topic'];
        if ($header !== $required) {
            throw new RuntimeException('Schedule.csv must have the columns: Week, Date, Lecturer, Topic.');
        }

        $schedule = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== 4) {
                continue;
            }

            [$week, $date, $lecturer, $topic] = array_map(
                static fn(string $value): string => trim($value),
                $row
            );

            if (in_array($week, SCHEDULE_WEEKS, true)) {
                $schedule[$week] = [
                    'week' => $week,
                    'date' => $date,
                    'lecturer' => $lecturer,
                    'topic' => $topic,
                ];
            }
        }
    } finally {
        fclose($handle);
    }

    foreach (SCHEDULE_WEEKS as $week) {
        if (!isset($schedule[$week])) {
            throw new RuntimeException("Schedule.csv is missing {$week}.");
        }
    }

    return $schedule;
}

function database(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    require __DIR__ . '/Credentials.php';

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $Servername,
        $Dbname
    );

    $pdo = new PDO($dsn, $Username, $Password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

/** @return array<string, string|null> */
function loadPreferences(string $lecturer): array
{
    $blank = array_fill_keys(SCHEDULE_WEEKS, null);

    $statement = database()->prepare(
        'SELECT W02, W03, W04, W05, W06, W07, W08, W09, W10, DateTime_Write
         FROM Availability
         WHERE Lecturer = :lecturer
         LIMIT 1'
    );
    $statement->execute(['lecturer' => $lecturer]);
    $row = $statement->fetch();

    return $row === false ? $blank + ['DateTime_Write' => null] : $row;
}

function preferenceLabel(string $preference): string
{
    return match ($preference) {
        'available' => 'Available',
        'unavailable' => 'Unavailable',
        'preferred' => 'Preferred',
        default => ucfirst($preference),
    };
}
