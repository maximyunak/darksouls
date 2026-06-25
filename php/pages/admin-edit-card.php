<?php

if ($USER["role"] !== "admin") {
    header("Location: ?page=profile");
    exit;
}



?>

<main class="admin-page">
    <section class="admin-form-section">

        <div class="container">
            <h1 class="section-title">Создание стикера</h1>
            <div class="section-divider">
                <span>◆</span>
            </div>

            <div class="admin-form-card">

                <h2>Добавить стикер</h2>

                <form class="admin-form">

                    <div class="form-group">
                        <label>Название стикера</label>
                        <input type="text" placeholder="Например: Стикер «Анор Лондо»">
                    </div>

                    <div class="form-group">
                        <label>Локация</label>

                        <select>
                            <option>Северное Прибежище Нежити</option>
                            <option>Город Нежити</option>
                            <option>Приход Нежити</option>
                            <option>Крепость Сена</option>
                            <option>Анор Лондо</option>
                            <option>Горнило Первого Пламени</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Описание</label>

                        <textarea rows="5" placeholder="Описание награды"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Изображение стикера</label>

                        <input type="file" accept="image/png,image/jpeg,image/webp">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            Сохранить
                        </button>

                        <button type="reset" class="btn btn-secondary">
                            Очистить
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </section>
</main>