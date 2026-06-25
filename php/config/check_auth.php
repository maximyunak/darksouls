<?php

$USER = null;

if (isset($_SESSION["user_id"])) {
  $USER = $pdo->query("SELECT * FROM users WHERE id = " . $_SESSION['user_id'])->fetch();

  if (!$USER) {
    unset($_SESSION['uid']);
  }
}