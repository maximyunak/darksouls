<?php

if ($USER["role"] !== "admin") {
    header("Location: ?page=profile");
    exit;
}

$users = $pdo->query("SELECT * FROM users")->fetchAll();

$rewards = $pdo->query("SELECT COUNT(*) AS total FROM user_stages")->fetch()['total'];

$stickers = $pdo->query("SELECT COUNT(*) AS totalStickers FROM stickers")->fetch()['totalStickers'];

$claimedStickers = $pdo->query("SELECT COUNT(*) AS claimedStickers FROM user_stages us LEFT JOIN stickers s ON us.stage_id = s.stage_id")->fetch()['claimedStickers'];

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
                        <tr>
                            <td>
                                <img src="./images/rewards/reward1.png" alt="Северное Прибежище Нежити"
                                    class="reward-thumb">
                            </td>


                            <td>Северное Прибежище Нежити</td>

                            <td>
                                <div class="table-actions">
                                    <a href="?page=admin-edit-card&action=edit&id=1"
                                        class="btn btn-secondary">Изменить</a>
                                    <button class="btn btn-primary">Удалить</button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <img src="./images/rewards/reward2.png" alt="Город Нежити" class="reward-thumb">
                            </td>


                            <td>Город Нежити</td>

                            <td>
                                <div class="table-actions">
                                    <button class="btn btn-secondary">Изменить</button>
                                    <button class="btn btn-primary">Удалить</button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <img src="./images/rewards/reward3.png" alt="Приход Нежити" class="reward-thumb">
                            </td>


                            <td>Приход Нежити</td>

                            <td>
                                <div class="table-actions">
                                    <button class="btn btn-secondary">Изменить</button>
                                    <button class="btn btn-primary">Удалить</button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <img src="./images/rewards/reward4.png" alt="Крепость Сена" class="reward-thumb">
                            </td>


                            <td>Крепость Сена</td>

                            <td>
                                <div class="table-actions">
                                    <button class="btn btn-secondary">Изменить</button>
                                    <button class="btn btn-primary">Удалить</button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <img src="./images/rewards/reward5.png" alt="Анор Лондо" class="reward-thumb">
                            </td>


                            <td>Анор Лондо</td>

                            <td>
                                <div class="table-actions">
                                    <button class="btn btn-secondary">Изменить</button>
                                    <button class="btn btn-primary">Удалить</button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <img src="./images/rewards/reward6.png" alt="Горнило Первого Пламени"
                                    class="reward-thumb">
                            </td>


                            <td>Горнило Первого Пламени</td>

                            <td>
                                <div class="table-actions">
                                    <button class="btn btn-secondary">Изменить</button>
                                    <button class="btn btn-primary">Удалить</button>
                                </div>
                            </td>
                        </tr>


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

                        <tr>
                            <td>1</td>
                            <td>ChosenUndead</td>
                            <td>user@mail.com</td>
                            <td>4/6</td>
                            <td>12</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>LordranHero</td>
                            <td>hero@mail.com</td>
                            <td>2/6</td>
                            <td>6</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </div>

</main>