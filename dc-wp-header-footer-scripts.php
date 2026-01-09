<?php
/**
 * Plugin Name: DC WP Header&Footer Scripts
 * Description: Simple plugin to add custom scripts to <head>, after <body>, and footer without any external logins.
 * Version: 1.0.0
 * Author: DC
 * License: GPLv2 or later
 */

if (!defined('ABSPATH')) exit;

class DC_WP_HeaderFooter_Scripts {
  const OPT_KEY = 'dc_hfs_options';

  public static function init() {
    add_action('admin_menu', [__CLASS__, 'admin_menu']);
    add_action('admin_init', [__CLASS__, 'register_settings']);

    add_action('wp_head', [__CLASS__, 'print_head'], 999);
    add_action('wp_footer', [__CLASS__, 'print_footer'], 999);

    // For GTM noscript / body snippet (WP 5.2+)
    add_action('wp_body_open', [__CLASS__, 'print_body_open'], 5);
  }

  public static function defaults() {
    return [
      'head' => '',
      'body_open' => '',
      'footer' => '',
      'disable_for_admin' => 0,
    ];
  }

  public static function get_options() {
    $opts = get_option(self::OPT_KEY, []);
    if (!is_array($opts)) $opts = [];
    return array_merge(self::defaults(), $opts);
  }

  public static function admin_menu() {
    add_options_page(
      'DC Header & Footer Scripts',
      'DC Header & Footer Scripts',
      'manage_options',
      'dc-hfs',
      [__CLASS__, 'settings_page']
    );
  }

  public static function register_settings() {
    register_setting('dc_hfs_group', self::OPT_KEY, [
      'type' => 'array',
      'sanitize_callback' => [__CLASS__, 'sanitize_options'],
      'default' => self::defaults(),
    ]);

    add_settings_section('dc_hfs_section', 'Wklej swoje skrypty', function () {
      echo '<p>Wklej kod dokładnie tak, jak dostajesz go od Google Tag Managera / innych narzędzi.</p>';
    }, 'dc-hfs');

    add_settings_field('dc_hfs_head', 'Skrypty w <head>', [__CLASS__, 'field_head'], 'dc-hfs', 'dc_hfs_section');
    add_settings_field('dc_hfs_body_open', 'Skrypty po otwarciu <body> (wp_body_open)', [__CLASS__, 'field_body_open'], 'dc-hfs', 'dc_hfs_section');
    add_settings_field('dc_hfs_footer', 'Skrypty w stopce (wp_footer)', [__CLASS__, 'field_footer'], 'dc-hfs', 'dc_hfs_section');
    add_settings_field('dc_hfs_disable_admin', 'Wyłącz dla admina (gdy zalogowany)', [__CLASS__, 'field_disable_admin'], 'dc-hfs', 'dc_hfs_section');
  }

  /**
   * Uwaga: skrypty to HTML/JS, więc nie "escapujemy" jak zwykłego tekstu.
   * Minimalna sanityzacja: usuwamy \0 i bardzo dziwne rzeczy, zostawiamy resztę.
   * Jeśli chcesz, można dodać whitelistę tagów, ale GTM bywa rozbudowany.
   */
  public static function sanitize_options($input) {
    $out = self::defaults();

    foreach (['head', 'body_open', 'footer'] as $key) {
      if (isset($input[$key])) {
        $val = (string) $input[$key];
        $val = str_replace("\0", '', $val);
        $out[$key] = $val;
      }
    }

    $out['disable_for_admin'] = empty($input['disable_for_admin']) ? 0 : 1;

    return $out;
  }

  public static function should_print() {
    $opts = self::get_options();
    if (!empty($opts['disable_for_admin']) && current_user_can('manage_options')) {
      return false;
    }
    return true;
  }

  public static function print_head() {
    if (!self::should_print()) return;
    $opts = self::get_options();
    if (trim($opts['head']) === '') return;

    echo "\n<!-- DC WP Header&Footer Scripts: HEAD -->\n";
    echo $opts['head'] . "\n";
  }

  public static function print_body_open() {
    if (!self::should_print()) return;
    $opts = self::get_options();
    if (trim($opts['body_open']) === '') return;

    echo "\n<!-- DC WP Header&Footer Scripts: BODY OPEN -->\n";
    echo $opts['body_open'] . "\n";
  }

  public static function print_footer() {
    if (!self::should_print()) return;
    $opts = self::get_options();
    if (trim($opts['footer']) === '') return;

    echo "\n<!-- DC WP Header&Footer Scripts: FOOTER -->\n";
    echo $opts['footer'] . "\n";
  }

  public static function field_head() {
    $opts = self::get_options();
    printf(
      '<textarea name="%s[head]" rows="10" style="width:100%%;font-family:monospace;">%s</textarea><p class="description">Wklej np. GTM &lt;script&gt; do HEAD.</p>',
      esc_attr(self::OPT_KEY),
      esc_textarea($opts['head'])
    );
  }

  public static function field_body_open() {
    $opts = self::get_options();
    printf(
      '<textarea name="%s[body_open]" rows="8" style="width:100%%;font-family:monospace;">%s</textarea><p class="description">Wklej np. GTM &lt;noscript&gt; (iframe) tu. Wymaga motywu obsługującego <code>wp_body_open()</code>.</p>',
      esc_attr(self::OPT_KEY),
      esc_textarea($opts['body_open'])
    );
  }

  public static function field_footer() {
    $opts = self::get_options();
    printf(
      '<textarea name="%s[footer]" rows="10" style="width:100%%;font-family:monospace;">%s</textarea><p class="description">Skrypty na końcu strony (np. inne tagi, piksele).</p>',
      esc_attr(self::OPT_KEY),
      esc_textarea($opts['footer'])
    );
  }

  public static function field_disable_admin() {
    $opts = self::get_options();
    printf(
      '<label><input type="checkbox" name="%s[disable_for_admin]" value="1" %s> Nie wstrzykuj skryptów, gdy admin jest zalogowany</label>',
      esc_attr(self::OPT_KEY),
      checked(1, (int)$opts['disable_for_admin'], false)
    );
  }

  public static function settings_page() {
    if (!current_user_can('manage_options')) return;

    echo '<div class="wrap">';
    echo '<h1>DC Header & Footer Scripts</h1>';
    echo '<form method="post" action="options.php">';

    settings_fields('dc_hfs_group');
    do_settings_sections('dc-hfs');
    submit_button('Zapisz');

    echo '</form>';
    echo '<hr><p><strong>Tip:</strong> Po zapisie sprawdź stronę w trybie incognito i wyszukaj w źródle: <code>DC WP Header&Footer Scripts</code>.</p>';
    echo '</div>';
  }
}

DC_WP_HeaderFooter_Scripts::init();
