<?php
session_start();
if (!isset($_SESSION['admin'])) {
  http_response_code(401);
  exit;
}

$file = "../data/products.json";
$data = json_decode(file_get_contents($file), true);

$id = $_GET['id'];
$data = array_values(array_filter($data, fn($p) => $p['id'] != $id));

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
echo json_encode(["success" => true]);
