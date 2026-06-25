<?php session_start(); ?>
<?php include __DIR__ . '/php/config/connect.php'; ?>
<?php include __DIR__ . '/php/config/check_auth.php' ?>
<?php

$page = $_GET['page'] ?? 'home';

$pageFiles = [
  'home' => 'index.php',
  'profile' => 'profile.php',
  'admin' => 'admin.php',
  'login' => 'login.php',
  'register' => 'register.php',
  'profile-edit' => 'profile-edit.php',
  'admin-edit-card' => 'admin-edit-card.php',
];


$showFooter = !in_array($page, ["login", "register"], true);
?>
<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dark Souls: Путь Избранного Нежити</title>
  <script src="./js/main.js" defer></script>
  <script src="./js/stages.js" defer></script>
  <link rel="stylesheet" href="./css/style.css">
</head>

<body>

  <!-- <?php include __DIR__ . '/php/components/header.php'; ?> -->

  <?php
  if (isset($pageFiles[$page])) {
    include __DIR__ . '/php/pages/' . $pageFiles[$page];
  } else {
    http_response_code(404);
    echo '<main><div class="container"><h1>Страница не найдена</h1></div></main>';
  }
  ?>

  <?php if ($showFooter): ?>
    <?php include __DIR__ . '/php/components/footer.php'; ?>
  <?php endif; ?>

</body>

</html>