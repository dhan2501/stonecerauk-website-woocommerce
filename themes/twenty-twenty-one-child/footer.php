<footer class="footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="widget">
                    <h4><?= get_field('heading_first_column', 'options'); ?></h4>
                    <ul class="items">
                        <?php
                        $menu = wp_get_nav_menu_object('footer-customer-services');
                        $menuitems = wp_get_nav_menu_items($menu->term_id, array('order' => 'DESC'));
                        foreach ($menuitems as $menuitemsRow): ?>
                            <li class="item"><a href="<?= $menuitemsRow->url; ?>"><?= $menuitemsRow->title; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="social-icons d-md-flex d-none">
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
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="widget">
                    <h4><?= get_field('heading_second_column', 'options'); ?></h4>
                    <ul class="items">
                        <?php
                        $menu = wp_get_nav_menu_object('footer-stonecera-menu');
                        $menuitems = wp_get_nav_menu_items($menu->term_id, array('order' => 'DESC'));
                        foreach ($menuitems as $menuitemsRow): ?>
                            <li class="item"><a href="<?= $menuitemsRow->url; ?>"><?= $menuitemsRow->title; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="widget">
                    <h4><?= get_field('heading_third_column', 'options'); ?></h4>
                    <ul class="items">
                        <?php
                        $menu = wp_get_nav_menu_object('footer-categories-menu');
                        $menuitems = wp_get_nav_menu_items($menu->term_id, array('order' => 'DESC'));
                        foreach ($menuitems as $menuitemsRow): ?>
                            <li class="item"><a href="<?= $menuitemsRow->url; ?>"><?= $menuitemsRow->title; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="widget contact">
                    <h4><?= get_field('heading_fourth_column', 'options'); ?></h4>
                    <ul class="items">
                        <li class="item">
                            <div class="icn"><i
                                    class="bi <?= get_field('phone_icon', 'options'); ?>"></i>
                            </div>
                            <div class="link">
                                <a href="tel:<?= get_field('phone_text', 'options'); ?>"><?= get_field('phone_text', 'options'); ?></a>
                            </div>
                        </li>
                        <li class="item">
                            <div class="icn">
                                <i class="bi <?= get_field('envelope_icon', 'options'); ?>"></i>
                            </div>
                            <div class="link">

                                <a
                                    href="mailto:<?= get_field('envelope_text', 'options'); ?>"><?= get_field('envelope_text', 'options'); ?></a>
                            </div>
                        </li>
                        <li class="item">
                            <div class="icn">
                                <i class="bi <?= get_field('location_icon', 'options'); ?>"></i>
                            </div>
                            <div class="link">
                                <a href="#"><?= get_field('address', 'options'); ?></a>
                            </div>
                        </li>
                    </ul>
                    <div class="social-icons d-md-none d-flex">
                        <?php if (have_rows('social_media', 'options')): ?>
                            <?php while (have_rows('social_media', 'options')): the_row();
                                $icons = get_sub_field('icons');
                                // print_r($icons);
                                $urls = get_sub_field('url');
                                // print_r($url);
                            ?>
                                <a href="<?= $urls; ?>" target="_blank">
                                    <div class="icn">
                                        <i class="bi <?= $icons; ?>"></i>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-12 mt-0">
                <div class="row other-footer flex-lg-row flex-column-reverse gy-4">
                    <div class="col-lg-7 flex-lg-row flex-column-reverse d-lg-block mt-0 d-flex ">
                        <div class="copywrite">
                            <span class="spacing">@<?= date('Y'); ?> Stonecera All Rights
                                Reserved</span>
                            <?php
                            $menu = wp_get_nav_menu_object('footer-others-menu');
                            $menuitems = wp_get_nav_menu_items($menu->term_id, array('order' => 'DESC'));
                            foreach ($menuitems as $menuitemsRow): ?>
                                <div class="link spacing">
                                    <a href="<?= $menuitemsRow->url; ?>"><?= $menuitemsRow->title; ?></a>
                                </div>
                            <?php endforeach; ?>

                        </div>
                        <div class="payments-foot">
                            <?php if (have_rows('accepted_payment_methods_image', 'options')): ?>
                                <?php while (have_rows('accepted_payment_methods_image', 'options')): the_row();
                                    $accept_img = get_sub_field('accepted_payment_image');
                                ?>
                                    <img src="<?= $accept_img; ?>" loading="lazy" alt="visa">
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-7">
                        <div class="footer-newsletter">
                            <div class="upper-part">
                                <h5><?= get_field('heading_subscribe', 'options'); ?></h5>
                                <p><?= get_field('subscribe_content', 'options'); ?></p>
                            </div>
                            <div class="input-fields">
                                <?= do_shortcode('[sns_form]'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<div class="mobile-footer">
    <div class="link">
        <a href="<?= site_url(); ?>/contact-us/">
            <div class="inner">
                <img
                    src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/mobile-footer-icn/contact.svg"
                    class="img-fluid" alt="support">
                <span>Contact Us</span>
            </div>
        </a>
    </div>
    <div class="link">
        <div class="inner">
            <?= do_shortcode('[head_show]'); ?>
            <span>Wishlist</span>
        </div>
    </div>
    <div class="link">
        <div class="inner">
            <?= do_shortcode('[woo_cart_counter]'); ?>
            <span>Cart</span>

        </div>
    </div>
    <div class="link">
        <a href="https://wa.me/+447520641628" target="_blank">
            <div class="inner">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/mobile-footer-icn/whatsapp.svg"
                    alt="cart" class="img-fluid">
                <span>WhatsApp</span>

            </div>
        </a>
    </div>
</div>
<div class="newsletter-popup">
    <div class="wrapper">
        <div class="message-prt">
            <span class="msg">Product has been added successfully in cart!!</span>
        </div>
    </div>
</div>
 <div class="whatsapp-float">
    <a href="https://wa.me/+447520641628" target="_blank">
        <div class="icn">
            <i class="bi bi-whatsapp"></i>
        </div>
    </a>
 </div>
<?php echo do_shortcode('[loginandregistration]'); ?>
<!-- Bootstrap JavaScript Libraries -->
<script>
    // NewsLetter Popup Form
               
    const newsletterPopUp = document.querySelector(".newsletter-popup");
    const modalWrapper = document.querySelector(".newsletter-popup .wrapper");
    newsletterPopUp.addEventListener("click", (event) => {
        if (!modalWrapper.contains(event.target)) {
            newsletterPopUp.classList.remove("show");
        }
    });
    
    const newsLetter = (message) => {
        console.log("foot")
        newsletterPopUp.classList.add("show");
        const msg = document.querySelector(".newsletter-popup .message-prt .msg");
        msg.textContent = message;
        setTimeout(() => newsletterPopUp.classList.remove("show"), 3000);
    }

    //get Product name
    jQuery(document).ready(function($) {
        var ProductName = $("h1.product_title.entry-title").text();
        $("#product_name").val(ProductName);
        //get_product id
        let Productid = $(".product_id").text();
        $("#productid").val(Productid);
    });
    //----------------------------------------------------------
    document.addEventListener("DOMContentLoaded", () => {
        const cartObserver = new MutationObserver(() => {
            const cartOptions = document.querySelectorAll(".wc-block-components-totals-shipping__fieldset .wc-block-components-radio-control__option-layout .wc-block-components-radio-control__label-group");

            if (cartOptions.length > 0) {
                cartOptions[0].innerHTML += `<i data-bs-toggle="tooltip" data-bs-placement="right" data-bs-custom-class="custom-tooltip" data-bs-title="Delivery will be made within 3-4 days." class="bi bi-info-circle-fill"></i>`;
                cartOptions[1].innerHTML += `<i data-bs-toggle="tooltip" data-bs-placement="right" data-bs-custom-class="custom-tooltip" data-bs-title="Delivery will be made within 1-2 days." class="bi bi-info-circle-fill"></i>`;
                const tooltipTriggerListCartOption = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                const tooltipListCartOptions = [...tooltipTriggerListCartOption].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
                cartObserver.disconnect(); // Stop observing
            }
        });

        cartObserver.observe(document.body, {
            childList: true,
            subtree: true
        });

    });
</script>
<!-- 
//change text for login register after comming page checkout click -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const prompt = document.querySelector('.wc-block-must-login-prompt');
        if (prompt) {
            // Remove the text
            prompt.childNodes[0].textContent = '';

            // Change the link text
            const link = prompt.querySelector('a');
            if (link) {
                link.textContent = 'Click here to log in & Register';
            }
        }
    });
</script>
<?php
// if (is_product() && function_exists('get_field')) {
//     $reviews = get_field('products_reviews', 'option');
//     if ($reviews) {
//         echo '<script type="application/ld+json">' . $reviews . '</script>';
//     }
// }
?>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/assets/js/main.js?v=1.<?php echo rand(1000, 9999); ?>"></script>
<?php wp_footer(); ?>
</body>

</html>