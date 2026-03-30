<?php
/**
 * Theme Name:     React Vite Theme
 * Description:    WordPress + React 19 + Vite
 * Version:        1.0.0
 * Requires PHP:   8.1
 */

defined('ABSPATH') || exit;

define('THEME_VERSION', '1.0.8');
define('THEME_DIR', get_template_directory());
define('THEME_URI', get_template_directory_uri());

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    remove_theme_support('core-block-patterns');
    remove_theme_support('block-templates');
});

add_filter('should_load_separate_core_block_assets', '__return_false');
add_filter('use_block_editor_for_post_type', '__return_false', 999);

// ── Enqueue React + Vite assets ────────────────────────────────────────
add_action('wp_enqueue_scripts', function () {

    // usuń domyślne style WP (opcjonalnie – jeśli React przejmuje całość)
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('classic-theme-styles');
    wp_dequeue_style('global-styles');

    $manifest_path = THEME_DIR . '/dist/.vite/manifest.json';
    $is_dev = defined('WP_DEBUG') && WP_DEBUG && file_exists(THEME_DIR . '/dist/.vite');

    if ($is_dev) {
        // ── Development (Vite dev server) ───────────────────────────────
        wp_enqueue_script('vite-client', 'http://localhost:5173/@vite/client', [], null, true);

        wp_enqueue_script(
            'react-app',
            'http://localhost:5173/src/main.tsx',
            ['vite-client'],
            null,
            true
        );

        // Opcjonalnie: dodaj proxy jeśli masz problemy z cors / cookies
        // add_filter('script_loader_tag', fn($t,$h) => str_replace(" src", " type=\"module\" src", $t), 10, 2);
    } 
    else if (file_exists($manifest_path)) {
        // ── Production (po npm run build) ───────────────────────────────
        $manifest = json_decode(file_get_contents($manifest_path), true);

        // Najczęściej entry to "src/main.tsx" lub "src/main.jsx"
        $entry = 'src/main.tsx';
        if (!isset($manifest[$entry])) {
            $entry = array_key_first($manifest); // fallback – pierwsza pozycja
        }

        if (isset($manifest[$entry])) {
            $js_file  = $manifest[$entry]['file'];
            $css_file = $manifest[$entry]['css'][0] ?? null;

            wp_enqueue_script(
                'react-app',
                THEME_URI . '/dist/' . $js_file,
                [],
                THEME_VERSION,
                true
            );

            if ($css_file) {
                wp_enqueue_style(
                    'react-app',
                    THEME_URI . '/dist/' . $css_file,
                    [],
                    THEME_VERSION
                );
            }
        }
    }
});

// Dane dla Reacta (REST API, nonce itp.)
add_action('wp_enqueue_scripts', function () {
    if (wp_script_is('react-app', 'enqueued')) {
        wp_localize_script('react-app', 'wpReact', [
            'root'       => esc_url_raw(rest_url()),
            'nonce'      => wp_create_nonce('wp_rest'),
            'siteName'   => get_bloginfo('name'),
            'homeUrl'    => home_url('/'),
            'themeUri'   => THEME_URI,
            'ajaxUrl'    => admin_url('admin-ajax.php'),
            'isLoggedIn' => is_user_logged_in(),
            'currentUser'=> wp_get_current_user()->ID ? [
                'id'    => wp_get_current_user()->ID,
                'name'  => wp_get_current_user()->display_name,
            ] : null,
        ]);
    }
});