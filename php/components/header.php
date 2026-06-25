<header class="header">
  <div class="container header-inner">
    <a href="?page=home" class="logo">
      <img src="./images/logohoriz.svg" alt="logo">
    </a>

    <button class="burger" aria-label="Открыть меню">
      <span class="burger-line"></span>
      <span class="burger-line"></span>
      <span class="burger-line"></span>
    </button>

    <nav class="nav">
      <ul class="nav-list">
        <li><a href="?page=home#about" class="nav-link">О игре</a></li>
        <li><a href="?page=home#stages" class="nav-link">Этапы</a></li>
        <li><a href="?page=home#faq" class="nav-link">FAQ</a></li>
        <?php if ($USER && $USER["role"] === "admin"): ?>
          <li><a href="?page=admin" class="nav-link">Админка</a></li>

        <?php endif ?>
      </ul>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="?page=profile" class="btn">Профиль</a>

      <?php else: ?>
        <div class="nav-auth">
          <a href="?page=login" class="btn btn-secondary">Вход</a>
          <a href="?page=register" class="btn btn-primary">Регистрация</a>
        </div>
      <?php endif; ?>
    </nav>
  </div>
</header>