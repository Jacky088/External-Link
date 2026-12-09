<?php
/**
 * 外链跳转模板
 * 
 * 安全加载跳转页面模板，包含错误处理和缓存机制
 */

// 防止直接访问
if (!defined('ABSPATH')) {
    exit;
}

status_header(200);
nocache_headers();
header('X-Robots-Tag: noindex, nofollow', true);
header('Referrer-Policy: no-referrer', true);
header('X-Frame-Options: SAMEORIGIN', true);

// 缓存设置数据
$settings = get_option('dmy_link_settings');

// 获取风格标识（仅保留小写字母、数字和短横线，防止路径穿越字符进入文件路径）
$style = external_link_sanitize_style(isset($settings['dmy_link_style']) ? $settings['dmy_link_style'] : 'external-link-default');
if ($style === '') {
    $style = 'external-link-default';
}

// 定义风格模板映射
define('EXTERNAL_LINK_TEMPLATES', [
    'external-link-bilibili'  => 'bilibili-style.php',
    'external-link-tencent'   => 'tencent-style.php',
    'external-link-csdn'      => 'csdn-style.php',
    'external-link-zhihu'     => 'zhihu-style.php',
    'external-link-jump'      => 'jump-style.php',
    'external-link-default'   => 'default-style.php',
    'external-link-moxing'    => 'moxing-style.php',
    'external-link-tiktok'    => 'tiktok-style.php',
    'external-link-darkglass' => 'darkglass-style.php',
    'external-link-apple'     => 'apple-style.php',
    'external-link-notion'    => 'notion-style.php',
    'external-link-shield'    => 'shield-style.php',
    'external-link-aurora'    => 'aurora-style.php',
    'external-link-terminal'  => 'terminal-style.php'
]);

// 确保样式表加载
$css_file = plugin_dir_path(__FILE__) . 'css/' . $style . '.css';
$css_url = plugin_dir_url(__FILE__) . 'css/' . $style . '.css';

// 检查文件是否存在，不存在则使用默认样式
if (!file_exists($css_file)) {
    $style = 'external-link-default';
    $css_file = plugin_dir_path(__FILE__) . '/css/' . $style . '.css';
    $css_url = plugin_dir_url(__FILE__) . '/css/' . $style . '.css';
}

// 安全加载头部模板
$header_file = plugin_dir_path(__FILE__) . 'templates/header.php';
if (file_exists($header_file)) {
    include_once $header_file;
} else {
    // 头部模板缺失的fallback
    get_header();
    echo '<div class="container">';
}

// 确定要加载的模板文件
$template_file = isset(EXTERNAL_LINK_TEMPLATES[$style]) ? 
                EXTERNAL_LINK_TEMPLATES[$style] : 
                EXTERNAL_LINK_TEMPLATES['external-link-default'];

// 安全加载内容模板
$template_path = plugin_dir_path(__FILE__) . 'templates/' . $template_file;
if (file_exists($template_path)) {
    // 添加模板加载调试信息
    if (WP_DEBUG) {
        error_log('Loading template: ' . $template_path);
    }
    include_once $template_path;
} else {
    // 模板缺失的fallback处理
    if (WP_DEBUG) {
        error_log('Template not found: ' . $template_path);
    }
    echo '<div class="alert alert-warning">';
    echo '<p>'.__('跳转页面加载失败，请稍后再试。', 'external-link').'</p>';
    echo '<p>'.__('当前样式: ', 'external-link') . esc_html($style) . '</p>';
    echo '</div>';
}

// 加载页面底部
//wp_footer();
?>
</div>
</body>
</html>
