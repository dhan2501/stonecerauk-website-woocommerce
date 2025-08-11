<?php
if (!defined('ABSPATH')) exit;

add_action('woocommerce_shipping_init', 'psc_custom_shipping_method');

function psc_custom_shipping_method() {
    class WC_Shipping_Postcode_Rates extends WC_Shipping_Method {

        // public function __construct() {
        //     $this->id                 = 'postcode_shipping';
        //     $this->method_title       = 'Postcode Shipping by CSV';
        //     $this->method_description = 'Shipping rates loaded dynamically from CSV by postcode.';
        //     $this->enabled            = "yes";
        //     $this->title              = "Postcode Delivery";
        //     $this->init();
        // }

        public function init() {
            $this->init_form_fields();
            $this->init_settings();
        }
        public function calculate_shipping($package = []) {
            $postcode = WC()->customer->get_shipping_postcode();
            $country  = WC()->customer->get_shipping_country();

            if (!$postcode || $country !== 'GB') return;

            $postcode = strtoupper(str_replace(' ', '', $postcode));
            $chunks_dir = plugin_dir_path(__DIR__) . '/postcode_chunks_csv/';
            $chunk_files = glob($chunks_dir . 'postcode_chunk_*.csv');

            if (empty($chunk_files)) return;

            foreach ($chunk_files as $csv_file) {
                if (!file_exists($csv_file)) continue;

                if (($handle = fopen($csv_file, 'r')) !== false) {
                    $header = fgetcsv($handle); // Get column names

                    while (($row = fgetcsv($handle)) !== false) {
                        $data = array_combine($header, $row);
                        $csv_postcode = strtoupper(str_replace(' ', '', $data['Postcode']));

                        if ($postcode === $csv_postcode) {
                            $economy = floatval($data['Economy']);
                            $premium = floatval($data['Premium']);

                            $this->add_rate([
                                'id' => 'economy_csv',
                                'label' => 'Economy Delivery',
                                'cost' => $economy
                            ]);

                            $this->add_rate([
                                'id' => 'premium_csv',
                                'label' => 'Premium Delivery',
                                'cost' => $premium
                            ]);

                            fclose($handle);
                            return; // Postcode found, stop searching
                        }
                    }

                    fclose($handle);
                }
            }
        }


    }
}
