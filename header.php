<?php
/**
 * The theme header.
 *
 * @package InclusiveFuture
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-stone-50 text-slate-900 antialiased'); ?>>
<?php wp_body_open(); ?>
<?php get_template_part('template-parts/layout/site', 'header'); ?>
