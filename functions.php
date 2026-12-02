<?php

require_once get_theme_file_path('/inc/helpers.php');
require_once get_theme_file_path('/inc/images.php');
require_once get_theme_file_path('/inc/site-config.php');
require_once get_theme_file_path('/inc/content.php');
require_once get_theme_file_path('/inc/reviews.php');
require_once get_theme_file_path('/inc/seo.php');
require_once get_theme_file_path('/inc/post-types.php');
require_once get_theme_file_path('/inc/setup-pages.php');

function pcr_load_assets() {
  $asset = include get_theme_file_path('/build/index.asset.php');

  wp_enqueue_script('pcr-main', get_theme_file_uri('/build/index.js'), $asset['dependencies'], $asset['version'], true);
  wp_add_inline_script('pcr-main', 'window.pcrSite = ' . wp_json_encode(pcr_site_config()) . ';', 'before');

  $css = get_theme_file_path('/build/index.css');
  wp_enqueue_style('pcr-main', get_theme_file_uri('/build/index.css'), array(), file_exists($css) ? filemtime($css) : null);
}

add_action('wp_enqueue_scripts', 'pcr_load_assets');

function pcr_add_support() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}

add_action('after_setup_theme', 'pcr_add_support');
