<?php

if ($USER["role"] !== "admin") {
    header("Location: ?page=profile");
    exit;
}

// SELECT COUNT(DISTINCT us.stage_id) AS completed_stages
//     FROM user_stages us
//     WHERE us.user_id = ?

$users = $pdo->query("SELECT u.id, u.name, u.email, 
COUNT(DISTINCT us.stage_id) stages_count, COUNT(DISTINCT s.id) stickers_count FROM users u LEFT JOIN user_stages us on us.user_id = u.id 
LEFT JOIN stickers s on s.stage_id = us.stage_id
GROUP BY u.id")->fetchAll();

$rewards = $pdo->query("SELECT COUNT(*) AS total FROM user_stages")->fetch()['total'];

$stickers = $pdo->query("SELECT COUNT(*) AS totalStickers FROM stickers")->fetch()['totalStickers'];

$claimedStickers = $pdo->query("SELECT COUNT(*) AS claimedStickers FROM user_stages us LEFT JOIN stickers s ON us.stage_id = s.stage_id")->fetch()['claimedStickers'];

$stickersAll = $pdo->query("SELECT * FROM stickers LEFT JOIN stages s on s.id = stickers.stage_id")->fetchAll();

$countStages = $pdo->query("SELECT COUNT(s.id) count FROM stages s")->fetch()["count"];


?>

<main class="admin-page">

    <div class="container">

        <h1 class="section-title">Панель администратора</h1>

        <div class="section-divider">
            <span>◆</span>
        </div>

        <!-- Статистика -->
        <div class="admin-stats">

            <div class="stat-item">
                <span class="stat-number">
                    <?= count($users) ?>
                </span>
                <span class="stat-label">Пользователей</span>
            </div>

            <div class="stat-item">
                <span class="stat-number">
                    <?= $stickers ?>
                </span>
                <span class="stat-label">Наград</span>
            </div>

            <div class="stat-item">
                <span class="stat-number">
                    <?= $claimedStickers ?>
                </span>
                <span class="stat-label">Получено наград</span>
            </div>

            <div class="stat-item">
                <span class="stat-number">
                    <?= $rewards ?>
                </span>
                <span class="stat-label">Пройдено этапов</span>
            </div>

        </div>

        <!-- Награды -->
        <section class="admin-section">

            <div class="admin-section-header sticky">
                <h2>Управление наградами</h2>

                <a href="?page=admin-edit-card&action=create" class="btn btn-primary">
                    Добавить награду
                </a>
            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Изображение</th>
                            <th>Этап</th>
                            <th>Действия</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($stickersAll as $stage): ?>

                            <tr>
                                <td>
                                    <img src="./images/<?= $stage["image_path"] ? 'rewards/' . $stage["image_path"] : "solaire.webp" ?>"
                                        alt="<?= $stage["name"] ?>" class="reward-thumb">
                                </td>


                                <td><?= $stage["name"] ?></td>

                                <td>
                                    <div class="table-actions">
                                        <a href="?page=admin-edit-card&action=edit&id=<?= $stage["id"] ?>"
                                            class="btn btn-secondary">Изменить</a>
                                        <button class="btn btn-primary">Удалить</button>
                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Пользователи -->
        <section class="admin-section">

            <h2 class="sticky">Зарегистрированные игроки</h2>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Никнейм</th>
                            <th>Email</th>
                            <th>Этапов</th>
                            <th>Наград</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($users as $user): ?>

                            <tr>
                                <td><?= $user["id"] ?></td>
                                <td>
                                    <?= $user["name"] ?>
                                </td>
                                <td><?= $user["email"] ?></td>
                                <td><?= $user["stages_count"] . "/" . $countStages ?></td>
                                <td>
                                    <?= $user["stickers_count"] ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>



                    </tbody>

                </table>

            </div>

        </section>

    </div>

</main>