<?php
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');
$rows = array_map(fn($r) => [
    'id' => (int)$r['id'], 'brand' => brand_full($r['brand']), 'status' => $r['status'], 'city' => $r['city'],
    'state' => $r['state'], 'phone' => $r['phone'], 'address' => $r['address'],
], all_locations());
echo json_encode($rows);
