<?php

/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     1.6.4
 */

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly
}

get_header('shop'); ?>

<main class="main-section">
	<!-- <div class="container"> -->
	<?php
	/**
	 * woocommerce_before_main_content hook.
	 *
	 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
	 * @hooked woocommerce_breadcrumb - 20
	 */
	// do_action('woocommerce_before_main_content');
	?>
	<!-- </div> -->
	<div class="container-fluid prod-page">

		<?php while (have_posts()) : ?>
			<?php the_post(); ?>

			<?php wc_get_template_part('content', 'single-product'); ?>

		<?php endwhile; // end of the loop. 
		?>

		<?php
		/**
		 * woocommerce_after_main_content hook.
		 *
		 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
		 */
		do_action('woocommerce_after_main_content');
		?>

		<?php
		/**
		 * woocommerce_sidebar hook.
		 *
		 * @hooked woocommerce_get_sidebar - 10
		 */
		do_action('woocommerce_sidebar');
		?>
	</div>
</main>
<div class="modal fade" id="callBack" tabindex="-1" aria-labelledby="callBackForm" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<ul class="login-options">
					<li>
						<span class="d-block">Get A Call Back</span>
					</li>
				</ul>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<?= do_shortcode('[contact-form-7 id="d0166f9" title="Product Inquiry Form"]'); ?>
			</div>

		</div>
	</div>
</div>

<div class="add-to-cart-modal">
	<div class="wrapper">
		<div class="top-prt">
			<span class="success">Success</span>
			<i class="bi bi-x-lg"></i>
		</div>
		<div class="message-prt">
			<span class="d-block">Product has been added successfully in cart!</span>
			<span class="d-block small-text">*Price including VAT</span>
			<div class="d-flex justify-content-center">
				<a href="<?php echo wc_get_cart_url(); ?> ">

					<button class="cart-btn-modal">View Cart</button>
				</a>
			</div>
		</div>
	</div>
</div>
<script>
	document.addEventListener('DOMContentLoaded', function() {
		const productArr = [{
				id: "product-510",
				sizes: ["600x900 = 18 pcs", "600x600 = 18 pcs", "600x295 = 18 pcs", "295x295 = 18 pcs"]
			},
			{
				id: "product-551",
				sizes: ["600x900 = 18 pcs", "600x600 = 18 pcs", "600x295 = 18 pcs", "295x295 = 18 pcs"]
			},
			{
				id: "product-929",
				sizes: ["900x600 = 15 pcs", "600x600 = 15 pcs", "600x295 = 15 pcs", "295x295 = 12 pcs"]
			},
			{
				id: "product-941",
				sizes: ["600x900 = 13 pcs", "600x600 = 23 pcs", "600x295 = 13 pcs", "295x295 = 23 pcs"]
			},
			{
				id: "product-944",
				sizes: ["600x900 = 13 pcs", "600x600 = 13 pcs", "600x295 = 13 pcs", "295x295 = 9 pcs"]
			},
			{
				id: "product-953",
				sizes: ["600x900 = 13 pcs", "600x600 = 13 pcs", "600x295 = 13 pcs", "295x295 = 9 pcs"]
			},
			{
				id: "product-956",
				sizes: ["600x900 = 13 pcs", "600x600 = 13 pcs", "600x295 = 13 pcs", "295x295 = 9 pcs"]
			},
			{
				id: "product-959",
				sizes: ["600x900 = 13 pcs", "600x600 = 13 pcs", "600x295 = 13 pcs", "295x295 = 9 pcs"]
			},
			{
				id: "product-975",
				sizes: ["600x900 = 13 pcs", "600x600 = 13 pcs", "600x295 = 13 pcs", "295x295 = 9 pcs"]
			},
			{
				id: "product-981",
				sizes: ["600x900 = 13 pcs", "600x600 = 13 pcs", "600x295 = 13 pcs", "295x295 = 9 pcs"]
			},
			{
				id: "product-989",
				sizes: ["600x900 = 13 pcs", "600x600 = 13 pcs", "600x295 = 13 pcs", "295x295 = 9 pcs"]
			},
			{
				id: "product-996",
				sizes: ["600x900 = 13 pcs", "600x600 = 13 pcs", "600x295 = 13 pcs", "295x295 = 9 pcs"]
			},
			{
				id: "product-999",
				sizes: ["600x900 = 13 pcs", "600x600 = 13 pcs", "600x295 = 13 pcs", "295x295 = 9 pcs"]
			},
			{
				id: "product-725",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-727",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-742",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-754",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-763",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-778",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-780",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-787",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-793",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-803",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-817",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-670",
				sizes: ["600x900 = 13 pcs", "600x600 = 13 pcs", "600x295 = 13 pcs", "295x295 = 9 pcs"]
			},
			{
				id: "product-618",
				sizes: ["600x900 = 17 pcs", "600x600 = 17 pcs", "600x295 = 18 pcs", "295x295 = 19 pcs"]
			},
			{
				id: "product-953",
			},
			{
				id: "product-959"
			},
			{
				id: "product-975"
			},
			
		];

		const getProductId = document.querySelector(".product").id;
		const matchedProduct = productArr.find(product => product.id === getProductId);
		console.log(getProductId)
		if (matchedProduct) {
			const tds = document.querySelectorAll(".variations_table tbody td");
			tds.forEach(item => {
				if (item.textContent.trim() === "Mix Pack") {
					const tooltipContent = matchedProduct.sizes.map(size => `${size}`).join("<br>");

					// Use data-bs-html="true" to allow HTML in tooltip
					item.innerHTML += ` <i class="bi bi-info-circle-fill" 
        data-bs-toggle="tooltip" 
        data-bs-placement="bottom" 
        data-bs-html="true"
		data-bs-custom-class="custom-tooltip"
        title="${tooltipContent}">
      </i>`;

					// Initialize tooltip with HTML support
					const tooltipTriggerListSize = document.querySelectorAll('[data-bs-toggle="tooltip"]');
					tooltipTriggerListSize.forEach(el => {
						new bootstrap.Tooltip(el);
					});
				} else if (item.textContent.trim() == "Tumbled natural half honed and tumbled brushed") {
					item.innerHTML = `<span data-bs-toggle="tooltip" 
        data-bs-placement="bottom" 
		data-bs-custom-class="custom-tooltip"
        title="Tumbled natural half honed and tumbled brushed.">Tumbled ...</span>`;
					const tooltipTriggerListText = document.querySelectorAll('[data-bs-toggle="tooltip"]');
					tooltipTriggerListText.forEach(el => {
						new bootstrap.Tooltip(el);
					});
				} else if (item.textContent.trim() == "Half honed and tumbled brushed") {
					item.innerHTML = `<span data-bs-toggle="tooltip" 
        data-bs-placement="bottom" 
		data-bs-custom-class="custom-tooltip"
        title="Half honed and tumbled brushed.">Half honed ...</span>`;
					const tooltipTriggerListText = document.querySelectorAll('[data-bs-toggle="tooltip"]');
					tooltipTriggerListText.forEach(el => {
						new bootstrap.Tooltip(el);
					});
				} else if (item.textContent.trim() == "Half honed and tumbled brushed") {
					item.innerHTML = `<span data-bs-toggle="tooltip" 
        data-bs-placement="bottom" 
		data-bs-custom-class="custom-tooltip"
        title="Half honed and tumbled brushed.">Half honed ...</span>`;
					const tooltipTriggerListText = document.querySelectorAll('[data-bs-toggle="tooltip"]');
					tooltipTriggerListText.forEach(el => {
						new bootstrap.Tooltip(el);
					});
				} else if (item.textContent.trim() == "Natural half honed and tumbled brushed") {
					item.innerHTML = `<span data-bs-toggle="tooltip" 
        data-bs-placement="bottom" 
		data-bs-custom-class="custom-tooltip"
        title="Natural half honed and tumbled brushed.">Natural ...</span>`;
					const tooltipTriggerListText = document.querySelectorAll('[data-bs-toggle="tooltip"]');
					tooltipTriggerListText.forEach(el => {
						new bootstrap.Tooltip(el);
					});
				}
			});
		}




		// Select all stock warnings
		const warnings = document.querySelectorAll('.stock-warning');

		warnings.forEach((warning) => {

			// Create a MutationObserver for each warning
			const observer = new MutationObserver(() => {
				if (warning.style.display !== 'none') {
					// Hide after 3 seconds
					setTimeout(() => {
						warning.style.display = 'none';
					}, 3000);
				}
			});

			// Observe the style attribute of each warning
			observer.observe(warning, {
				attributes: true,
				attributeFilter: ['style']
			});
		});

	});
