<?php

require_once(__DIR__ . '/includes/load-scripts.php');
require_once(__DIR__ . '/includes/theme-config.php');
require_once(__DIR__ . '/includes/utilities.php');



//ACP local files system storage
add_filter('acp/storage/file/directory', function () {
    // Use a writable path, directory will be created for you
    return get_stylesheet_directory() . '/acp-settings';
});

//enable migrations
add_filter('acp/storage/file/directory/migrate', '__return_true');


//enable ACF options page
if (function_exists('acf_add_options_page')) {

    acf_add_options_page();
}

// Create the shortcode
function nano_cli_shortcode() {
    // Start output buffering to capture the entire template
    ob_start();
    
    // Include the template part (assuming it's in your theme directory)
    get_template_part('template-parts/shared/content-shared-cli');
    
    // Return the buffered content
    return ob_get_clean();
}
add_shortcode('nano_cli', 'nano_cli_shortcode');