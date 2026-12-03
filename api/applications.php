<?php
// Allied School Portal — Online Admission Applications
// Path: api/applications.php
//   POST ?action=submit   (public)  → parents apply online
//   GET  ?action=list     (admin)   → all applications
//   POST ?action=status   (admin)   → pending | reviewed | accepted | rejected
//   POST ?action=delete   (admin)

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();

$action = $_GET['action'] ?? '';

try {
    $db = getDB();

    if ($action === 'submit') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('POST required.', 405);
        $in = readJson();
        if (!empty($in['website'])) jsonOut(['success' => true]); // honeypot: bots fill hidden field

        // one application per 30 seconds per visitor
        if (!empty($_SESSION['last_apply']) && time() - $_SESSION['last_apply'] < 30) fail('Please wait a few seconds before submitting again.', 429);

        $name  = str($in['studentName'] ?? '', 100);
        $class = str($in['classApplied'] ?? '', 100);
        $phone = str($in['phone'] ?? '', 30);
        $email = str($in['email'] ?? '', 120);
        if ($name === '' || $class === '' || $phone === '') fail('Student name, class and phone number are required.');
        if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) fail('Please enter a valid phone number.');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) fail('Please enter a valid email address.');
        $dob = preg_match('/^\d{4}-\d{2}-\d{2}$/', $in['dob'] ?? '') ? $in['dob'] : null;

        $db->prepare("INSERT INTO applications (student_name, father_name, dob, class_applied, phone, email, address, previous_school, message)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
           ->execute([$name, str($in['fatherName'] ?? '', 100), $dob, $class, $phone, $email,
                      str($in['address'] ?? '', 500), str($in['previousSchool'] ?? '', 150), str($in['message'] ?? '', 2000)]);
        $_SESSION['last_apply'] = time();
        jsonOut(['success' => true, 'reference' => 'APP-' . str_pad((string)$db->lastInsertId(), 5, '0', STR_PAD_LEFT)]);
    }

    requireAdmin('admission');

    if ($action === 'list') {
        $rows = $db->query("SELECT * FROM applications ORDER BY FIELD(status,'pending','reviewed','accepted','rejected'), id DESC")->fetchAll();
        foreach ($rows as &$r) $r['id'] = (int)$r['id'];
        jsonOut(['success' => true, 'applications' => $rows]);
    }

    requireCsrf();
    $in = readJson();
    $id = (int)($in['id'] ?? 0);
    if (!$id) fail('Missing application id.');

    if ($action === 'status') {
        $status = $in['status'] ?? '';
        if (!in_array($status, ['pending', 'reviewed', 'accepted', 'rejected'], true)) fail('Invalid status.');
        $db->prepare("UPDATE applications SET status = ? WHERE id = ?")->execute([$status, $id]);
        jsonOut(['success' => true]);
    }

    if ($action === 'delete') {
        $db->prepare("DELETE FROM applications WHERE id = ?")->execute([$id]);
        jsonOut(['success' => true]);
    }

    fail('Invalid action.');

} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Could not process the application.', 500);
}
