<?php

function nano_config()
{
    //Registering our menus
    register_nav_menus(
        array(
            'main_menu' => 'Main Menu',
            'footer_menu' => 'Footer Menu'
        )
    );

    add_theme_support('post-thumbnails');
    add_theme_support('post-formats', array('video', 'image'));
    add_theme_support('title-tag');

    add_theme_support('custom-logo');
}

add_action('after_setup_theme', 'nano_config', 0); //last parameter is priority


add_action('after_setup_theme', 'nano_images_sizes');
//Responsive Images
function nano_images_sizes()
{

    //hero
    add_image_size('landscape-large', 1920, 1080, true);
    add_image_size('landscape-medium', 1280, 720, true);
    add_image_size('landscape-small', 640, 360, true);

    add_image_size('portrait-large', 1024, 768, true);
    add_image_size('portrait-medium', 640, 480, true);
    add_image_size('portrait-small', 440, 330, true);

}

//EXCEPRT LENGTH
function custom_excerpt_length($length)
{
    return 28;
}
add_filter('excerpt_length', 'custom_excerpt_length', 999);

function custom_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'custom_excerpt_more');




// Remove Blog Post Quick Draft Dashboard Widget
add_action('wp_dashboard_setup', 'remove_draft_widget', 999);

function remove_draft_widget()
{
    remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
}

