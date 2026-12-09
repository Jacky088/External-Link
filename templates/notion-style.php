<!-- 极简文档风 -->
<div class="external-link-notion">
    <div class="external-link-notion-box">
        <div class="external-link-notion-logo">
            <img src="<?php echo esc_url($logourl); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?> logo">
        </div>
        <div class="external-link-notion-card">
            <span class="external-link-notion-badge">外部链接提示</span>
            <div class="external-link-notion-title">您即将离开「<?php echo esc_html(get_bloginfo('name')); ?>」</div>
            <p class="external-link-notion-desc">
                目标网页不由本站维护，请自行甄别其内容与安全性。
            </p>
            <div class="external-link-notion-url">
                <?php echo esc_url($link); ?>
            </div>
            <div class="external-link-notion-actions">
                <a class="external-link-notion-back" href="<?php echo esc_url(home_url('/')); ?>">← 返回首页</a>
                <a class="external-link-notion-go" href="<?php echo esc_url($link); ?>" target="_self" rel="noopener noreferrer nofollow">确认访问</a>
            </div>
        </div>
    </div>
</div>
