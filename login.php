<?php
declare(strict_types=1);

// DEBUG (para tarea). Luego lo quitamos.
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(["error" => "Método no permitido"]);
  exit;
}

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!is_array($data)) {
  http_response_code(400);
  echo json_encode([
    "error" => "Body JSON inválido",
    "raw" => $raw
  ]);
  exit;
}

$username = trim((string)($data["username"] ?? ""));
$password = trim((string)($data["password"] ?? ""));

if ($username === "" || $password === "") {
  http_response_code(400);
  echo json_encode(["error" => "Faltan credenciales"]);
  exit;
}

$host = "127.0.0.1";
$db   = "login_db";
$user = "root";
$pass = "root";
$port = 3306;

try {
  // Verifica si tienes el driver PDO MySQL
  if (!in_array("mysql", PDO::getAvailableDrivers(), true)) {
    throw new Exception("PDO MySQL no está habilitado en PHP. Habilita pdo_mysql.");
  }

  $pdo = new PDO(
    "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",
    $user,
    $pass,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
  );

  $stmt = $pdo->prepare("SELECT username, password FROM users WHERE username = ? LIMIT 1");
  $stmt->execute([$username]);
  $row = $stmt->fetch();

  if ($row && $row["password"] === $password) {
    http_response_code(200);
    echo json_encode(["ok" => true, "message" => "Login OK", "user" => $row["username"]]);
    exit;
  }

  http_response_code(401);
  echo json_encode(["ok" => false, "message" => "Credenciales inválidas"]);
  exit;

} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode([
    "error" => "Error en login.php",
    "detail" => $e->getMessage(),
    "file" => $e->getFile(),
    "line" => $e->getLine()
  ]);
  exit;
}