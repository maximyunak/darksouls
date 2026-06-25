<?php

$USER = null;

if (isset($_SESSION["user_id"])) {
  $USER = $pdo->query("SELECT * FROM users WHERE id = " . $_SESSION['user_id'])->fetch();

  if (!$USER) {
    unset($_SESSION['uid']);
  }
}

if (isset($_POST["logout"])) {
  session_unset();

  exit(header("Location: ?page=login"));
}