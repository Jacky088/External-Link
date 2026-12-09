<!-- 安全盾牌 + 自动倒计时风格 -->
<?php $target_host = wp_parse_url($link, PHP_URL_HOST); ?>
<div class="external-link-shield">
    <div class="external-link-shield-box">
        <div class="external-link-shield-logo">
            <img src="<?php echo esc_url($logourl); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?> logo">
        </div>
        <div class="external-link-shield-card">
            <div class="external-link-shield-header">
                <span class="external-link-shield-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </span>
                <div>
                    <div class="external-link-shield-title">外链安全提醒</div>
                    <div class="external-link-shield-sub">即将离开 <?php echo esc_html(get_bloginfo('name')); ?></div>
                </div>
            </div>
            <div class="external-link-shield-urlbox">
                <?php if (!empty($target_host)) : ?>
                    <div class="external-link-shield-domain">目标域名：<strong><?php echo esc_html($target_host); ?></strong></div>
                <?php endif; ?>
                <div class="external-link-shield-full"><?php echo esc_url($link); ?></div>
            </div>
            <div class="external-link-shield-progress">
                <div id="shield-bar" class="external-link-shield-progress-bar"></div>
            </div>
            <div class="external-link-shield-footer">
                <span id="shield-countdown" class="external-link-shield-timer">5 秒后自动跳转…</span>
                <div class="external-link-shield-btns">
                    <button type="button" id="shield-pause" class="external-link-shield-btn-pause">暂停</button>
                    <a id="shield-go" class="external-link-shield-btn-go" href="<?php echo esc_url($link); ?>" target="_self" rel="noopener noreferrer nofollow">立即前往</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    var seconds = 5;
    var paused = false;
    var timerEl = document.getElementById('shield-countdown');
    var barEl = document.getElementById('shield-bar');
    var pauseBtn = document.getElementById('shield-pause');
    var goEl = document.getElementById('shield-go');
    if (!timerEl || !barEl || !pauseBtn || !goEl) return;

    function render() {
        if (paused) {
            timerEl.textContent = '已暂停自动跳转';
            return;
        }
        timerEl.textContent = seconds + ' 秒后自动跳转…';
        barEl.style.width = ((5 - seconds) / 5 * 100) + '%';
    }

    render();
    var interval = setInterval(function () {
        if (paused) return;
        seconds -= 1;
        if (seconds <= 0) {
            clearInterval(interval);
            barEl.style.width = '100%';
            timerEl.textContent = '正在跳转…';
            window.location.href = goEl.href;
            return;
        }
        render();
    }, 1000);

    pauseBtn.addEventListener('click', function () {
        paused = !paused;
        pauseBtn.textContent = paused ? '继续' : '暂停';
        render();
    });
})();
</script>
