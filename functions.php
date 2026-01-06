<?php
/**
 * PHOTON JAPAN Theme Functions
 */

// カスタム投稿タイプ「プレスリリース」を登録
function register_press_release_post_type() {
    $labels = array(
        'name' => 'プレスリリース',
        'singular_name' => 'プレスリリース',
        'add_new' => '新規追加',
        'add_new_item' => '新しいプレスリリースを追加',
        'edit_item' => 'プレスリリースを編集',
        'new_item' => '新しいプレスリリース',
        'view_item' => 'プレスリリースを表示',
        'search_items' => 'プレスリリースを検索',
        'not_found' => 'プレスリリースが見つかりません',
        'not_found_in_trash' => 'ゴミ箱にプレスリリースはありません'
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'press-release'),
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-media-document',
        'supports' => array('title', 'editor', 'thumbnail', 'date'),
        'show_in_rest' => true, // Gutenberg対応
    );

    register_post_type('press_release', $args);
}
add_action('init', 'register_press_release_post_type');

// プレスリリース用のカスタムフィールド（PDF URL）を追加
function add_press_release_meta_boxes() {
    add_meta_box(
        'press_release_pdf',
        'PDFダウンロード',
        'press_release_pdf_meta_box_callback',
        'press_release',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_press_release_meta_boxes');

function press_release_pdf_meta_box_callback($post) {
    wp_nonce_field('press_release_pdf_meta_box', 'press_release_pdf_meta_box_nonce');
    
    $pdf_url = get_post_meta($post->ID, 'press_pdf_url', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="press_pdf_url">PDF URL</label></th>
            <td>
                <input type="url" id="press_pdf_url" name="press_pdf_url" value="<?php echo esc_attr($pdf_url); ?>" style="width: 100%;" />
                <p class="description">プレスリリースのPDFファイルのURLを入力してください。</p>
            </td>
        </tr>
    </table>
    <?php
}

function save_press_release_pdf_meta_box($post_id) {
    if (!isset($_POST['press_release_pdf_meta_box_nonce'])) return;
    if (!wp_verify_nonce($_POST['press_release_pdf_meta_box_nonce'], 'press_release_pdf_meta_box')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['press_pdf_url'])) {
        update_post_meta($post_id, 'press_pdf_url', esc_url_raw($_POST['press_pdf_url']));
    }
}
add_action('save_post', 'save_press_release_pdf_meta_box');

// プレスリリースの日付をカスタムフィールドとして保存（投稿日を使用する場合は不要）
function save_press_release_date($post_id) {
    if (get_post_type($post_id) == 'press_release') {
        // 投稿日を自動的に設定（手動で変更可能）
        if (!isset($_POST['press_release_date'])) {
            update_post_meta($post_id, 'press_release_date', get_the_date('Y年n月j日', $post_id));
        }
    }
}
add_action('save_post', 'save_press_release_date');

// プレスリリースを日付順（降順）で取得
function get_press_releases($limit = 3) {
    $args = array(
        'post_type' => 'press_release',
        'posts_per_page' => $limit,
        'orderby' => 'date',
        'order' => 'DESC',
        'post_status' => 'publish'
    );
    
    return new WP_Query($args);
}

// アーカイブページでも1ページあたり3件に制限
function limit_press_release_posts_per_page($query) {
    if (!is_admin() && $query->is_main_query() && is_post_type_archive('press_release')) {
        $query->set('posts_per_page', 3);
    }
}
add_action('pre_get_posts', 'limit_press_release_posts_per_page');

// カスタム投稿タイプ「プロジェクト」を登録
function register_project_post_type() {
    $labels = array(
        'name' => 'プロジェクト',
        'singular_name' => 'プロジェクト',
        'add_new' => '新規追加',
        'add_new_item' => '新しいプロジェクトを追加',
        'edit_item' => 'プロジェクトを編集',
        'new_item' => '新しいプロジェクト',
        'view_item' => 'プロジェクトを表示',
        'search_items' => 'プロジェクトを検索',
        'not_found' => 'プロジェクトが見つかりません',
        'not_found_in_trash' => 'ゴミ箱にプロジェクトはありません'
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'work'),
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
        'menu_position' => 6,
        'menu_icon' => 'dashicons-images-alt2',
        'supports' => array('title', 'editor', 'thumbnail', 'date'),
        'show_in_rest' => true, // Gutenberg対応
    );

    register_post_type('project', $args);
}
add_action('init', 'register_project_post_type');

// プロジェクトを取得（最大3件）
function get_projects($limit = 3) {
    $args = array(
        'post_type' => 'project',
        'posts_per_page' => $limit,
        'orderby' => 'date',
        'order' => 'DESC',
        'post_status' => 'publish'
    );
    
    return new WP_Query($args);
}

// プロジェクトアーカイブページで全件表示（ページネーションなし、新しい順）
function show_all_projects_on_archive($query) {
    if (!is_admin() && $query->is_main_query() && is_post_type_archive('project')) {
        $query->set('posts_per_page', -1); // -1で全件表示
        $query->set('orderby', 'date'); // 日付で並び替え
        $query->set('order', 'DESC'); // 降順（新しいものが最初）
    }
}
add_action('pre_get_posts', 'show_all_projects_on_archive');

// スタイルとスクリプトの読み込み
function photon_japan_enqueue_scripts() {
    wp_enqueue_style('photon-japan-style', get_stylesheet_uri());
    wp_enqueue_script('photon-japan-script', get_template_directory_uri() . '/script.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'photon_japan_enqueue_scripts');

