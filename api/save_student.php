<?php
// Allied School Portal — Student Accounts Endpoint
// Path: api/save_student.php
//   POST (no action)        → create one student (auto ID ALLIED-YYYY-NNN)
//   POST ?action=update     → edit profile / class / section / status
//   POST ?action=reset      → set a new password
//   POST ?action=import     → bulk create from CSV rows [{name,classId|className,...}]

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();
requireAdmin('student_management');
requireCsrf();

$action = $_GET['action'] ?? 'create';
$input  = readJson();

function nextStudentId(PDO $db) {
    $year = date('Y');
    $st = $db->prepare("SELECT id_number FROM students WHERE id_number LIKE ? ORDER BY LENGTH(id_number) DESC, id_number DESC LIMIT 1");
    $st->execute(["ALLIED-{$year}-%"]);
    $last = $st->fetchColumn();
    $n = $last ? ((int)substr($last, strrpos($last, '-') + 1)) + 1 : 1;
    return "ALLIED-{$year}-" . str_pad($n, 3, '0', STR_PAD_LEFT);
}

function cleanStudent(array $in, PDO $db, bool $requireClass = true) {
    $name = str($in['name'] ?? '', 100);
    if ($name === '') fail('Student name is required.');
    $classId = (int)($in['classId'] ?? 0);
    if (!$classId && !empty($in['className'])) {
        $st = $db->prepare("SELECT id FROM classes WHERE LOWER(name) = LOWER(?) LIMIT 1");
        $st->execute([trim($in['className'])]);
        $classId = (int)$st->fetchColumn();
    }
    if ($requireClass) {
        $st = $db->prepare("SELECT COUNT(*) FROM classes WHERE id = ?");
        $st->execute([$classId]);
        if (!$st->fetchColumn()) fail('Please choose a valid class for ' . $name . '.');
    }
    $status = ($in['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';
    return [
        'name' => $name, 'class_id' => $classId,
        'section' => str($in['section'] ?? 'All', 30) ?: 'All',
        'roll_no' => str($in['roll'] ?? ($in['rollNo'] ?? ''), 20),
        'status' => $status,
        'father_name' => str($in['fatherName'] ?? '', 100),
        'phone' => str($in['phone'] ?? '', 30),
        'address' => str($in['address'] ?? '', 500),
    ];
}

try {
    $db = getDB();

    if ($action === 'create') {
        $s = cleanStudent($input, $db);
        $password = (string)($input['password'] ?? '');
        if (strlen($password) < 6) fail('Password must be at least 6 characters.');
        $idNumber = nextStudentId($db);
        $db->prepare("INSERT INTO students (id_number, name, class_id, password, father_name, phone, address, section, roll_no, status)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
           ->execute([$idNumber, $s['name'], $s['class_id'], hashPassword($password), $s['father_name'], $s['phone'], $s['address'], $s['section'], $s['roll_no'], $s['status']]);
        jsonOut(['success' => true, 'idNumber' => $idNumber, 'password' => $password]);
    }

    if ($action === 'update') {
        $idNumber = str($input['idNumber'] ?? '', 30);
        $s = cleanStudent($input, $db);
        $st = $db->prepare("UPDATE students SET name = ?, class_id = ?, father_name = ?, phone = ?, address = ?, section = ?, roll_no = ?, status = ? WHERE id_number = ?");
        $st->execute([$s['name'], $s['class_id'], $s['father_name'], $s['phone'], $s['address'], $s['section'], $s['roll_no'], $s['status'], $idNumber]);
        jsonOut(['success' => true]);
    }

    if ($action === 'reset') {
        $idNumber = str($input['idNumber'] ?? '', 30);
        $password = (string)($input['password'] ?? '');
        if (strlen($password) < 6) fail('Password must be at least 6 characters.');
        $st = $db->prepare("UPDATE students SET password = ? WHERE id_number = ?");
        $st->execute([hashPassword($password), $idNumber]);
        if (!$st->rowCount()) fail('Student not found.', 404);
        jsonOut(['success' => true]);
    }

    if ($action === 'import') {
        $rows = $input['rows'] ?? [];
        $defaultPwd = (string)($input['password'] ?? 'student123');
        if (!is_array($rows) || !$rows) fail('No rows to import.');
        if (count($rows) > 1000) fail('Import at most 1000 students at a time.');
        if (strlen($defaultPwd) < 6) fail('Default password must be at least 6 characters.');
        $hash = hashPassword($defaultPwd);
        $created = [];
        $errors = [];
        $db->beginTransaction();
        $ins = $db->prepare("INSERT INTO students (id_number, name, class_id, password, father_name, phone, address, section, roll_no, status)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')");
        foreach ($rows as $i => $r) {
            if (!is_array($r) || trim($r['name'] ?? '') === '') { $errors[] = 'Row ' . ($i + 2) . ': name missing'; continue; }
            $classId = (int)($r['classId'] ?? 0);
            if (!$classId && !empty($r['className'])) {
                $c = $db->prepare("SELECT id FROM classes WHERE LOWER(name) = LOWER(?) OR LOWER(name) LIKE LOWER(?) LIMIT 1");
                $c->execute([trim($r['className']), trim($r['className']) . ' (%']);
                $classId = (int)$c->fetchColumn();
            }
            if (!$classId) { $errors[] = 'Row ' . ($i + 2) . ': unknown class "' . ($r['className'] ?? '') . '"'; continue; }
            $id = nextStudentId($db);
            $ins->execute([$id, str($r['name'], 100), $classId, $hash, str($r['fatherName'] ?? '', 100), str($r['phone'] ?? '', 30),
                           str($r['address'] ?? '', 500), str($r['section'] ?? 'All', 30) ?: 'All', str($r['roll'] ?? '', 20)]);
            $created[] = $id;
        }
        $db->commit();
        jsonOut(['success' => true, 'created' => count($created), 'errors' => $errors, 'password' => $defaultPwd]);
    }

    fail('Invalid action.');

} catch (Throwable $e) {
    if ($db ?? null) { if ($db->inTransaction()) $db->rollBack(); }
    fail(APP_DEBUG ? $e->getMessage() : 'Could not save the student.', 500);
}
