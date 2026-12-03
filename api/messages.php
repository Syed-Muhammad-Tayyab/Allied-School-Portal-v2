<?php
// Allied School Portal — Contact Form Inbox
// Path: api/messages.php
//   POST ?action=send   (public)  → landing page contact form
//   GET  ?action=list   (admin)
//   POST ?action=read   (admin)   → mark as read
//   POST ?action=delete (admin)

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();

$action = $_GET['action'] ?? '';

try {
    $db = getDB();

    if ($action === 'send') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('POST required.', 405);
        $in = readJson();
        if (!empty($in['website'])) jsonOut(['success' => true]); // honeypot
        if (!empty($_SESSION['last_msg']) && time() - $_SESSION['last_msg'] < 20) fail('Please wait a few seconds before sending another message.', 429);

        $name  = str($in['name'] ?? '', 100);
        $email = str($in['email'] ?? '', 120);
        $body  = str($in['body'] ?? '', 3000);
        if ($name === '' || $body === '') fail('Your name and a message are required.');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) fail('Please enter a valid email address.');

        $db->prepare("INSERT INTO messages (name, email, phone, subject, body) VALUES (?, ?, ?, ?, ?)")
           ->execute([$name, $email, str($in['phone'] ?? '', 30), str($in['subject'] ?? '', 150), $body]);
        $_SESSION['last_msg'] = time();
        jsonOut(['success' => true]);
    }

    requireAdmin();

    if ($action === 'list') {
        $rows = $db->query("SELECT * FROM messages ORDER BY is_read ASC, id DESC LIMIT 500")->fetchAll();
        foreach ($rows as &$r) { $r['id'] = (int)$r['id']; $r['is_read'] = (int)$r['is_read']; }
        jsonOut(['success' => true, 'messages' => $rows]);
    }

    requireCsrf();
    $id = (int)(readJson()['id'] ?? 0);
    if (!$id) fail('Missing message id.');

    if ($action === 'read') {
        $db->prepare("UPDATE messages SET is_read = 1 WHERE id = ?")->execute([$id]);
        jsonOut(['success' => true]);
    }
    if ($action === 'delete') {
        $db->prepare("DELETE FROM messages WHERE id = ?")->execute([$id]);
        jsonOut(['success' => true]);
    }

    fail('Invalid action.');

} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Could not process the message.', 500);
}
