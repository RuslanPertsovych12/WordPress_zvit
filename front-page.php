<?php get_header(); ?>


    <section class="hero" id="home">
        <div class="hero-background"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-card">
                    <img src="<?php echo get_template_directory_uri(); ?> <?php the_field("main_img") ?> " alt="", style="width: 860px;"></img>
                    <h2 class="hero-title"><?php the_field("hero_title") ?></h2>
                    <p class="hero-description">
                        <?php the_field("hero_description") ?>
                    </p>
                    <button class="cta-button"> <?php the_field("button_text") ?></button>
                </div>
            </div>
        </div>
    </section>

    <section class="learning-section" id="about">
        <div class="container">
            <h2 class="section-title"> <?php the_field("section_title") ?></h2>
            <div class="learning-content">
                <p>
                    <?php the_field("section_title_text_2") ?>
                </p>
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <div class="features-grid" id="features-grid">
                <div class="feature-card">
                    <h3> <?php the_field("feature-card_title_1")?> </h3>
                    <p> <?php the_field("feature-card_text_1")?> </p>
                </div>
                <div class="feature-card">
                    <h3><?php the_field("feature-card_title_2")?></h3>
                    <p> <?php the_field("feature-card_text_2")?> </p>
                </div>
                <div class="feature-card">
                    <h3><?php the_field("feature-card_title_3")?></h3>
                    <p><?php the_field("feature-card_text_3")?></p>
                </div>
                <div class="feature-card">
                    <h3><?php the_field("feature-card_title_4")?></h3>
                    <p><?php the_field("feature-card_text_4")?></p>
                </div>
                <div class="feature-card">
                    <h3><?php the_field("feature-card_title_5")?></h3>
                    <p><?php the_field("feature-card_text_5")?></p>
                </div>
                <div class="feature-card">
                    <h3><?php the_field("feature-card_title_6")?></h3>
                    <p><?php the_field("feature-card_text_6")?></p>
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
            <h2 class="section-title"><?php the_field("demo_title")?></h2>
            <p class="demo-description">
               <?php the_field("demo_text")?>
            </p>
            <div class="demo-form">
                <input type="email" placeholder="<?php the_field("placeholder_demo")?>" class="email-input">
                <button class="subscribe-button"> <?php the_field("subscribe_button_text")?> </button>
            </div>
        </div>
    </section>

    <section class="faq-section" id="questions">
        <div class="container">
            <h2 class="section-title"><?php the_field("questions_title")?></h2>
            <div class="faq-list">
                <div class="faq-item">
                    <span class="faq-icon">▶</span>
                    <span><?php the_field("questions_title_text_1")?></span>
                </div>
                <div class="faq-item">
                    <span class="faq-icon">▶</span>
                    <span><?php the_field("questions_title_text_2")?></span>
                </div>
            </div>
        </div>
    </section>

    <section class="reviews-section" id="reviews">
        <div class="container">
            <h2 class="section-title"> <?php the_field("reviews_title")?> </h2>
            <div class="reviews-grid">
                <div class="review-card">
                    <p> <?php the_field("reviews-respond_1")?> </p>
                    <span class="reviewer"> <?php the_field("reviews-description_1")?> </span>
                </div>
                <div class="review-card">
                    <p><?php the_field("reviews-respond_2")?></p>
                    <span class="reviewer"> <?php the_field("reviews-description_2")?> </span>
                </div>
            </div>
        </div>
    </section>

    <section class="contacts-section" id="contacts">
        <div class="container">
            <h2 class="section-title"><?php the_field("contact_title")?></h2>
            <div class="contact-info">
                <p><?php the_field("contact_info_1")?></p>
                <p><?php the_field("contact_info_2")?></p>
                <p><?php the_field("contact_info_3")?></p>
            </div>
            <button class="contact-button"><?php the_field("button_text_contact")?></button>
        </div>
    </section>

    <section class="team-section">
        <div class="container">
            <h2 class="section-title"> <?php the_field("team_title")?> </h2>
            <p class="team-description"><?php the_field("team_description")?></p>
            <div class="team-grid">
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?> <?php the_field("team_member_img_1")?> " alt="Олена Коваль"> 
                    <h3><?php the_field("team_member_name_1")?></h3>
                    <p><?php the_field("team_member_description_1")?></p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?> <?php the_field("team_member_img_2")?> " alt="Адрій Петренко"> 
                    <h3><?php the_field("team_member_name_2")?></h3>
                    <p><?php the_field("team_member_description_2")?></p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?> <?php the_field("team_member_img_3")?> " alt="Марія Шевченко"> 
                    <h3><?php the_field("team_member_name_3")?></h3>
                    <p><?php the_field("team_member_description_3")?></p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?> <?php the_field("team_member_img_4")?> " alt="Тетяна Литвин"> 
                    <h3><?php the_field("team_member_name_4")?></h3>
                    <p><?php the_field("team_member_description_4")?></p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?> <?php the_field("team_member_img_5")?> " alt="Юрій Мельник"> 
                    <h3><?php the_field("team_member_name_5")?></h3>
                    <p><?php the_field("team_member_description_5")?></p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?> <?php the_field("team_member_img_6")?> " alt="Дем'ян Руденко"> 
                    <h3><?php the_field("team_member_name_6")?></h3>
                    <p><?php the_field("team_member_description_6")?></p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?> <?php the_field("team_member_img_7")?> " alt="Галина Сидоренко"> 
                    <h3><?php the_field("team_member_name_7")?></h3>
                    <p><?php the_field("team_member_description_7")?></p>
                </div>
                <div class="team-member">
                    <img src="<?php echo get_template_directory_uri(); ?> <?php the_field("team_member_img_8")?> " alt="Владислав Мороз"> 
                    <h3><?php the_field("team_member_name_8")?></h3>
                    <p><?php the_field("team_member_description_8")?></p>
                </div>
            </div>
        </div>
    </section>

    

<?php get_footer(); ?>