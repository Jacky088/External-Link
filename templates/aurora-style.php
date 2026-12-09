<!-- 极光渐变风格 -->
<div class="external-link-aurora">
    <div class="external-link-aurora-box">
        <div class="external-link-aurora-logo">
            <img src="<?php echo esc_url($logourl); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?> logo">
        </div>
        <div class="external-link-aurora-card">
            <div class="external-link-aurora-head">
                <div class="external-link-aurora-title">即将跳转至外部网站</div>
                <div class="external-link-aurora-desc">您正在离开 <?php echo esc_html(get_bloginfo('name')); ?>，请注意账号安全</div>
            </div>
            <div class="external-link-aurora-url">
                <?php echo esc_url($link); ?>
            </div>
            <div class="external-link-aurora-actions">
                <a class="external-link-aurora-btn-stay" href="<?php echo esc_url(home_url('/')); ?>">留在当前页</a>
                <a class="external-link-aurora-btn-go" href="<?php echo esc_url($link); ?>" target="_self" rel="noopener noreferrer nofollow">继续访问</a>
            </div>
        </div>
    </div>
</div>
