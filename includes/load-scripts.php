<?php
function load_scripts()
{

    wp_enqueue_style('swiper-css', get_template_directory_uri() . '/vendor/swiper/swiper-bundle.min.css', array(), false, 'all');

    wp_enqueue_style('template', get_template_directory_uri() . '/css/style.css', array(), false, 'all');



    //JS -------------- scripts
    wp_enqueue_script('jquery', get_template_directory_uri() . '/vendor/jquery/jquery-3.6.0.min.js', array(), '3.6.0', true);
    wp_enqueue_script('swiper', get_template_directory_uri() . '/vendor/swiper/swiper-bundle.min.js', array(), false, true);

    wp_enqueue_script('utility', get_template_directory_uri() . '/js/utilities.js', array('jquery'), false, true);
    wp_enqueue_script('header', get_template_directory_uri() . '/js/header.js', array('jquery'), false, true);


    

}

add_action('wp_enqueue_scripts', 'load_scripts');
