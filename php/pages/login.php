<?php

$errors = [];

if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email';
    } else {
        $isExistEmail = $pdo->query("SELECT * FROM users WHERE email = '$email'")->fetch();
        if (!$isExistEmail) {
            $errors['email'] = 'Пользователь с таким email не найден';
        }
    }
    if (empty($password)) {
        $errors['password'] = 'Введите пароль';
    }

    if (empty($errors)) {
        $user = $pdo->query("SELECT * FROM users WHERE email = '$email'")->fetch();
        if (!$user) {
            $errors['auth'] = "Пользователь с таким email не найден";
        } elseif (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            exit(header('Location: ?page=profile'));
        } else {
            $errors['auth'] = "Неверный пароль";
        }

    }
}


?>


<main class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Вход</h1>
            <p>Возвращайся, Избранный Нежить. Твоё путешествие продолжается.</p>
        </div>

        <form id="login-form" method="post">
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-input" type="email" id="email" name="email" placeholder="ash@lordran.ru">
                <?php if (isset($errors['email'])): ?>
                    <span class="form-error">
                        <?= $errors["email"] ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Пароль</label>
                <input class="form-input" type="password" id="password" name="password" placeholder="••••••••">
                <?php if (isset($errors['password'])): ?>
                    <span class="form-error">
                        <?= $errors["password"] ?>
                    </span>
                <?php endif; ?>
            </div>
            <?php if (isset($errors['auth'])): ?>
                <span>
                    <?= $erros['auth'] ?>
                </span>
            <?php endif ?>
            <button name="login" type="submit" class="btn btn-primary btn-full">Войти</button>
        </form>

        <p class="form-footer">
            Нет аккаунта? <a href="?page=register">Зарегистрироваться</a>
        </p>
    </div>
</main>