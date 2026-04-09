<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0,user-scalable=0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="author" content="ASPNANO">
    <meta name="theme-color" content="#0e1012" />
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- Load Head / Style Sheets -->
    <?php wp_head(); ?>
</head>


<body <?php body_class("global"); ?> id="body">

    <?php
    // Navigation
    get_template_part('template-parts/nav/content', 'nav');

    // Secondary Navigation
    // Guide
    if ('guide' == get_post_type()) :
        get_template_part('template-parts/nav/content', 'guide-nav');
    endif;
    ?>