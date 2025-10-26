<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Електронний щоденник</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>
<body>
  
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo-section">
                    <h1> <?php the_field("header_text_1") ?></h1>
                    <p class="subtitle"> <?php the_field("header_text_2") ?></p>
                </div>
                <button class="theme-toggle">🌙 Темна тема</button>
            </div>
        </div>
    </header>

    <nav class="navigation">
        <div class="container">
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link"><?php the_field("nav_link_1")?></a></li>
                <li><a href="#about" class="nav-link"><?php the_field("nav_link_2")?></a></li>
                <li><a href="#features-grid" class="nav-link"><?php the_field("nav_link_3")?></a></li>
                <li><a href="#questions" class="nav-link"><?php the_field("nav_link_4")?></a></li>
                <li><a href="#reviews" class="nav-link"><?php the_field("nav_link_5")?></a></li>
                <li><a href="#contacts" class="nav-link"><?php the_field("nav_link_6")?></a></li>
                <li><a href="#news" class="nav-link"><?php the_field("nav_link_7")?></a></li>
            </ul>
        </div>
    </nav>