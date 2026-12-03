<?php
// Allied School Portal — Health check (used by Docker and uptime monitors)
// Path: api/health.php

require_once dirname(__DIR__) . '/config/db.php';

try {
    getDB()->query('SELECT 1');
    jsonOut(['success' => true, 'status' => 'ok', 'php' => PHP_VERSION, 'time' => date('c')]);
} catch (Throwable $e) {
    fail('database unavailable', 503);
}
