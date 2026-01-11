<?php
session_start();
if (!isset($_SESSION['admin'])) {
  http_response_code(401);
  exit;
}

$file = "../data/products.json";
echo file_get_contents($file);
