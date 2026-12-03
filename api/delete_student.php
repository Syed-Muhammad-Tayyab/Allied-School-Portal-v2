<?php
// Allied School Portal — Delete Student Account Endpoint
// Path: api/delete_student.php

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();
requireAdmin('student_management');
requireCsrf();

try {
    $idNumber = str(readJson()['idNumber'] ?? '', 30);
    if ($idNumber === '') fail('Missing student ID number.');
    $st = getDB()->prepare("DELETE FROM students WHERE id_number = ?");
    $st->execute([$idNumber]);
    if (!$st->rowCount()) fail('Student not found.', 404);
    jsonOut(['success' => true]);
} catch (Throwable $e) {
    fail(APP_DEBUG ? $e->getMessage() : 'Could not delete the student.', 500);
}
