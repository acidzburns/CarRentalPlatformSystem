<?php
// ─────────────────────────────────────────────────────────────
// Template for config/secrets.php — copy it and fill in real values.
//   1. Copy this file and name the copy  secrets.php  (same folder)
//   2. Put the real passwords in secrets.php
// secrets.php is in .gitignore, so it never goes to GitHub.
// This example file must only contain placeholders, never real passwords.
// ─────────────────────────────────────────────────────────────

return [
    // Oracle database
    'db_password' => 'your-oracle-password',

    // Gmail SMTP (use a Gmail "App password", not your normal password)
    'smtp_host'      => 'smtp.gmail.com',
    'smtp_username'  => 'your-email@gmail.com',
    'smtp_password'  => 'your-16-character-app-password',
    'mail_from'      => 'your-email@gmail.com',
    'mail_from_name' => 'Car Rental Platform',
];
