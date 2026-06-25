<?php

if ($USER["role"] !== "admin") {
    header("Location: ?page=profile");
    exit;
}

$sticker_id = isset($_GET["id"]) ? (int) $_GET['id'] : 0;
$is_edit = $sticker_id > 0;

$sticker = [
    "name" => "",
    "stage_id" => "",
    "image_path" => "",
    "created_at" => "",
];

if ($is_edit) {
    $row = $pdo->query("SELECT * FROM stickers WHERE id = " . $sticker_id)->fetch();

    if (!$row) {
        Header("Location: ?page=admin");
        exit;
    }

    $sticker = $row;
}

$stages = $pdo->query("SELECT * FROM stages")->fetchAll();

if (isset($_POST["edit"])) {
    $name = $_POST["name"];
    $stage_id = $_POST["stage_id"];

    $stmt = $pdo->prepare("UPDATE stickers SET name = :name, stage_id = :stage_id WHERE id = :id");
    $stmt->execute([
        'name' => $name,
        'id' => $sticker_id,
        "stage_id" => $stage_id,
    ]);

    $file = $_FILES["image"];

    $allowed = ['image/jpeg', 'image/png', 'image/webp'];

    if (in_array($file['type'], $allowed)) {

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid('reward') . '.' . $ext;

        $uploadPath = __DIR__ . "/../../images/rewards/" . $fileName;

        move_uploaded_file($file['tmp_name'], $uploadPath);

        $stmt = $pdo->prepare("UPDATE stickers SET image_path = :image_path WHERE id = :id");
        $stmt->execute([
            'image_path' => $fileName,
            'id' => $sticker_id,
        ]);
    }
    header("Location: ?page=admin");
}



if (isset($_POST["create"])) {
    $name = $_POST["name"];
    $stage_id = $_POST["stage_id"];
    $image_path = "";

    $file = $_FILES["image"];
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];

    if (in_array($file['type'], $allowed)) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid('reward') . '.' . $ext;
        $uploadPath = __DIR__ . "/../../images/rewards/" . $fileName;

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $image_path = $fileName;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO stickers (name, stage_id, image_path) VALUES (:name, :stage_id, :image_path)");
    $stmt->execute([
        'name' => $name,
        'stage_id' => $stage_id,
        'image_path' => $image_path,
    ]);

    header("Location: ?page=admin");
    exit;
}


?>

<main class="admin-page">
    <section class="admin-form-section">

        <div class="container">
            <h1 class="section-title"><?= $is_edit ? "Редактирование" : "Создание" ?></h1>
            <div class="section-divider">
                <span>◆</span>
            </div>

            <div class="admin-form-card">

                <h2>
                    <?= $is_edit ? "Редактировать стикер" : "Создание стикера" ?>
                </h2>

                <form class="admin-form" method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label>Название стикера</label>
                        <input name="name" value="<?= $sticker["name"] ?>" type="text"
                            placeholder="Например: Стикер «Анор Лондо»">
                    </div>

                    <div class="form-group">
                        <label>Локация</label>

                        <select name="stage_id">
                            <?php foreach ($stages as $stage): ?>
                                <option value="<?= (int) $stage["id"] ?>" <?= ((int) $stage["id"] === (int) $sticker_id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($stage["name"]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Изображение стикера</label>

                        <input name="image" type="file" accept="image/png,image/jpeg,image/webp">
                    </div>

                    <div class="form-actions">
                        <button name="<?= $is_edit ? "edit" : "create" ?>" type="submit" class="btn btn-primary">
                            Сохранить
                        </button>

                        <a href="?page=admin" type="reset" class="btn btn-secondary">
                            Отмена
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </section>
</main>