<?php
// Allied School Portal — Classes Management Endpoint
// Path: api/classes_mgmt.php   (?action=add | update | delete)

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();
requireAdmin('department');
requireCsrf();

$action = $_GET['action'] ?? '';
$in = readJson();

try {
    $db = getDB();

    if ($action === 'add' || $action === 'update') {
        $name = str($in['name'] ?? '', 100);
        $desc = str($in['desc'] ?? '', 2000);
        if ($name === '') fail('Class name is required.');
        $id = (int)($in['id'] ?? 0);

        $oldImg = '';
        if ($action === 'update') {
            $st = $db->prepare("SELECT img FROM classes WHERE id = ?");
            $st->execute([$id]);
            $oldImg = $st->fetchColumn();
            if ($oldImg === false) fail('Class not found.', 404);
        }
        $newImg = $in['img'] ?? '';
        if ($newImg === '' || $newImg === $oldImg) {
            $img = $oldImg ?: '🏛️';
        } else {
            $img = saveBase64File($newImg) ?: '🏛️';
            if ($oldImg && $img !== $oldImg) deleteUpload($oldImg);
        }

        if ($action === 'add') {
            $db->prepare("INSERT INTO classes (name, description, img) VALUES (?, ?, ?)")->execute([$name, $desc, $img]);
            jsonOut(['success' => true, 'id' => (int)$db->lastInsertId()]);
        }
        $db->prepare("UPDATE classes SET name = ?, description = ?, img = ? WHERE id = ?")->execute([$name, $desc, $img, $id]);
        jsonOut(['success' => true]);
    }

    if ($action === 'delete') {
        $id = (int)($in['id'] ?? 0);
        if (!$id) fail('Missing Class ID.');

        $st = $db->prepare("SELECT COUNT(*) FROM students WHERE class_id = ?");
        $st->execute([$id]);
        $count = (int)$st->fetchColumn();
        if ($count > 0 && empty($in['force'])) {
            jsonOut(['success' => false, 'needsForce' => true,
                     'error' => "This class still has {$count} student(s). Deleting it will also delete those student accounts."], 409);
        }

        // Remove every uploaded file that belongs to this class
        $st = $db->prepare("SELECT img FROM classes WHERE id = ?");
        $st->execute([$id]);
        deleteUpload($st->fetchColumn());
        $st = $db->prepare("SELECT s.thumbnail, s.content_file FROM subjects s WHERE s.class_id = ?");
        $st->execute([$id]);
        foreach ($st->fetchAll() as $r) { deleteUpload($r['thumbnail']); deleteUpload($r['content_file']); }
        $st = $db->prepare("SELECT n.thumbnail, n.file FROM subject_notes n JOIN subjects s ON s.id = n.subject_id WHERE s.class_id = ?");
        $st->execute([$id]);
        foreach ($st->fetchAll() as $r) { deleteUpload($r['thumbnail']); deleteUpload($r['file']); }

        $db->prepare("DELETE FROM classes WHERE id = ?")->execute([$id]); // subjects/notes/weeks/students cascade
        jsonOut(['success' => true]);
    }

    fail('Invalid action.');

} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Could not update classes.', 500);
}
