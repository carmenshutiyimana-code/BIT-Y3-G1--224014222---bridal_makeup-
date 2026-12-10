<?php
header('Content-Type: application/json');
require dirname(dirname(__DIR__)) . '/app/bootstrap.php';
require dirname(dirname(__DIR__)) . '/app/models/Catalog.php';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
echo json_encode(array('success' => true, 'data' => (new Catalog($pdo))->services($search)));
