# TiCN Scheduling

A small PHP/MySQL application for collecting lecturer availability for TiCN teaching weeks W02–W10.

## What it does

- Protects the form with a shared password.
- Loads lecturer names from `Lecturers.txt`.
- Loads dates from `Schedule.csv`.
- Lets each lecturer mark every session as `available`, `unavailable`, or `preferred`.
- Uses an upsert, so a returning lecturer sees their previous selections and can replace them.
- Stores the latest write time in `DateTime_Write`.

## Server requirements

- PHP 8.0 or later
- PHP PDO MySQL extension
- MySQL 5.7+/MariaDB 10.3+
- HTTPS strongly recommended

## Installation

1. Upload the repository files to the web directory.
2. Create the table by running `CreateAvailability.sql` in phpMyAdmin or the MySQL client.
3. If you already created the table using the original SQL file, run `MigrateAvailability.sql` instead.
4. Keep `Credentials.php` on the server but out of Git. `Credentials.example.php` documents the expected variables.
5. Confirm that the web-server account can read `Lecturers.txt` and `Schedule.csv`.
6. Open `index.php` in a browser and log in with the shared password from `Email00.txt`.
7. Replace `XXXX` in `Email00.txt` with the public HTTPS address before sending it.

## Changing the shared password

Generate a new hash on a machine with PHP:

```bash
php -r "echo password_hash('NEW-PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
```

Replace `$AppPasswordHash` in `Credentials.php` with the output. The plaintext password is not stored by the application.

## Changing lecturers or dates

- Put one exact lecturer name per line in `Lecturers.txt`.
- Keep the `Schedule.csv` header exactly as `Week,Date,Lecturer,Topic`.
- The application currently collects the fixed week set W02–W10 because those are also the database column names.

## Security note

The shared-password design controls access to the site, but it does not verify that a person selecting a lecturer's name is that lecturer. Anyone with the shared password can view or change another listed lecturer's response. For this small scheduling exercise that may be acceptable; individual invitation tokens would be the next step if stronger identity control is needed.
