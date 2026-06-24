<?php

$user = $pdo->query("SELECT * FROM users WHERE id = " . $_SESSION['user_id'])->fetch();

if (isset($_POST['edit'])) {

    $name = $_POST['name'];

    // обновляем имя
    $stmt = $pdo->prepare("UPDATE users SET name = :name WHERE id = :id");
    $stmt->execute([
        'name' => $name,
        'id' => $_SESSION['user_id']
    ]);

    // обработка аватарки
    if (!empty($_FILES['avatar']['name'])) {

        $file = $_FILES['avatar'];

        $allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (in_array($file['type'], $allowed)) {

            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = uniqid('avatar_') . '.' . $ext;

            $uploadPath = __DIR__ . "/../../images/avatars/" . $fileName;

            move_uploaded_file($file['tmp_name'], $uploadPath);

            $stmt = $pdo->prepare("UPDATE users SET avatar = :avatar WHERE id = :id");
            $stmt->execute([
                'avatar' => $fileName,
                'id' => $_SESSION['user_id']
            ]);
        }
    }

    header("Location: ?page=profile");
    exit();
}

?>
<main class="admin-page">

    <div class="container">

        <section class="profile-edit">

            <h1 class="section-title">
                Редактирование профиля
            </h1>

            <div class="section-divider">
                <span>◆</span>
            </div>

            <form method="POST" enctype="multipart/form-data">

                <div class="profile-edit-card">

                    <div class="avatar-editor">
                        <img src="<?= !empty($user['avatar']) ? 'images/avatars/' . $user['avatar'] : './images/solaire.webp' ?>"
                            alt="Аватар" class="profile-avatar-preview">

                        <label class="btn btn-secondary">
                            Выбрать аватар
                            <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp" hidden>
                        </label>

                    </div>

                    <div class="profile-edit-form">

                        <div class="form-group">
                            <label>Никнейм</label>

                            <input type="text" value="<?= $user['name'] ?>" placeholder="Введите никнейм" name="name">
                        </div>

                        <div class="form-actions">

                            <button name="edit" type="submit" class="btn btn-primary">
                                Сохранить изменения
                            </button>

                            <a href="?page=profile" class="btn btn-secondary">
                                Отмена
                            </a>

                        </div>

                    </div>

            </form>

    </div>

    </section>

    </div>

</main>