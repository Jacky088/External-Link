<!-- 默认风格 -->
<div class="external-link-default">
    <div class="external-link-default-box">
        <!-- logo -->
        <div class="external-link-default-logo">
            <img src="<?php echo esc_url($logourl); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>logo">
        </div>
        <!-- 内容 -->
        <div class="external-link-default-title">
            <div class="external-link-default-title-div">
                <div class="external-link-default-title-icon">
                    <img class="loading-img"
                        src="<?php echo esc_url(EXTERNAL_LINK_URL . 'assets/img/external-link-default.png'); ?>"
                        alt="<?php echo esc_attr(get_bloginfo('name')); ?>-提示警告">
                    <div class="external-link-default-title-text">请注意您的账号和财产安全</div>
                </div>
                <div class="external-link-default-titlelink">
                    <span>
                        您即将离开
                        <?php echo esc_html(get_bloginfo('name')); ?>，去往:
                        <?php echo esc_url($link); ?> 请注意您的帐号和财产安全
                    </span>
                </div>
            </div>
            <div class="external-link-default-link-a">
                <a href="<?php echo esc_url($link); ?>" target="_self" rel="noopener noreferrer nofollow">继续访问</a>
                <a href="<?php echo esc_url(home_url('/')); ?>">返回文章</a>
            </div>
        </div>
    </div>
</div>
