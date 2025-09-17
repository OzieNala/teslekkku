<?php
// Simple PDO connection helper
// Configure using these constants or environment variables
// define('DB_HOST', '127.0.0.1');
// define('DB_NAME', 'otf_db');
// define('DB_USER', 'root');
// define('DB_PASS', '');

function otf_db(): ?PDO {
	$host = defined('DB_HOST') ? DB_HOST : getenv('DB_HOST');
	$name = defined('DB_NAME') ? DB_NAME : getenv('DB_NAME');
	$user = defined('DB_USER') ? DB_USER : getenv('DB_USER');
	$pass = defined('DB_PASS') ? DB_PASS : getenv('DB_PASS');
	if (!$host || !$name || $user === false) return null;
	try {
		$dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
		$pdo = new PDO($dsn, $user, $pass ?: '', [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		]);
		return $pdo;
	} catch (Throwable $e) {
		return null;
	}
}

function db_row($pdo, $sql, $params = []) {
	$stmt = $pdo->prepare($sql);
	$stmt->execute($params);
	return $stmt->fetch();
}
function db_all($pdo, $sql, $params = []) {
	$stmt = $pdo->prepare($sql);
	$stmt->execute($params);
	return $stmt->fetchAll();
}
function db_exec($pdo, $sql, $params = []) {
	$stmt = $pdo->prepare($sql);
	return $stmt->execute($params);
} 