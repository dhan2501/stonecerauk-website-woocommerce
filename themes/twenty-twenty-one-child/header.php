<!doctype html>
<html lang="en-GB">

<head>
    <!-- <title>Home | Stonecera</title> -->
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="stonecera.co.uk">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Bootstrap CSS v5.2.1 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/css/styles.css?v=1.<?php echo rand(1000, 9999); ?>">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/css/responsive.css?v=1.<?php echo rand(1000, 9999); ?>">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-G37HTD2PMN"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-G37HTD2PMN');
    </script>
    <?php wp_head(); ?>
</head>

<body>
    <?php global $wp;
    $currentMenu = home_url($wp->request) . '/';
    ?>
    <header class="header fixed-top bg-white">
        <div class="top-bar-header">
            <div class="container">
                <div class="social-icons">
                    <?php if (have_rows('social_media', 'options')): ?>
                        <?php while (have_rows('social_media', 'options')): the_row();
                            $icon = get_sub_field('icons');
                            // print_r($icons);
                            $url = get_sub_field('url');
                            // print_r($url);
                        ?>
                            <a href="<?= $url; ?>" target="_blank">
                                <div class="icn">
                                    <i class="bi <?= $icon; ?>"></i>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="mid-bar">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-3 col-3">
                        <div class="logo">
                            <a href="<?= site_url(); ?>">
                                <?php
                                $image = get_field('logo', 'options');
                                // print_r($image);
                                if (!empty($image)): ?>
                                    <img src="<?= $image; ?>" class="img-fluid" alt="<?php //echo esc_attr($image['alt']); 
                                                                                        ?>" />
                                <?php endif; ?>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-8">
                        <div class="search-bar-div">
                            <? //= do_shortcode('[custom_woocommerce_search]');
                            ?>
                            <div class="search">
                                <i class="bi bi-search"></i>
                                <input type="text" id="custom_search" placeholder="Search products or categories..." autocomplete="off">
                                <div id="search_results"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-1">
                        <div class="widgets">
                            <div class="support-items">
                                <div class="icons">
                                    <img
                                        src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icons/support.png"
                                        class="img-fluid" alt="support">
                                    <img
                                        src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icons/down.png"
                                        class="img-fluid down" alt="down">
                                    <div class="drop-items">
                                        <ul>
                                            <?php
                                            $menu = wp_get_nav_menu_object('support_menu');
                                            $menuitems = wp_get_nav_menu_items($menu->term_id, array('order' => 'DESC'));
                                            foreach ($menuitems as $menuitemsRow) { ?>
                                                <li><a href="<?= $menuitemsRow->url; ?>"><?= $menuitemsRow->title; ?></a></li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                            <div class="favourite">
                                <?= do_shortcode('[head_show]'); ?>
                            </div>
                            <div class="cart">
                                <?php echo do_shortcode('[cart_counter]'); ?>
                            </div>
                            <button class="navbar-toggler mob-nav-btn"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#navbarNav"
                                aria-controls="navbarNav"
                                aria-expanded="false"
                                aria-label="Toggle navigation">
                                <i class="bi bi-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="btm-bar">
            <div class="container">
                <nav class="navbar navbar-expand-lg">
                    <div class="collapse navbar-collapse"
                        id="navbarNav">
                        <ul class="navbar-nav">
                            <?php
                            function buildTree(array &$elements, $parentId = 0)
                            {
                                $branch = array();
                                foreach ($elements as &$element) {
                                    if ($element->menu_item_parent == $parentId) {
                                        $children = buildTree($elements, $element->ID);
                                        if ($children)
                                            $element->wpse_children = $children;

                                        $branch[$element->ID] = $element;
                                        unset($element);
                                    }
                                }
                                return $branch;
                            }
                            function wpse_nav_menu_2_tree($menu_id)
                            {
                                $items = wp_get_nav_menu_items($menu_id);
                                return  $items ? buildTree($items, 0) : null;
                            }

                            $tree = wpse_nav_menu_2_tree('top_head_menu');  // <-- Modify this to your needs!


                            ?>
                            <?php
                            foreach ($tree as $list) {
                                if (empty($list->wpse_children)) {
                            ?>
                                    <li class="nav-item <?= ($currentMenu == $list->url) ? 'active' : '' ?>"><a class="nav-link" href="<?= $list->url; ?>"><?= $list->title ?></a></li>
                                <?php
                                } else {
                                ?>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= $list->title; ?></a>
                                        <ul class="dropdown-menu">
                                            <?php
                                            foreach ($list->wpse_children as $subList) {
                                            ?>
                                                <li class="dropdown-item" <?= ($currentMenu == $subList->url) ? 'active' : '' ?>><a href="<?= $subList->url; ?>"><?= $subList->title; ?></a></li>
                                            <?php
                                            }
                                            ?>
                                        </ul>
                                    </li>
                            <?php
                                }
                            }

                            ?>

                            <?php
                            if (is_user_logged_in()) {
                                $current_user = wp_get_current_user();
                            ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo esc_html($current_user->display_name); ?></a>
                                    <ul class="dropdown-menu">
                                        <?php if (current_user_can('manage_woocommerce')) : ?>
                                            <li class="dropdown-item <?= ($currentMenu == $list->url) ? 'active' : '' ?>"><a href="<?php echo esc_url(admin_url()); ?>">Dashboard</a></li>
                                        <?php endif; ?>
                                        <li class="dropdown-item <?= ($currentMenu == $list->url) ? 'active' : '' ?>"><a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>">My Account</a></li>
                                        <li class="dropdown-item <?= ($currentMenu == $list->url) ? 'active' : '' ?>"><a href="<?php echo esc_url(wp_logout_url(home_url())); ?>">Logout</a></li>
                                    </ul>
                                </li>
                            <?php
                            } else { ?>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="modal" data-bs-target="#login-modal" href="#">Register &
                                        Login</a>
                                </li>

                            <?php  } ?>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </header>