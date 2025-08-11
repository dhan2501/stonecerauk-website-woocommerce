<?php
add_action('wp_ajax_psc_search_postcode', 'psc_search_postcode');
add_action('wp_ajax_nopriv_psc_search_postcode', 'psc_search_postcode');

function psc_search_postcode() {
    check_ajax_referer('psc_nonce', 'nonce');

    $postcode = strtoupper(trim($_POST['postcode']));
    $search_code = str_replace(' ', '', $postcode);

    // Directory with CSV chunks
    $chunks_dir = plugin_dir_path(__DIR__) . 'postcode_chunks_csv/';
    $chunk_files = glob($chunks_dir . 'postcode_chunk_*.csv');

    if (empty($chunk_files)) {
        wp_send_json_error('CSV chunks not found.');
    }

    foreach ($chunk_files as $csv_file) {
        if (!file_exists($csv_file)) continue;

        $handle = fopen($csv_file, 'r');
        $header = fgetcsv($handle); // column headers

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);

            if (!isset($data['Postcode'])) continue;

            $row_postcode = str_replace(' ', '', strtoupper($data['Postcode']));

            if ($search_code === $row_postcode) {
                fclose($handle);

                // ✅ Set customer postcode and country
                WC()->customer->set_shipping_postcode($postcode);
                WC()->customer->set_shipping_country('GB');
                WC()->customer->save();

                wp_send_json_success([
                    'postcode' => $data['Postcode'],
                    'town' => $data['Town'] ?? '',
                    'region' => $data['Region'] ?? '',
                    'district' => $data['District'] ?? '',
                    'economy' => $data['Economy'] ?? '',
                    'premium' => $data['Premium'] ?? ''
                ]);
            }
        }

        fclose($handle);
    }

    wp_send_json_error('Postcode not found.');
    wp_die();
}
