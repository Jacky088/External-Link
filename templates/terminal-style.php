<!-- 开发者终端风格 -->
<div class="external-link-terminal">
    <div class="external-link-terminal-box">
        <div class="external-link-terminal-logo">
            <img src="<?php echo esc_url($logourl); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?> logo">
        </div>
        <div class="external-link-terminal-card">
            <div class="external-link-terminal-topbar">
                <div class="external-link-terminal-dots">
                    <span class="dot-red"></span>
                    <span class="dot-yellow"></span>
                    <span class="dot-green"></span>
                </div>
                <span class="external-link-terminal-status">HTTP 302 · REDIRECT</span>
            </div>
            <div class="external-link-terminal-body">
                <div class="external-link-terminal-cmd">$ open --external-link</div>
                <div class="external-link-terminal-desc">
                    离开 <span class="external-link-terminal-site"><?php echo esc_html(get_bloginfo('name')); ?></span>，目标地址：
                </div>
                <div class="external-link-terminal-url">
                    <?php echo esc_url($link); ?>
                </div>
                <div class="external-link-terminal-actions">
                    <a class="external-link-terminal-btn-abort" href="<?php echo esc_url(home_url('/')); ?>">abort()</a>
                    <a class="external-link-terminal-btn-go" href="<?php echo esc_url($link); ?>" target="_self" rel="noopener noreferrer nofollow">proceed() →</a>
                </div>
            </div>
        </div>
    </div>
</div>
