<?php
// Allied School Portal — Delete Generic Collection Item Endpoint
// Path: api/delete_item.php

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();
requireAdmin();
requireCsrf();

$input = readJson();
$type  = $input['type'] ?? '';
$id    = ($type === 'co_admin') ? str($input['id'] ?? '', 50) : (int)($input['id'] ?? 0);
if ($type === '' || empty($id)) fail('Missing required parameter type or id.');

$tableMap = ['announcement' => 'announcements', 'news' => 'news', 'teacher' => 'teachers', 'paper' => 'papers',
    'note' => 'notes', 'sport' => 'sports', 'bus' => 'buses', 'campus' => 'campus', 'gaming' => 'gaming'];

try {
    $db = getDB();

    if ($type === 'co_admin') {
        requireHeadAdmin();
        if ($id === 'admin' || $id === currentAdmin()['username']) fail('The Head Admin account cannot be deleted.');
        $db->prepare("DELETE FROM users WHERE username = ? AND role = 'co_admin'")->execute([$id]);
        jsonOut(['success' => true]);
    }

    if (!isset($tableMap[$type])) fail('Invalid collection type.');
    if (!adminHasPerm($type)) fail('Access denied: insufficient permissions.', 403);
    $table = $tableMap[$type];

    // Only papers & notes have a `file` column — the old version queried it on
    // every table and crashed when deleting announcements, news or teachers.
    $cols = in_array($type, ['paper', 'note'], true) ? 'img, file' : 'img';
    $st = $db->prepare("SELECT {$cols} FROM `{$table}` WHERE id = ?");
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) fail('Item not found (it may already be deleted).', 404);
    foreach ($row as $path) deleteUpload($path);

    $db->prepare("DELETE FROM `{$table}` WHERE id = ?")->execute([$id]);
    jsonOut(['success' => true]);

} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Could not delete the item.', 500);
}
