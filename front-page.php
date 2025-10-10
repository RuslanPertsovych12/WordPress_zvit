<?php get_header(); ?>


    <section class="hero" id="home">
        <div class="hero-background"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-card">
                    <img src="<?php echo get_template_directory_uri(); ?>./build/photos/hero-image.png" alt="", style="width: 860px;">
                    <h2 class="hero-title">Електронний щоденник під рукою</h2>
                    <p class="hero-description">
                        Переглядай оцінки, домашні завдання та розклад будь-де і будь-коли. 
                        Заміни паперовий щоденник на сучасну цифрову систему!
                    </p>
                    <button class="cta-button">Долучитися</button>
                </div>
            </div>
        </div>
    </section>

    <section class="learning-section" id="about">
        <div class="container">
            <h2 class="section-title">Навчання</h2>
            <div class="learning-content">
                <p>
                    Ми пропонуємо комплексне навчання з фокусом на практичні навички та сучасні технології. 
                    Однією з ключових частин навчання є використання інтерактивного електронного щоденника — 
                    з ним ви завжди в курсі оцінок, завдань і прогресу.
                </p>
                <p>
                    Заняття проводяться досвідченими наставниками з ІТ-індустрії. Використовується змішаний 
                    підхід: теорія + практика. Щоденник допомагає структурувати навчання та не пропускати дедлайни.
                </p>
                <p>
                    Студенти отримують підтримку менторів, проходять code review, навчаються працювати з Git, 
                    Trello та електронним щоденником — це сприяє відповідальності та самоорганізації.
                </p>
                <p>
                    По завершенню курсу кожен студент має готове портфоліо, що включає повноцінний проєкт. 
                    Найкращі випускники отримують рекомендації для працевлаштування, а щоденник фіксує 
                    всі досягнення протягом навчання.
                </p>
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <div class="features-grid" id="features-grid">
                <div class="feature-card">
                    <h3>Онлайн оцінки</h3>
                    <p>Усі оцінки доступні в реальному часі для учнів, батьків і вчителів.</p>
                </div>
                <div class="feature-card">
                    <h3>Розклад занять</h3>
                    <p>Зручний календар уроків і заходів школи з можливістю нагадування.</p>
                </div>
                <div class="feature-card">
                    <h3>Домашні завдання</h3>
                    <p>Учні можуть переглядати завдання, а вчителі виставляти дедлайни.</p>
                </div>
                <div class="feature-card">
                    <h3>Аналітика успішності</h3>
                    <p>Графіки та діаграми, які допомагають зрозуміти прогрес учня.</p>
                </div>
                <div class="feature-card">
                    <h3>Сповіщення</h3>
                    <p>Отримуйте миттєві сповіщення про зміни в розкладі, оцінки чи новини школи.</p>
                </div>
                <div class="feature-card">
                    <h3>Очне навчання</h3>
                    <p>Навчайся в сучасних аудиторіях з доступом до менторів, техніки та живого спілкування.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="news-section" id="news">
        <div class="container">
            <h2 class="section-title">Останні новини</h2>
            <div class="news-grid">
                <div class="news-card">
                    <h3>Вебінар для батьків</h3>
                    <p>12 травня пройде онлайн зустріч для ознайомлення з функціями платформи.</p>
                </div>
                <div class="news-card">
                    <h3>Оновлений дизайн</h3>
                    <p>Оновлення інтерфейсу зробить користування ще комфортнішим.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="demo-section">
        <div class="container">
            <h2 class="section-title">Записатись на демонстрацію</h2>
            <p class="demo-description">
                Отримайте запрошення на презентацію та демо-доступ до електронного щоденника.
            </p>
            <div class="demo-form">
                <input type="email" placeholder="Введіть вашу електронну пошту" class="email-input">
                <button class="subscribe-button">Підписатись</button>
            </div>
        </div>
    </section>

    <section class="faq-section" id="questions">
        <div class="container">
            <h2 class="section-title">Поширені питання</h2>
            <div class="faq-list">
                <div class="faq-item">
                    <span class="faq-icon">▶</span>
                    <span>Як реєструватись в щоденнику?</span>
                </div>
                <div class="faq-item">
                    <span class="faq-icon">▶</span>
                    <span>Чи можна використовувати з телефону?</span>
                </div>
            </div>
        </div>
    </section>

    <section class="reviews-section" id="reviews">
        <div class="container">
            <h2 class="section-title">Відгуки користувачів</h2>
            <div class="reviews-grid">
                <div class="review-card">
                    <p>"Бачу оцінки свого сина щодня!"</p>
                    <span class="reviewer">- Олена, мама студента</span>
                </div>
                <div class="review-card">
                    <p>"Не потрібно вести паперовий журнал"</p>
                    <span class="reviewer">- Тарас, вчитель мови python</span>
                </div>
            </div>
        </div>
    </section>

    <section class="contacts-section" id="contacts">
        <div class="container">
            <h2 class="section-title">Контакти</h2>
            <div class="contact-info">
                <p>Email: info-journal@domain.com</p>
                <p>Телефон: +380 63 123-45-67</p>
                <p>Маєш питання? Напиши нам!</p>
            </div>
            <button class="contact-button">Відкрити форму</button>
        </div>
    </section>

    <section class="team-section">
        <div class="container">
            <h2 class="section-title">Наша команда</h2>
            <p class="team-description">Знайомтесь з талановитими людьми, які стоять за нашим успіхом.</p>
            <div class="team-grid">
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?>./build/photos/photo_8.png" alt="Олена Коваль">
                    <h3>Олена Коваль</h3>
                    <p>Керівник проекту</p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?>./build/photos/photo_6.png" alt="Андрій Петренко">
                    <h3>Андрій Петренко</h3>
                    <p>Frontend розробник</p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?>./build/photos/photo_4.png" alt="Марія Шевченко">
                    <h3>Марія Шевченко</h3>
                    <p>UI/UX дизайнер</p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?>./build/photos/photo_7.png" alt="Тетяна Литвин">
                    <h3>Тетяна Литвин</h3>
                    <p>QA інженер</p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?>./build/photos/photo_5.png" alt="Юрій Мельник">
                    <h3>Юрій Мельник</h3>
                    <p>DevOps спеціаліст</p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?>./build/photos/photo_3.png" alt="Дем'ян Руденко">
                    <h3>Дем'ян Руденко</h3>
                    <p>Контент-менеджер</p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?>./build/photos/photo_2.png" alt="Галина Сидоренко">
                    <h3>Галина Сидоренко</h3>
                    <p>Backend інженер</p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?>./build/photos/photo_1.png" alt="Владислав Мороз">
                    <h3>Владислав Мороз</h3>
                    <p>Бізнес-аналітик</p>
                </div>
            </div>
        </div>
    </section>
    

<?php get_footer(); ?>