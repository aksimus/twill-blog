<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Ignored visit User-Agent rules
    |--------------------------------------------------------------------------
    |
    | Visits and visitors are not recorded when the request User-Agent is empty
    | or contains one of these fragments. Matching is case-insensitive.
    |
    */

    'ignore_empty_user_agent' => true,

    'ignored_user_agent_patterns' => [
        'bot',
        'crawl',
        'spider',
        'slurp',
        'archiver',
        'facebookexternalhit',
        'facebot',
        'bingpreview',
        'google-inspectiontool',
        'googleother',
        'adsbot',
        'mediapartners-google',
        'apis-google',
        'feedfetcher',
        'storebot-google',
        'duckduckbot',
        'baiduspider',
        'sogou',
        'yandexbot',
        'yandeximages',
        'applebot',
        'semrush',
        'ahrefs',
        'mj12bot',
        'dotbot',
        'petalbot',
        'bytespider',
        'gptbot',
        'chatgpt-user',
        'claudebot',
        'anthropic-ai',
        'ccbot',
        'amazonbot',
        'twitterbot',
        'linkedinbot',
        'slackbot',
        'discordbot',
        'telegrambot',
        'skypeuripreview',
        'embedly',
        'quora link preview',
        'redditbot',
        'pinterestbot',
        'vkshare',
        'w3c_validator',
        'curl/',
        'wget/',
        'python-urllib',
        'python-requests',
        'aiohttp',
        'scrapy',
        'httpclient',
        'go-http-client',
        'libwww',
        'phantomjs',
        'headlesschrome',
        'selenium',
        'puppeteer',
        'playwright',
        'pingdom',
        'statuscake',
        'uptimerobot',
        'site24x7',
    ],

];
