<!-- 极简深色毛玻璃风格 -->
<div class="external-link-darkglass">
    <div class="external-link-darkglass-box">
        <div class="external-link-darkglass-logo">
            <img src="<?php echo esc_url($logourl); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?> logo">
        </div>
        <div class="external-link-darkglass-card">
            <div class="external-link-darkglass-head">
                <span class="external-link-darkglass-dot"></span>
                <span>即将离开 <?php echo esc_html(get_bloginfo('name')); ?></span>
            </div>
            <p class="external-link-darkglass-desc">
                您即将访问第三方外部链接，请注意保护个人账号与隐私安全。
            </p>
            <div class="external-link-darkglass-url">
                <?php echo esc_url($link); ?>
            </div>
            <div class="external-link-darkglass-actions">
                <a class="external-link-darkglass-btn-secondary" href="<?php echo esc_url(home_url('/')); ?>">返回站点</a>
                <a class="external-link-darkglass-btn-primary" href="<?php echo esc_url($link); ?>" target="_self" rel="noopener noreferrer nofollow">继续访问 →</a>
            </div>
        </div>
    </div>
</div>
