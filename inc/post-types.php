<?php

/**
 * Portafolio (brief p. 24): proyectos con filtros Commercial / Residential y System.
 * Los singles viven en /projects/{slug}/; el hub es la página /projects/.
 */
function pcr_register_post_types() {
  register_post_type('pcr_project', array(
    'labels' => array(
      'name'          => 'Projects',
      'singular_name' => 'Project',
      'add_new_item'  => 'Add New Project',
      'edit_item'     => 'Edit Project',
    ),
    'public'        => true,
    'has_archive'   => false,
    'menu_icon'     => 'dashicons-building',
    'rewrite'       => array('slug' => 'projects', 'with_front' => false),
    'supports'      => array('title', 'editor', 'excerpt', 'thumbnail'),
    'show_in_rest'  => true,
  ));

  register_taxonomy('project_division', 'pcr_project', array(
    'labels'            => array('name' => 'Divisions', 'singular_name' => 'Division'),
    'hierarchical'      => true,
    'public'            => true,
    'rewrite'           => false,
    'show_admin_column' => true,
    'show_in_rest'      => true,
  ));

  register_taxonomy('roof_system', 'pcr_project', array(
    'labels'            => array('name' => 'Roof Systems', 'singular_name' => 'Roof System'),
    'hierarchical'      => true,
    'public'            => true,
    'rewrite'           => false,
    'show_admin_column' => true,
    'show_in_rest'      => true,
  ));
}

add_action('init', 'pcr_register_post_types');
