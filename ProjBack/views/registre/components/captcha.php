
<?php

$captchaConfig = require __DIR__ . '/../../../config/captcha.php';

$siteKey = htmlspecialchars(
    $captchaConfig['site_key'],
    ENT_QUOTES,
    'UTF-8'
);

?>

<script
    src="https://challenges.cloudflare.com/turnstile/v0/api.js"
    async
    defer
></script>

<div class="captcha-container">
    <div
        class="cf-turnstile"
        data-sitekey="<?= $siteKey ?>"
        data-theme="light"
        data-language="es"
    ></div>
</div>
