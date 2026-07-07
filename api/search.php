<?php
require_once __DIR__ . '/includes/bootstrap.php';
requireRole('admin', 'staff', 'cashier');
$term = trim($_GET['q'] ?? '');
$results = $term !== '' ? Menu::search($term) : [];
jsonResponse(['results' => $results, 'count' => count($results)]);
