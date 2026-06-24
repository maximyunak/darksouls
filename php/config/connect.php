<?php

$host = 'localhost';
$database = 'darksouls';
$login = 'root';
$pass = 'password';
$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

$pdo = null;

try {
  $pdo = new PDO($dsn, $login, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $error) {

}
