<?php
// Allied School Portal — Create / Update Generic Collection Item
// Path: api/save_item.php
// Body: { type, item }  — when item.id is set the row is UPDATED, otherwise INSERTED.

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();
requireAdmin();
requireCsrf();

$input = readJson();
$type  = $input['type'] ?? '';
$item  = is_array($input['item'] ?? null) ? $input['item'] : [];
$id    = (int)($item['id'] ?? 0);

$permMap = [
    'announcement' => 'announcement', 'news' => 'news', 'teacher' => 'teacher', 'paper' => 'paper',
    'note' => 'note', 'sport' => 'sport', 'bus' => 'bus', 'campus' => 'campus', 'gaming' => 'gaming',
    'admission' => 'admission',
];

if ($type === 'co_admin') {
    requireHeadAdmin();
} else {
    if (!isset($permMap[$type])) fail('Unknown collection type.');
    if (!adminHasPerm($permMap[$type])) fail('Access denied: you do not have permission to manage ' . $type . ' items.', 403);
}

/**
 * Keeps the old file when the form sent nothing new, stores a new upload
 * otherwise, and removes the replaced file from disk.
 */
function resolveUpload($new, $old, $fileName = '', $fallback = '') {
    if ($new === null || $new === '') return $old !== null && $old !== '' ? $old : $fallback;
    if ($new === $old) return $old;
    $saved = saveBase64File($new, $fileName);
    if ($old && $saved !== $old) deleteUpload($old);
    return $saved !== '' ? $saved : $fallback;
}

try {
    $db = getDB();

    if ($type === 'co_admin') {
        $username = str($item['username'] ?? '', 50);
        $password = (string)($item['password'] ?? '');
        $permissions = str($item['permissions'] ?? '', 500);
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) fail('Username must be 3–50 letters, numbers, dot, dash or underscore.');
        if (strlen($password) < 6) fail('Password must be at least 6 characters.');
        $chk = $db->prepare("SELECT id FROM users WHERE username = ?");
        $chk->execute([$username]);
        if ($chk->fetch()) fail('Username is already taken by an administrator.');
        $db->prepare("INSERT INTO users (username, password, role, permissions) VALUES (?, ?, 'co_admin', ?)")
           ->execute([$username, hashPassword($password), $permissions]);
        jsonOut(['success' => true]);
    }

    if ($type === 'admission') {
        $db->prepare("INSERT INTO admissions (id, text, deadline, eligibility, fee) VALUES (1, ?, ?, ?, ?)
                      ON DUPLICATE KEY UPDATE text = VALUES(text), deadline = VALUES(deadline), eligibility = VALUES(eligibility), fee = VALUES(fee)")
           ->execute([str($item['text'] ?? '', 5000), str($item['deadline'] ?? '', 100), str($item['eligibility'] ?? '', 255), str($item['fee'] ?? '', 100)]);
        jsonOut(['success' => true]);
    }

    $tableMap = ['announcement' => 'announcements', 'news' => 'news', 'teacher' => 'teachers', 'paper' => 'papers',
        'note' => 'notes', 'sport' => 'sports', 'bus' => 'buses', 'campus' => 'campus', 'gaming' => 'gaming'];
    $table = $tableMap[$type];

    // Existing row (for updates)
    $old = [];
    if ($id > 0) {
        $st = $db->prepare("SELECT * FROM `{$table}` WHERE id = ?");
        $st->execute([$id]);
        $old = $st->fetch();
        if (!$old) fail('That item no longer exists. Refresh the page.', 404);
    }

    $defaults = ['announcement' => '📢', 'news' => '📰', 'teacher' => '👨‍🏫', 'paper' => '📄', 'note' => '📝',
        'sport' => '⚽', 'bus' => '🚌', 'campus' => '🏫', 'gaming' => '🎮'];
    $img = resolveUpload($item['img'] ?? '', $old['img'] ?? '', '', $defaults[$type]);

    $fileCols = in_array($type, ['paper', 'note'], true);
    $file = $fileName = null;
    if ($fileCols) {
        $newFile = $item['file'] ?? '';
        $fileName = $newFile !== '' ? str($item['fileName'] ?? '', 255) : ($old['file_name'] ?? '');
        $file = resolveUpload($newFile, $old['file'] ?? '', $fileName, '');
    }

    $req = function ($k, $label) use ($item) {
        $v = str($item[$k] ?? '', 255);
        if ($v === '') fail($label . ' is required.');
        return $v;
    };
    $date = preg_match('/^\d{4}-\d{2}-\d{2}$/', $item['date'] ?? '') ? $item['date'] : date('Y-m-d');

    switch ($type) {
        case 'announcement':
        case 'news':
            $cols = ['title' => $req('title', 'Title'), 'description' => str($item['desc'] ?? '', 5000), 'date' => $date, 'img' => $img];
            break;
        case 'teacher':
            $email = str($item['email'] ?? '', 100);
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) fail('Please enter a valid email address.');
            $cols = ['name' => $req('name', 'Name'), 'dept' => str($item['dept'] ?? '', 100), 'qualification' => str($item['qualification'] ?? ''),
                     'email' => $email, 'bio' => str($item['bio'] ?? '', 2000), 'img' => $img];
            break;
        case 'paper':
            $cols = ['title' => $req('title', 'Title'), 'dept' => str($item['dept'] ?? '', 100), 'semester' => 1,
                     'year' => str($item['year'] ?? date('Y'), 10) ?: date('Y'), 'img' => $img, 'file' => $file, 'file_name' => $fileName];
            break;
        case 'note':
            $cols = ['title' => $req('title', 'Title'), 'dept' => str($item['dept'] ?? '', 100), 'description' => str($item['desc'] ?? '', 5000),
                     'img' => $img, 'file' => $file, 'file_name' => $fileName];
            break;
        case 'sport':
        case 'gaming':
            $cols = ['name' => $req('name', 'Name'), 'description' => str($item['desc'] ?? '', 5000), 'schedule' => str($item['schedule'] ?? '', 100), 'img' => $img];
            break;
        case 'bus':
            $cols = ['route' => $req('route', 'Route'), 'description' => str($item['desc'] ?? '', 5000), 'schedule' => str($item['schedule'] ?? '', 100), 'img' => $img];
            break;
        case 'campus':
            $cols = ['name' => $req('name', 'Name'), 'description' => str($item['desc'] ?? '', 5000), 'img' => $img];
            break;
    }

    if ($id > 0) {
        $set = implode(', ', array_map(fn($c) => "`$c` = ?", array_keys($cols)));
        $db->prepare("UPDATE `{$table}` SET {$set} WHERE id = ?")->execute([...array_values($cols), $id]);
    } else {
        $names = implode(', ', array_map(fn($c) => "`$c`", array_keys($cols)));
        $marks = implode(', ', array_fill(0, count($cols), '?'));
        $db->prepare("INSERT INTO `{$table}` ({$names}) VALUES ({$marks})")->execute(array_values($cols));
        $id = (int)$db->lastInsertId();
    }

    jsonOut(['success' => true, 'id' => $id]);

} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Could not save the item.', 500);
}
