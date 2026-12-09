<!-- 苹果极简卡片风格 -->
<?php $target_host = wp_parse_url($link, PHP_URL_HOST); ?>
<div class="external-link-apple">
    <div class="external-link-apple-box">
        <div class="external-link-apple-logo">
            <img src="<?php echo esc_url($logourl); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?> logo">
        </div>
        <div class="external-link-apple-card">
            <div class="external-link-apple-title">即将离开 <?php echo esc_html(get_bloginfo('name')); ?></div>
            <p class="external-link-apple-desc">
                您将前往以下外部网站，请确认链接来源可信。
            </p>
            <div class="external-link-apple-url">
                <?php if (!empty($target_host)) : ?>
                    <span class="external-link-apple-host"><?php echo esc_html($target_host); ?></span>
                <?php endif; ?>
                <span class="external-link-apple-full"><?php echo esc_url($link); ?></span>
            </div>
            <div class="external-link-apple-actions">
                <a class="external-link-apple-btn-cancel" href="<?php echo esc_url(home_url('/')); ?>">取消</a>
                <a class="external-link-apple-btn-go" href="<?php echo esc_url($link); ?>" target="_self" rel="noopener noreferrer nofollow">继续前往</a>
            </div>
        </div>
    </div>
</div>
