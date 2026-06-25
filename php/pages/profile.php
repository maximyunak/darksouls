<?php

if (!$USER) {
    header("Location: ?page=login");
    exit;
}

$stmt = $pdo->prepare("
    SELECT COUNT(DISTINCT us.stage_id) AS completed_stages
    FROM user_stages us
    WHERE us.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$completedStages = $stmt->fetch()['completed_stages'];

$user = $pdo->query("SELECT * FROM users WHERE id = {$_SESSION['user_id']}")->fetch();

$stmt = $pdo->prepare("
    SELECT *
    FROM user_stages us
    JOIN stickers s ON s.stage_id = us.stage_id
    WHERE us.user_id = ?
");

$stmt->execute([$_SESSION['user_id']]);

$stickers = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>

<section class="profile-page">
    <div class="container">

        <div class="profile-card">


            <div class="profile-avatar">
                <img src="<?= !empty($user['avatar']) ? 'images/avatars/' . $user['avatar'] : './images/solaire.webp' ?>"
                    alt="Аватар" class="profile-avatar-preview">
            </div>

            <div class="profile-info">
                <span class="profile-rank">Избранный Нежить</span>
                <h1 class="profile-name">
                    <?= $user['name'] ?>
                </h1>

                <div class="profile-meta">
                    <p>Дата регистрации: <?= $user['created_at'] ?></p>
                    <p>Email:
                        <?= $user['email'] ?>
                    </p>
                </div>
            </div>

            <div class="edit-profile btn">
                <a href="?page=profile-edit"><img src="./images/edit.svg" alt="edit"></a>
                <form method="post" class="logout-form">
                    <button name="logout" type="submit" class="logout"><svg xmlns="http://www.w3.org/2000/svg"
                            width="32" height="32" viewBox="0 0 24 24">
                            <path fill="#ffa800"
                                d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h7v2H5v14h7v2zm11-4l-1.375-1.45l2.55-2.55H9v-2h8.175l-2.55-2.55L16 7l5 5z" />
                        </svg></button>
                </form>
            </div>
        </div>

        <div class="profile-stats">


            <div class="stat-item">
                <span class="stat-number">
                    <?= $completedStages ?>/6
                </span>
                <span class="stat-label">Этапов</span>
            </div>

            <div class="stat-item">
                <span class="stat-number"><?= count($stickers) ?></span>
                <span class="stat-label">Наград</span>
            </div>
        </div>



    </div>
</section>

<section class="awards-section">

    <div class="container">

        <h2 class="section-title">Коллекция наград</h2>

        <div class="section-divider">
            <span>◆</span>
        </div>

        <p class="section-subtitle">
            Трофеи и артефакты, добытые во время путешествия по Лордрану.
        </p>

        <div class="awards-grid">

            <?php foreach ($stickers as $sticker): ?>
                <div class="award-card">

                    <img src="./images/rewards/<?= $sticker['image_path'] ?>" alt="reward">
                    <button class="btn btn-primary btn-full">
                        Скачать
                    </button>
                </div>
            <?php endforeach ?>

        </div>

    </div>

</section>