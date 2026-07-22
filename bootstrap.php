<?php
declare(strict_types=1);

const APP_NAME = 'TiCN Lecturer Availability';
const LECTURERS_FILE = __DIR__ . '/Lecturers.txt';
const SCHEDULE_FILE = __DIR__ . '/Schedule.csv';
const VALID_PREFERENCES = ['available', 'unavailable', 'preferred'];
const SCHEDULE_WEEKS = ['W02', 'W03', 'W04', 'W05', 'W06', 'W07', 'W08', 'W09', 'W10'];

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/functions.php';
