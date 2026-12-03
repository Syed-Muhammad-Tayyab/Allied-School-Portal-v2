<?php
// Allied School Portal — School Information Settings
// Path: api/settings.php   POST ?action=school_info  (admin)
// Read access is through api/get_data.php (data.school_info).

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();
requireAdmin();
requireCsrf();

$action = $_GET['action'] ?? '';

try {
    if ($action !== 'school_info') fail('Invalid action.');
    $in = readJson();
    $info = [
        'name'      => str($in['name'] ?? '', 120) ?: 'Allied School',
        'addr'      => str($in['addr'] ?? '', 255),
        'phone'     => str($in['phone'] ?? '', 60),
        'principal' => str($in['principal'] ?? '', 120),
        'bank'      => str($in['bank'] ?? '', 100),
        'account'   => str($in['account'] ?? '', 60),
        'owner'     => str($in['owner'] ?? '', 150),
    ];
    getDB()->prepare("INSERT INTO settings (skey, svalue) VALUES ('school_info', ?) ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)")
           ->execute([json_encode($info, JSON_UNESCAPED_UNICODE)]);
    jsonOut(['success' => true, 'school_info' => $info]);
} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Could not save settings.', 500);
}
