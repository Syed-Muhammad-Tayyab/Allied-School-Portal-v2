<?php
// Allied School Portal — Subject & Curriculum Management Endpoint
// Path: api/subjects_mgmt.php
// Actions: add_subject, update_subject, delete_subject, add_note, delete_note, add_week, delete_week

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();
requireAdmin('department');
requireCsrf();

$action = $_GET['action'] ?? '';
$in = readJson();

try {
    $db = getDB();

    if ($action === 'add_subject' || $action === 'update_subject') {
        $classId  = (int)($in['classId'] ?? 0);
        $name     = str($in['name'] ?? '', 100);
        $code     = str($in['code'] ?? '', 30);
        $credits  = max(1, min(10, (int)($in['credits'] ?? 3)));
        $overview = str($in['overview'] ?? '', 3000);
        if (!$classId || $name === '' || $code === '') fail('Class, Subject Name, and Code are required.');

        $old = ['thumbnail' => '', 'content_file' => '', 'content_file_name' => ''];
        $subjectId = (int)($in['subjectId'] ?? 0);
        if ($action === 'update_subject') {
            $st = $db->prepare("SELECT thumbnail, content_file, content_file_name FROM subjects WHERE id = ?");
            $st->execute([$subjectId]);
            $old = $st->fetch();
            if (!$old) fail('Subject not found.', 404);
        }

        $thumbIn = $in['thumbnail'] ?? '';
        $thumb = ($thumbIn === '' || $thumbIn === $old['thumbnail']) ? ($old['thumbnail'] ?: '📖') : (saveBase64File($thumbIn) ?: '📖');
        if ($thumb !== $old['thumbnail']) deleteUpload($old['thumbnail']);

        $contentIn = $in['contentFile'] ?? '';
        if ($contentIn === '') {
            $content = $old['content_file']; $contentName = $old['content_file_name'];
        } else {
            $contentName = str($in['contentFileName'] ?? '', 255);
            $content = saveBase64File($contentIn, $contentName);
            deleteUpload($old['content_file']);
        }

        if ($action === 'add_subject') {
            $db->prepare("INSERT INTO subjects (class_id, name, code, credits, overview, thumbnail, content_file, content_file_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
               ->execute([$classId, $name, $code, $credits, $overview, $thumb, $content, $contentName]);
            jsonOut(['success' => true, 'id' => (int)$db->lastInsertId()]);
        }
        $db->prepare("UPDATE subjects SET class_id = ?, name = ?, code = ?, credits = ?, overview = ?, thumbnail = ?, content_file = ?, content_file_name = ? WHERE id = ?")
           ->execute([$classId, $name, $code, $credits, $overview, $thumb, $content, $contentName, $subjectId]);
        jsonOut(['success' => true]);
    }

    if ($action === 'delete_subject') {
        $subjectId = (int)($in['subjectId'] ?? 0);
        if (!$subjectId) fail('Missing Subject ID.');
        $st = $db->prepare("SELECT thumbnail, content_file FROM subjects WHERE id = ?");
        $st->execute([$subjectId]);
        foreach (($st->fetch() ?: []) as $p) deleteUpload($p);
        $st = $db->prepare("SELECT thumbnail, file FROM subject_notes WHERE subject_id = ?");
        $st->execute([$subjectId]);
        foreach ($st->fetchAll() as $r) { deleteUpload($r['thumbnail']); deleteUpload($r['file']); }
        $db->prepare("DELETE FROM subjects WHERE id = ?")->execute([$subjectId]);
        jsonOut(['success' => true]);
    }

    if ($action === 'add_note') {
        $subjectId = (int)($in['subjectId'] ?? 0);
        $topic = str($in['topic'] ?? '', 255);
        if (!$subjectId || $topic === '') fail('Subject and Topic are required.');
        $fileName = str($in['fileName'] ?? '', 255);
        $thumb = saveBase64File($in['thumbnail'] ?? '');
        $file  = saveBase64File($in['file'] ?? '', $fileName);
        $db->prepare("INSERT INTO subject_notes (subject_id, topic, thumbnail, file, file_name) VALUES (?, ?, ?, ?, ?)")
           ->execute([$subjectId, $topic, $thumb, $file, $file ? $fileName : '']);
        jsonOut(['success' => true]);
    }

    if ($action === 'delete_note') {
        $subjectId = (int)($in['subjectId'] ?? 0);
        $noteId = (int)($in['noteId'] ?? 0);
        if ($noteId > 0) {
            $st = $db->prepare("SELECT thumbnail, file FROM subject_notes WHERE id = ?");
            $st->execute([$noteId]);
        } else {
            $st = $db->prepare("SELECT thumbnail, file FROM subject_notes WHERE subject_id = ? AND topic = ? LIMIT 1");
            $st->execute([$subjectId, str($in['topic'] ?? '', 255)]);
        }
        $row = $st->fetch();
        if (!$row) fail('Note not found.', 404);
        deleteUpload($row['thumbnail']); deleteUpload($row['file']);
        if ($noteId > 0) $db->prepare("DELETE FROM subject_notes WHERE id = ?")->execute([$noteId]);
        else $db->prepare("DELETE FROM subject_notes WHERE subject_id = ? AND topic = ? LIMIT 1")->execute([$subjectId, str($in['topic'] ?? '', 255)]);
        jsonOut(['success' => true]);
    }

    if ($action === 'add_week') {
        $subjectId = (int)($in['subjectId'] ?? 0);
        $week = (int)($in['weekNumber'] ?? 0);
        if (!$subjectId || $week < 1 || $week > 52) fail('Subject and a week number between 1 and 52 are required.');
        $title = str($in['title'] ?? '', 255);
        $desc  = str($in['description'] ?? '', 3000);
        $db->prepare("INSERT INTO subject_weeks (subject_id, week_number, title, description) VALUES (?, ?, ?, ?)
                      ON DUPLICATE KEY UPDATE title = VALUES(title), description = VALUES(description)")
           ->execute([$subjectId, $week, $title, $desc]);
        jsonOut(['success' => true]);
    }

    if ($action === 'delete_week') {
        $subjectId = (int)($in['subjectId'] ?? 0);
        $week = (int)($in['weekNumber'] ?? 0);
        if (!$subjectId || !$week) fail('Subject ID and Week number are required.');
        $db->prepare("DELETE FROM subject_weeks WHERE subject_id = ? AND week_number = ?")->execute([$subjectId, $week]);
        jsonOut(['success' => true]);
    }

    fail('Invalid action.');

} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Could not update the subject.', 500);
}