</script>
<?php
get_footer('shop');
?>

<script>
	document.addEventListener("DOMContentLoaded", function() {
		// Product Gallery
		var productThumbGallery = new Swiper(".product-image-gallery.main-gallery .thumbGallery", {
			spaceBetween: 10,
			slidesPerView: 4,
			freeMode: true,
			watchSlidesProgress: true,
			navigation: {
				nextEl: ".product-thumb-btn.swiper-button-next",
				prevEl: ".product-thumb-btn.swiper-button-prev",
			},
		});

		var productMainGallery = new Swiper(".product-image-gallery.main-gallery .mainGallery", {
			spaceBetween: 10,
			thumbs: {
				swiper: productThumbGallery,
			},
		});

		// Lighthouse Gallery
		var productThumbGalleryLighthouse = new Swiper(".lighthouse .thumbGallery", {
			spaceBetween: 10,
			slidesPerView: 4,
			freeMode: true,
			watchSlidesProgress: true,
			navigation: {
				nextEl: ".light-thumb-btn.swiper-button-next",
				prevEl: ".light-thumb-btn.swiper-button-prev",
			},
		});

		var productMainGalleryLighthouse = new Swiper(".lighthouse .mainGallery", {
			spaceBetween: 10,
			thumbs: {
				swiper: productThumbGalleryLighthouse,
			},
			navigation: {
				nextEl: ".light-main-btn.swiper-button-next",
				prevEl: ".light-main-btn.swiper-button-prev",
			},
		});

		// Handle Zoom Click
		const zoomIcons = document.querySelectorAll(".zoom-icn");
		const lighthouse = document.querySelector(".lighthouse");
		const closeBtn = document.querySelector(".lighthouse .close-lighthouse-btn");
		zoomIcons.forEach((icon) => {
			icon.addEventListener("click", function() {
				let index = parseInt(this.getAttribute("data-index")) - 1; // Zero-based

				// Show Lighthouse
				lighthouse.style.display = "block";

				// Move Lighthouse to correct slide
				productMainGalleryLighthouse.slideTo(index);
			});
		});
		closeBtn.addEventListener("click", () => lighthouse.style.display = "none")
		// Optional: Close when clicking outside
		lighthouse.addEventListener("click", function(e) {
			if (e.target === lighthouse) {
				lighthouse.style.display = "none";
			}
		});
	});
</script>
<?php
/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */
