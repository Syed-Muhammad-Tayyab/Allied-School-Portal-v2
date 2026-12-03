<?php
// Allied School Portal — Fetch Portal Datasets Endpoint
// Path: api/get_data.php
// Public content for everyone; private data only for the right role.

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();

try {
    $db = getDB();
    $data = [];
    $admin = currentAdmin();
    $student = currentStudent();
    $intify = function (array &$rows, array $cols = ['id']) {
        foreach ($rows as &$r) foreach ($cols as $c) if (isset($r[$c])) $r[$c] = (int)$r[$c];
    };

    // 1–3. Announcements, News, Teachers
    $data['announcements'] = $db->query("SELECT id, title, description AS `desc`, date, img FROM announcements ORDER BY date DESC, id DESC")->fetchAll();
    $intify($data['announcements']);
    $data['news'] = $db->query("SELECT id, title, description AS `desc`, date, img FROM news ORDER BY date DESC, id DESC")->fetchAll();
    $intify($data['news']);
    $data['teachers'] = $db->query("SELECT id, name, dept, qualification, img, bio, email FROM teachers ORDER BY id ASC")->fetchAll();
    $intify($data['teachers']);

    // 4. Classes → subjects → notes / weeks (3 queries instead of N+1)
    $classes  = $db->query("SELECT id, name, description AS `desc`, img FROM classes ORDER BY id ASC")->fetchAll();
    $subjects = $db->query("SELECT id, class_id, name, code, credits, overview, thumbnail, content_file, content_file_name FROM subjects ORDER BY id ASC")->fetchAll();
    $snotes   = $db->query("SELECT id, subject_id, topic, thumbnail, file, file_name FROM subject_notes ORDER BY id ASC")->fetchAll();
    $sweeks   = $db->query("SELECT subject_id, week_number, title, description FROM subject_weeks ORDER BY week_number ASC")->fetchAll();

    // Lecture files are for logged-in users only; guests still see topics
    $canSeeFiles = $admin || $student;

    $notesBySub = [];
    foreach ($snotes as $n) {
        $notesBySub[(int)$n['subject_id']][] = [
            'id' => (int)$n['id'], 'topic' => $n['topic'], 'thumbnail' => $n['thumbnail'],
            'file' => $canSeeFiles ? $n['file'] : null, 'fileName' => $n['file_name'],
        ];
    }
    $weeksBySub = [];
    foreach ($sweeks as $w) {
        $weeksBySub[(int)$w['subject_id']][] = [
            'weekNumber' => (int)$w['week_number'], 'title' => $w['title'], 'description' => $w['description'],
        ];
    }
    $coursesByClass = [];
    foreach ($subjects as $s) {
        $sid = (int)$s['id'];
        $coursesByClass[(int)$s['class_id']][] = [
            'id' => $sid, 'name' => $s['name'], 'code' => $s['code'], 'credits' => (int)$s['credits'],
            'overview' => $s['overview'], 'thumbnail' => $s['thumbnail'],
            'contentFile' => $canSeeFiles ? $s['content_file'] : null, 'contentFileName' => $s['content_file_name'],
            'notes' => $notesBySub[$sid] ?? [], 'weeks' => $canSeeFiles ? ($weeksBySub[$sid] ?? []) : [],
        ];
    }
    $data['departments'] = array_map(function ($c) use ($coursesByClass) {
        $id = (int)$c['id'];
        return [
            'id' => $id, 'name' => $c['name'], 'desc' => $c['desc'], 'img' => $c['img'],
            'semesters' => [['id' => 1, 'name' => 'Subjects', 'courses' => $coursesByClass[$id] ?? []]],
        ];
    }, $classes);

    // 5. Students — admins only, and NEVER with password hashes
    $data['students'] = [];
    if ($admin) {
        $rows = $db->query("SELECT id_number, name, class_id, section, roll_no, status, father_name, phone, address FROM students ORDER BY id_number ASC")->fetchAll();
        foreach ($rows as $s) {
            $data['students'][] = [
                'idNumber' => $s['id_number'], 'name' => $s['name'], 'classId' => (int)$s['class_id'],
                'section' => $s['section'] ?: 'All', 'roll' => $s['roll_no'] ?? '', 'status' => $s['status'] ?: 'active',
                'fatherName' => $s['father_name'], 'phone' => $s['phone'], 'address' => $s['address'],
            ];
        }
    }

    // 6–7. Past papers & notes (files only for logged-in users)
    $data['papers'] = array_map(function ($p) use ($canSeeFiles) {
        return ['id' => (int)$p['id'], 'title' => $p['title'], 'dept' => $p['dept'], 'semester' => (int)$p['semester'],
            'year' => $p['year'], 'img' => $p['img'], 'file' => $canSeeFiles ? $p['file'] : null, 'fileName' => $p['file_name']];
    }, $db->query("SELECT id, title, dept, semester, year, img, file, file_name FROM papers ORDER BY id DESC")->fetchAll());

    $data['notes'] = array_map(function ($n) use ($canSeeFiles) {
        return ['id' => (int)$n['id'], 'title' => $n['title'], 'dept' => $n['dept'], 'desc' => $n['description'],
            'img' => $n['img'], 'file' => $canSeeFiles ? $n['file'] : null, 'fileName' => $n['file_name']];
    }, $db->query("SELECT id, title, dept, description, img, file, file_name FROM notes ORDER BY id DESC")->fetchAll());

    // 8–12. Sports, Admissions, Campus, Buses, Gaming
    $data['sports'] = $db->query("SELECT id, name, description AS `desc`, schedule, img FROM sports ORDER BY id ASC")->fetchAll();
    $intify($data['sports']);
    $adm = $db->query("SELECT text, deadline, eligibility, fee FROM admissions WHERE id = 1")->fetch();
    $data['admissions'] = $adm ?: ['text' => '', 'deadline' => '', 'eligibility' => '', 'fee' => ''];
    $data['campus'] = $db->query("SELECT id, name, description AS `desc`, img FROM campus ORDER BY id ASC")->fetchAll();
    $intify($data['campus']);
    $data['buses'] = $db->query("SELECT id, route, description AS `desc`, schedule, img FROM buses ORDER BY id ASC")->fetchAll();
    $intify($data['buses']);
    $data['gaming'] = $db->query("SELECT id, name, description AS `desc`, schedule, img FROM gaming ORDER BY id ASC")->fetchAll();
    $intify($data['gaming']);

    // 13. School info (public — used on challans and the landing page)
    $si = $db->query("SELECT svalue FROM settings WHERE skey = 'school_info'")->fetchColumn();
    $data['school_info'] = $si ? (json_decode($si, true) ?: []) : [];

    // 14. Admin-only extras
    if ($admin) {
        if ($admin['role'] === 'head_admin') {
            $data['users'] = array_map(function ($u) {
                $perms = [];
                if (($u['permissions'] ?? '') === 'all') $perms = ['all'];
                elseif (!empty($u['permissions'])) $perms = array_map('trim', explode(',', $u['permissions']));
                return ['username' => $u['username'], 'role' => $u['role'], 'permissions' => $perms];
            }, $db->query("SELECT username, role, permissions FROM users ORDER BY id ASC")->fetchAll());
        }
        $data['counts'] = [
            'applications_pending' => (int)$db->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'")->fetchColumn(),
            'messages_unread'      => (int)$db->query("SELECT COUNT(*) FROM messages WHERE is_read = 0")->fetchColumn(),
            'challans_unpaid'      => (int)$db->query("SELECT COUNT(*) FROM challans WHERE status = 'unpaid'")->fetchColumn(),
            'challans_paid'        => (int)$db->query("SELECT COUNT(*) FROM challans WHERE status = 'paid'")->fetchColumn(),
            'fee_collected'        => (int)$db->query("SELECT COALESCE(SUM(amount),0) FROM challans WHERE status = 'paid'")->fetchColumn(),
        ];
    }

    // 15. Student-only: own fee challans
    if ($student) {
        $st = $db->prepare("SELECT challan_no, fee_month, amount, fine, due_date, status, paid_at, bank, account_no, account_title, class_name, section FROM challans WHERE student_id = ? ORDER BY id DESC LIMIT 24");
        $st->execute([$student['idNumber']]);
        $data['my_challans'] = $st->fetchAll();
    }

    jsonOut(['success' => true, 'data' => $data]);

} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Could not load portal data.', 500);
}
