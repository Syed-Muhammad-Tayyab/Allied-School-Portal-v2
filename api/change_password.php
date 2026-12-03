<?php
// Allied School Portal — Change Password Endpoint
// Path: api/change_password.php
// Any logged-in admin (head or co-admin) or student can change their OWN password.

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();
requireCsrf();

$admin = currentAdmin();
$student = currentStudent();
if (!$admin && !$student) fail('Please log in first.', 401);

try {
    $db = getDB();
    $in = readJson();
    $old = (string)($in['oldPassword'] ?? '');
    $new = (string)($in['newPassword'] ?? '');
    $confirm = (string)($in['confirmPassword'] ?? '');

    if ($old === '' || $new === '' || $confirm === '') fail('All password fields are required.');
    if ($new !== $confirm) fail('New passwords do not match.');
    if (strlen($new) < 6) fail('New password must be at least 6 characters.');
    if ($new === $old) fail('New password must be different from the current one.');

    if ($admin) {
        $st = $db->prepare("SELECT password FROM users WHERE username = ?");
        $st->execute([$admin['username']]);
        if (!checkPassword($old, $st->fetchColumn())) fail('Current password is incorrect.');
        $db->prepare("UPDATE users SET password = ? WHERE username = ?")->execute([hashPassword($new), $admin['username']]);
    } else {
        $st = $db->prepare("SELECT password FROM students WHERE id_number = ?");
        $st->execute([$student['idNumber']]);
        if (!checkPassword($old, $st->fetchColumn())) fail('Current password is incorrect.');
        $db->prepare("UPDATE students SET password = ? WHERE id_number = ?")->execute([hashPassword($new), $student['idNumber']]);
    }
    jsonOut(['success' => true]);

} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Could not change the password.', 500);
}
