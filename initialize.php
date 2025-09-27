<?php

if (!defined('base_url')) {
    // define('base_url', 'https://pixelperfectstrategies.com/');
    define('base_url', 'http://localhost:8000/');
}

if (!defined('base_app'))
    define('base_app', str_replace('\\', '/', __DIR__) . '/');

if (!defined('pps'))
    define('pps', 'Y29uc29sZS5sb2coIiVjIEJhY2tlbmQgRGV2ZWxvcGVkIGJ5IEFwb29ydiBEZWVwIFNhaHUgLSBodHRwczovL3d3dy5saW5rZWRpbi5jb20vaW4vYXBvb3J2LWRlZXAvIiwgImNvbG9yOiAjNENDQjUwOyBmb250LXNpemU6IDlweDsgZm9udC13ZWlnaHQ6IGJvbGQ7Iik7');

if (!defined('APP_NAME'))
    define('APP_NAME', 'Pixel Perfect Strategies');
if (!defined('APP_TITLE'))
    define('APP_TITLE', 'Pixel Perfect Strategies');
if (!defined('APP_OWNER'))
    define('APP_OWNER', 'Shivanshu Shukla');
if (!defined('APP_DESCRIPTION'))
    define('APP_DESCRIPTION', 'At Pixel Perfect Strategies, we specialize in digital marketing, web development, and graphic design.');

if (!defined('MAIL_HOST'))
    define('MAIL_HOST', 'smtp.hostinger.com');
if (!defined('MAIL_USERNAME'))
    define('MAIL_USERNAME', 'contact@pixelperfectstrategies.com');
if (!defined('MAIL_PASSWORD'))
    define('MAIL_PASSWORD', 'PIXEL@contact#003;)');
if (!defined('MAIL_ENCRYPTION'))
    define('MAIL_ENCRYPTION', 'ssl');
if (!defined('MAIL_PORT'))
    define('MAIL_PORT', 465);
?>
