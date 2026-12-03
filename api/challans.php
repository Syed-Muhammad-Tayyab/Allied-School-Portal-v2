<?php
// Allied School Portal — Fee Challans (saved in MySQL)
// Path: api/challans.php
//   POST ?action=generate → create one challan per selected student
//   GET  ?action=list[&status=paid|unpaid][&month=..][&q=..]
//   POST ?action=status   → { id, status: paid|unpaid }
//   POST ?action=delete   → { id }
// Permission: "fee" (Head Admin always has it)

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();
requireAdmin('fee');

$action = $_GET['action'] ?? '';

try {
    $db = getDB();

    if ($action === 'list') {
        $where = [];
        $args = [];
        if (in_array($_GET['status'] ?? '', ['paid', 'unpaid'], true)) { $where[] = 'status = ?'; $args[] = $_GET['status']; }
        if (!empty($_GET['month'])) { $where[] = 'fee_month = ?'; $args[] = str($_GET['month'], 40); }
        if (!empty($_GET['q'])) {
            $where[] = '(student_name LIKE ? OR student_id LIKE ? OR challan_no LIKE ?)';
            $q = '%' . str($_GET['q'], 60) . '%';
            array_push($args, $q, $q, $q);
        }
        $sql = "SELECT * FROM challans" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY id DESC LIMIT 1000";
        $st = $db->prepare($sql);
        $st->execute($args);
        $rows = $st->fetchAll();
        foreach ($rows as &$r) { $r['id'] = (int)$r['id']; $r['amount'] = (int)$r['amount']; $r['fine'] = (int)$r['fine']; }
        $months = $db->query("SELECT DISTINCT fee_month FROM challans WHERE fee_month <> '' ORDER BY id DESC")->fetchAll(PDO::FETCH_COLUMN);
        jsonOut(['success' => true, 'challans' => $rows, 'months' => array_values(array_unique($months))]);
    }

    requireCsrf();
    $in = readJson();

    if ($action === 'generate') {
        $amount = (int)($in['amount'] ?? 0);
        $fine   = max(0, (int)($in['fine'] ?? 0));
        $bank   = str($in['bank'] ?? '', 100);
        $acct   = str($in['account'] ?? '', 60);
        $owner  = str($in['owner'] ?? '', 150);
        $month  = str($in['month'] ?? '', 40);
        $due    = preg_match('/^\d{4}-\d{2}-\d{2}$/', $in['dueDate'] ?? '') ? $in['dueDate'] : null;
        $sel    = $in['selections'] ?? [];
        if ($amount <= 0) fail('Please enter a valid fee amount.');
        if ($bank === '' || $acct === '') fail('Bank name and account number are required.');
        if (!is_array($sel) || !$sel) fail('Please select at least one class/section.');

        // Collect active students for each selected class + section
        $students = [];
        $q = $db->prepare("SELECT s.id_number, s.name, s.father_name, s.phone, s.section, s.roll_no, c.name AS class_name
                           FROM students s JOIN classes c ON c.id = s.class_id
                           WHERE s.class_id = ? AND s.status = 'active' AND (? = 'All' OR s.section = ?)
                           ORDER BY s.roll_no, s.name");
        foreach ($sel as $pick) {
            $cid = (int)($pick['classId'] ?? 0);
            $sec = str($pick['section'] ?? 'All', 30) ?: 'All';
            $q->execute([$cid, $sec, $sec]);
            foreach ($q->fetchAll() as $s) $students[$s['id_number']] = $s; // de-duplicate
        }
        if (!$students) fail('No active students found in the selected classes/sections.');
        if (!empty($in['skipExisting']) && $month !== '') {
            $chk = $db->prepare("SELECT student_id FROM challans WHERE fee_month = ?");
            $chk->execute([$month]);
            foreach ($chk->fetchAll(PDO::FETCH_COLUMN) as $sid) unset($students[$sid]);
            if (!$students) fail('Every selected student already has a challan for ' . $month . '.');
        }

        $ins = $db->prepare("INSERT INTO challans (challan_no, student_id, student_name, class_name, section, fee_month, amount, fine, due_date, bank, account_no, account_title)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $setNo = $db->prepare("UPDATE challans SET challan_no = ? WHERE id = ?");
        $out = [];
        $db->beginTransaction();
        foreach ($students as $s) {
            $tmp = 'TMP-' . bin2hex(random_bytes(8));
            $ins->execute([$tmp, $s['id_number'], $s['name'], $s['class_name'], $s['section'], $month, $amount, $fine, $due, $bank, $acct, $owner]);
            $newId = (int)$db->lastInsertId();
            $no = 'CH-' . date('Ym') . '-' . str_pad((string)$newId, 6, '0', STR_PAD_LEFT);
            $setNo->execute([$no, $newId]);
            $out[] = [
                'id' => $newId, 'challanNo' => $no, 'studentId' => $s['id_number'], 'name' => $s['name'],
                'fatherName' => $s['father_name'], 'phone' => $s['phone'], 'roll' => $s['roll_no'] ?: $s['id_number'],
                'className' => $s['class_name'], 'section' => $s['section'],
            ];
        }
        $db->commit();
        jsonOut(['success' => true, 'challans' => $out]);
    }

    $id = (int)($in['id'] ?? 0);
    if (!$id) fail('Missing challan id.');

    if ($action === 'status') {
        $status = ($in['status'] ?? '') === 'paid' ? 'paid' : 'unpaid';
        $db->prepare("UPDATE challans SET status = ?, paid_at = " . ($status === 'paid' ? 'NOW()' : 'NULL') . " WHERE id = ?")->execute([$status, $id]);
        jsonOut(['success' => true]);
    }

    if ($action === 'delete') {
        $db->prepare("DELETE FROM challans WHERE id = ?")->execute([$id]);
        jsonOut(['success' => true]);
    }

    fail('Invalid action.');

} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    fail(APP_DEBUG ? $e->getMessage() : 'Could not process challans.', 500);
}
