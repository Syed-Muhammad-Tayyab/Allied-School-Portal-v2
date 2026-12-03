<?php
// Allied School Portal — Authentication Endpoint
// Path: api/auth.php
// Actions: login, logout, me, verify (re-check head admin password)

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();

$action = $_GET['action'] ?? '';

try {
    if ($action === 'me') {
        jsonOut([
            'success' => true,
            'user'    => currentAdmin(),
            'student' => currentStudent(),
            'csrf'    => $_SESSION['csrf'],
        ]);
    }

    if ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        jsonOut(['success' => true]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('POST required.', 405);

    // Simple brute-force protection: 8 failed attempts → 5 minute lock (per session)
    $now = time();
    $att = $_SESSION['login_attempts'] ?? ['count' => 0, 'until' => 0];
    if ($att['until'] > $now) {
        fail('Too many failed attempts. Try again in ' . ceil(($att['until'] - $now) / 60) . ' minute(s).', 429);
    }
    $registerFailure = function () use (&$att, $now) {
        $att['count']++;
        if ($att['count'] >= 8) { $att = ['count' => 0, 'until' => $now + 300]; }
        $_SESSION['login_attempts'] = $att;
    };

    $db = getDB();
    $input = readJson();

    if ($action === 'verify') {
        // Used before opening the Co-Admin manager
        $u = requireHeadAdmin();
        requireCsrf();
        $st = $db->prepare("SELECT password FROM users WHERE username = ?");
        $st->execute([$u['username']]);
        if (!checkPassword($input['password'] ?? '', $st->fetchColumn())) {
            $registerFailure();
            fail('Wrong password.', 401);
        }
        jsonOut(['success' => true]);
    }

    if ($action !== 'login') fail('Invalid action.');

    $loginType = $input['loginType'] ?? 'admin';
    $password  = (string)($input['password'] ?? '');

    if ($loginType === 'admin') {
        $username = str($input['username'] ?? '', 50);
        if ($username === '' || $password === '') fail('Username and Password are required.');

        $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || !checkPassword($password, $user['password'], $rehash)) {
            $registerFailure();
            fail('Invalid username or password.', 401);
        }
        if ($rehash) {
            $db->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$rehash, $user['id']]);
        }

        $perms = [];
        if ($user['permissions'] === 'all') $perms = ['all'];
        elseif (!empty($user['permissions'])) $perms = array_values(array_filter(array_map('trim', explode(',', $user['permissions']))));

        session_regenerate_id(true);
        $_SESSION['login_attempts'] = ['count' => 0, 'until' => 0];
        $_SESSION['user'] = ['username' => $user['username'], 'role' => $user['role'], 'permissions' => $perms];
        $_SESSION['student'] = null;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));

        jsonOut(['success' => true, 'user' => $_SESSION['user'], 'csrf' => $_SESSION['csrf']]);
    }

    if ($loginType === 'student') {
        $idNumber = strtoupper(str($input['studentId'] ?? '', 30));
        if ($idNumber === '' || $password === '') fail('Student ID and Password are required.');

        $stmt = $db->prepare("SELECT * FROM students WHERE id_number = ?");
        $stmt->execute([$idNumber]);
        $student = $stmt->fetch();

        if (!$student || !checkPassword($password, $student['password'], $rehash)) {
            $registerFailure();
            fail('Invalid Student ID or Password.', 401);
        }
        if (($student['status'] ?? 'active') === 'inactive') {
            fail('This student account is inactive. Please contact the school office.', 403);
        }
        if ($rehash) {
            $db->prepare("UPDATE students SET password = ? WHERE id_number = ?")->execute([$rehash, $student['id_number']]);
        }

        session_regenerate_id(true);
        $_SESSION['login_attempts'] = ['count' => 0, 'until' => 0];
        $_SESSION['student'] = [
            'idNumber'   => $student['id_number'],
            'name'       => $student['name'],
            'classId'    => (int)$student['class_id'],
            'section'    => $student['section'] ?? 'All',
            'rollNo'     => $student['roll_no'] ?? '',
            'fatherName' => $student['father_name'],
            'phone'      => $student['phone'],
            'address'    => $student['address'],
        ];
        $_SESSION['user'] = null;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));

        jsonOut(['success' => true, 'student' => $_SESSION['student'], 'csrf' => $_SESSION['csrf']]);
    }

    fail('Invalid login type specified.');

} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Server error while signing in.', 500);
}
