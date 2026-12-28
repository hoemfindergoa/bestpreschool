<?php
require_once __DIR__ . '/_inc.php';
header('Content-Type: application/json');
echo json_encode(['new' => can('leads') ? (int)db()->query("SELECT COUNT(*) FROM leads WHERE status='new'")->fetchColumn() : 0]);
