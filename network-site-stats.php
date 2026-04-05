<?php
/**
 * Plugin Name: Network Site Stats - Nguyễn Vũ Anh (23810310237)
 * Description: Plugin quản lý tập trung toàn bộ mạng lưới website cho bài tập UniSQ.
 * Version: 1.0
 * Author: Nguyễn Vũ Anh
 * Network: true
 */

// Ngăn chặn truy cập trực tiếp vào file
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 1. Thêm Menu "Site Stats" vào thanh điều hướng bên trái của Network Admin
 */
add_action( 'network_admin_menu', function() {
    add_menu_page( 
        'Thống kê mạng lưới',        // Tiêu đề trang (Page Title)
        'Site Stats',               // Tên menu hiển thị
        'manage_network',           // Quyền hạn: Chỉ Super Admin mới thấy
        'nss-stats-page',           // Slug của trang
        'nss_render_admin_ui',      // Hàm hiển thị giao diện
        'dashicons-chart-bar',      // Icon biểu đồ
        25                          // Vị trí hiển thị
    );
});

/**
 * 2. Hàm xử lý giao diện hiển thị bảng thống kê
 */
function nss_render_admin_ui() {
    // Lấy danh sách tất cả các site trong mạng lưới (trừ các site bị đánh dấu spam/xóa)
    $sites = get_sites( array( 'deleted' => 0, 'spam' => 0 ) );
    ?>
    <div class="wrap">
        <h1 style="color: #2271b1;">Báo cáo hệ thống Multisite - SV: Nguyễn Vũ Anh</h1>
        <div class="card" style="max-width: 100%; margin-top: 20px;">
            <p><strong>Họ và tên:</strong> Nguyễn Vũ Anh</p>
            <p><strong>Mã sinh viên:</strong> 23810310237</p>
        </div>

        <table class="wp-list-table widefat fixed striped" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th>Tên Website (Blog Name)</th>
                    <th>Số lượng bài viết</th>
                    <th>Ngày đăng bài mới nhất</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach ( $sites as $site ) : 
                    $blog_id = $site->blog_id;

                    // CHUYỂN NGỮ CẢNH: Nhảy vào database của từng site con
                    switch_to_blog( $blog_id );

                    // Lấy dữ liệu bài viết của site con hiện tại
                    $post_count = wp_count_posts()->publish;
                    $recent_posts = wp_get_recent_posts( array( 'numberposts' => 1, 'post_status' => 'publish' ) );
                    $last_date = !empty($recent_posts) ? $recent_posts[0]['post_date'] : 'Chưa có dữ liệu';
                    $blog_name = get_bloginfo('name');
                ?>
                <tr>
                    <td><?php echo $blog_id; ?></td>
                    <td><strong><?php echo esc_html($blog_name); ?></strong></td>
                    <td><span class="badge" style="background: #e5e5e5; padding: 2px 8px; border-radius: 4px;"><?php echo $post_count; ?> bài</span></td>
                    <td><?php echo $last_date; ?></td>
                </tr>
                <?php 
                    // KHÔI PHỤC NGỮ CẢNH: Trở về site quản trị chính
                    restore_current_blog(); 
                endforeach; 
                ?>
            </tbody>
        </table>
    </div>
    <?php
}