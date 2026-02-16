<?php

/* =========================
   ENQUEUE MAIN ASSETS
========================= */
add_action('wp_enqueue_scripts', 'brps_enqueue_assets');

function brps_enqueue_assets() {
  wp_enqueue_style(
    'brps-main-style',
    get_template_directory_uri() . '/assets/css/main.css',
    [],
    filemtime(get_template_directory() . '/assets/css/main.css')
  );

  wp_enqueue_script(
    'brps-main-script',
    get_template_directory_uri() . '/assets/js/main.js',
    [],
    filemtime(get_template_directory() . '/assets/js/main.js'),
    true
  );
}

/* =========================
   ADMISSION ENQUIRY CSS
========================= */
add_action('wp_enqueue_scripts', 'brps_admission_css');

function brps_admission_css() {
  if (is_page_template('page-admission-enquiry.php')) {
    wp_enqueue_style(
      'admission-enquiry-css',
      get_template_directory_uri() . '/assets/css/admission-enquiry.css',
      [],
      filemtime(get_template_directory() . '/assets/css/admission-enquiry.css')
    );
  }
}

/* =========================
   CREATE DB TABLE
========================= */
add_action('after_setup_theme', 'brps_create_admission_table');

function brps_create_admission_table() {
  global $wpdb;

  $table_name = $wpdb->prefix . 'admission_enquiries';
  $charset_collate = $wpdb->get_charset_collate();

  $sql = "CREATE TABLE IF NOT EXISTS $table_name (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    parent_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    child_name VARCHAR(100) NOT NULL,
    class_applied VARCHAR(50),
    message TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
  ) $charset_collate;";

  require_once ABSPATH . 'wp-admin/includes/upgrade.php';
  dbDelta($sql);
}

/* =========================
   SAVE FORM TO DB
========================= */
add_action('init', 'brps_save_admission_enquiry_to_db');

function brps_save_admission_enquiry_to_db() {

  if (!isset($_POST['submit_admission_enquiry'])) {
    return;
  }

  if (
    !isset($_POST['admission_enquiry_nonce']) ||
    !wp_verify_nonce($_POST['admission_enquiry_nonce'], 'admission_enquiry_action')
  ) {
    return;
  }

  $message = sanitize_textarea_field($_POST['message']);

  if (!preg_match('/^[A-Za-z0-9 ,.?!\r\n]{1,250}$/', $message)) {
    return;
  }

  global $wpdb;
  $table = $wpdb->prefix . 'admission_enquiries';

  $wpdb->insert(
    $table,
    [
      'parent_name'   => sanitize_text_field($_POST['parent_name']),
      'phone'         => sanitize_text_field($_POST['phone']),
      'email'         => sanitize_email($_POST['email']),
      'child_name'    => sanitize_text_field($_POST['child_name']),
      'class_applied' => sanitize_text_field($_POST['class']),
      'message'       => $message,
    ],
    ['%s','%s','%s','%s','%s','%s']
  );

  wp_redirect(add_query_arg('success', '1', wp_get_referer()));
  exit;
}