<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

try {
  $pdo = new PDO(
    "mysql:host=127.0.0.1;port=3306;dbname=login_db;charset=utf8mb4",
    "root",
    "root"
  );
  echo "✅ Conexión OK";
} catch (Throwable $e) {
  echo "❌ Error conexión: " . $e->getMessage();
}