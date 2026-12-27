<?php
declare(strict_types=1);

// Release metadata: shown in the admin panel / cron info, sent in the feed
// User-Agent, and appended to asset URLs to bust browser caches.
check('APP_VERSION has x.y.z form', true, preg_match('/^\d+\.\d+\.\d+$/', APP_VERSION) === 1);
check('APP_BUILD_DATE is YYYY-MM-DD', true, preg_match('/^\d{4}-\d{2}-\d{2}$/', APP_BUILD_DATE) === 1);
check(
    'asset_url appends the cache-busting version',
    'assets/app.css?v=' . APP_VERSION . '-' . APP_BUILD_DATE,
    asset_url('assets/app.css')
);
