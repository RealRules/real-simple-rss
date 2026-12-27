<?php
declare(strict_types=1);

// feed_candidates_from_html(): advertised <link rel="alternate"> tags come
// first, then anchors that look like feeds.
$html = '<html><head><title>Blog</title>'
    . '<link rel="stylesheet" href="/css/main.css">'
    . '<link rel="alternate" type="application/rss+xml" href="/rss.xml">'
    . '</head><body><a href="/feed.xml">via RSS</a></body></html>';
check(
    'link alternate candidate first, anchor second',
    ['https://example.com/rss.xml', 'https://example.com/feed.xml'],
    feed_candidates_from_html($html, 'https://example.com/page')
);

// Regression (borischerny.com): a Jekyll site without a <link> autodiscovery
// tag, only a visible "subscribe ... via RSS" anchor in the page body.
$html = '<html><head><title>Blog</title><link rel="stylesheet" href="/css/main.css"></head>'
    . '<body><p class="rss-subscribe">subscribe <a href="/feed.xml">via RSS</a></p></body></html>';
check(
    'anchor with feed href found without a link tag',
    ['https://example.com/feed.xml'],
    feed_candidates_from_html($html, 'https://example.com/')
);

// Feed-like hrefs and texts are candidates; plain links and non-fetchable
// schemes (mailto:, javascript:) are ignored.
$html = '<body>'
    . '<a href="/posts">Posts</a>'
    . '<a href="/blog/atom.xml">Atom</a>'
    . '<a href="mailto:x@example.com">RSS via email</a>'
    . '<a href="javascript:void(0)">feed</a>'
    . '<a href="/about">About</a>'
    . '</body>';
check(
    'only feed-like anchors are candidates',
    ['https://example.com/blog/atom.xml'],
    feed_candidates_from_html($html, 'https://example.com/')
);

// Relative hrefs resolve against the page URL (trailing-slash base).
$html = '<a href="feed.xml">RSS</a>';
check(
    'relative href resolved against base',
    ['https://example.com/blog/feed.xml'],
    feed_candidates_from_html($html, 'https://example.com/blog/')
);

// Duplicates collapse, case-insensitively.
$html = '<a href="/feed.xml">RSS</a><a href="/FEED.XML">Feed</a>';
check(
    'duplicate candidates collapse',
    ['https://example.com/feed.xml'],
    feed_candidates_from_html($html, 'https://example.com/')
);

check('empty html yields no candidates', [], feed_candidates_from_html('', 'https://example.com/'));
