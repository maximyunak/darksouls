<main class="admin-page">

    <div class="container">

        <section class="profile-edit">

            <h1 class="section-title">
                Редактирование профиля
            </h1>

            <div class="section-divider">
                <span>◆</span>
            </div>

            <div class="profile-edit-card">

                <div class="avatar-editor">

                    <img src="./images/solaire.webp" alt="Аватар" class="profile-avatar-preview">

                    <label class="btn btn-secondary">
                        Выбрать аватар
                        <input type="file" accept="image/png,image/jpeg,image/webp" hidden>
                    </label>

                </div>

                <form class="profile-edit-form">

                    <div class="form-group">
                        <label>Никнейм</label>

                        <input type="text" value="ChosenUndead" placeholder="Введите никнейм">
                    </div>

                    <div class="form-actions">

                        <button type="submit" class="btn btn-primary">
                            Сохранить изменения
                        </button>

                        <a href="profile.html" class="btn btn-secondary">
                            Отмена
                        </a>

                    </div>

                </form>

            </div>

        </section>

    </div>

</main>