<?php
/**
 * Single Product Price
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/price.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

global $product;

?>
<!-- <p class="<?php echo esc_attr( apply_filters( 'woocommerce_product_price_class', 'price' ) ); ?>"><?php echo $product->get_price_html(); ?></p> -->
<?php
// global $product;
// $pack_size = wc_get_product_terms( $product->get_id(), 'pa_pack-size', array( 'fields' => 'names' ) );

// if ( ! empty( $pack_size ) ) {
//     echo '<p class="variant-price"><strong>From:</strong> ' . implode( ', ', $pack_size ) . ' /m²</p>';
// } else {
//     echo $product->get_price_html(); // Show price if pack size is not set
// }
// Get the pack size attribute values
// $pack_sizes = wc_get_product_terms( $product->get_id(), 'pa_pack-size', array( 'fields' => 'names' ) );

// if ( ! empty( $pack_sizes ) ) {
//     // Convert pack sizes to numeric values and find the minimum
//     $numeric_pack_sizes = array_map('floatval', $pack_sizes);
//     $min_pack_size = min($numeric_pack_sizes);

//     echo '<p class="variant-price"><strong>From:</strong> ' . $min_pack_size . ' /m²</p>';
// } else {
//     // Show price if pack size is not set
//     echo $product->get_price_html();
// }


//new code
if ( $product->is_type( 'variable' ) ) {
    $variations = $product->get_available_variations();
    $per_m2_prices = array(); // Array to collect per m² prices

    foreach ( $variations as $variation_data ) {
        // Get variation object
        $variation_obj = wc_get_product( $variation_data['variation_id'] );

        // Get the regular price of this variation
        $regular_price = (float) $variation_obj->get_regular_price();

        // Get the pack size attribute value
        $pack_size_raw = isset($variation_data['attributes']['attribute_pa_pack-size']) ? 
            str_replace('-', '.', $variation_data['attributes']['attribute_pa_pack-size']) : 0;

        $pack_size_value = floatval($pack_size_raw);

        // Only if pack size > 0
        if ( $pack_size_value > 0 && $regular_price > 0 ) {
            // Calculate per m² price
            $per_m2_price = $regular_price / $pack_size_value;
            $per_m2_prices[] = $per_m2_price;
        }
    }

    if ( ! empty( $per_m2_prices ) ) {
        // Get the minimum per m² price
        $min_per_m2_price = min( $per_m2_prices );

        // Display it formatted to 2 decimal places
        echo '<p class="variant-price"><strong>From:</strong> ' . number_format( $min_per_m2_price, 2 ) . ' /m²</p>';
    } else {
        // If no valid prices found
        echo '<p class="variant-price"><strong>From:</strong> ' . $product->get_price_html() . '</p>';
    }

} else {
    // If it's not a variable product, show normal price
    echo '<p class="variant-price"><strong>From:</strong> ' . $product->get_price_html() . '</p>';
}
?>

