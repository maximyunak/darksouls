<?php

$errors = [];

if (isset($_POST["register"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $passwordConfirm = $_POST["password_confirm"];
    $terms = $_POST["terms"] ?? null;

    if (empty($name) || mb_strlen(trim($name)) < 2) {
        $errors['name'] = 'Введите корректное имя (не менее 2 символов)';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email';
    } else {
        $isExistEmail = $pdo->query("SELECT * FROM users WHERE email = '$email'")->fetch();
        if ($isExistEmail) {
            $errors['email'] = 'Пользователь с таким email уже существует';
        }
    }

    if ($terms !== 'on') {
        $errors['terms'] = 'Вы должны принять условия';
    }

    if (empty($password) || mb_strlen($password) < 6) {
        $errors['password'] = 'Пароль должен быть не менее 6 символов';
    }

    if ($password !== $passwordConfirm) {
        $errors['password_confirm'] = 'Пароли не совпадают';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hash')");
        exit(header('Location: ?page=login'));
    }



}

?>

<main class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Регистрация</h1>
            <p>Создай аккаунт и начни свой путь через мрачный мир Лордрана.</p>
        </div>

        <form id="register-form" method="post">
            <div class="form-group">
                <label class="form-label" for="username">Имя персонажа</label>
                <input class="form-input" type="text" id="username" name="name" placeholder="Избранный Нежить">
                <?php if (isset($errors['name'])): ?>
                    <span class="form-error">
                        <?= $errors['name'] ?>
                    </span>
                <?php endif; ?>

            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-input" type="email" id="email" name="email" placeholder="ash@lordran.ru">
                <?php if (isset($errors['email'])): ?>
                    <span class="form-error">
                        <?= $errors['email'] ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Пароль</label>
                <input class="form-input" type="password" id="password" name="password"
                    placeholder="Минимум 6 символов">
                <?php if (isset($errors['password'])): ?>
                    <span class="form-error">
                        <?= $errors['password'] ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="confirm">Подтверждение пароля</label>
                <input class="form-input" type="password" id="confirm" name="password_confirm"
                    placeholder="Повторите пароль">
                <?php if (isset($errors['password_confirm'])): ?>
                    <span class="form-error">
                        <?= $errors['password_confirm'] ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="checkbox" name="terms">
                    Я принимаю условия и готов к испытаниям
                </label>
                <?php if (isset($errors['terms'])): ?>
                    <span class="form-error">
                        <?= $errors['terms'] ?>
                    </span>
                <?php endif; ?>
            </div>

            <button name="register" type="submit" class="btn btn-primary btn-full">Создать аккаунт</button>
        </form>

        <p class="form-footer">
            Уже есть аккаунт? <a href="login.html">Войти</a>
        </p>
    </div>
</main>