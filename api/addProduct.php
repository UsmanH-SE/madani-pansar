<?php
session_start();
if (!isset($_SESSION['admin'])) {
  http_response_code(401);
  exit;
}

$file = "../data/products.json";
$data = json_decode(file_get_contents($file), true);

$product = json_decode(file_get_contents("php://input"), true);
$product['id'] = time();

$data[] = $product;

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
echo json_encode(["success" => true]);
