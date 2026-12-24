<?php

/*
|--------------------------------------------------------------------------
| Everything the site says about you lives in this file.
|--------------------------------------------------------------------------
| Images: put files in public/images and write the path, e.g. 'images/shop.jpg'.
| Links left as null show a "not set" note on your machine and are hidden
| once APP_ENV=production.
*/

return [

    'first_name' => 'Mubeen',
    'last_name' => 'Qureshi',
    'display_name' => ['Mubeen', 'TechWithMani'], // engineer and influencer names, in the hero and menu
    'full_name' => 'Muhammad Mubeen Qureshi',
    'role' => 'Software engineer and web / SaaS developer',

    'hero' => [
        'build' => 'I’m a Software Engineer, Web & SaaS Developer and Social Media Influencer. I build websites, software and scalable business solutions, and promote brands, apps and products to help them grow online.',
        'air' => 'I’m TechWithMani, an influencer and social media marketer. I promote websites, apps and services.',
    ],

    // The About section, one version per side.
    'about' => 'I’m Muhammad Mubeen Qureshi. By profession I build web and SaaS products with PHP and Laravel. As TechWithMani I put websites, apps and services in front of people on social media.',
    'photo' => 'images/mubeen.jpg',
    'about_influencer' => 'I’m an influencer with more than 200K followers across my socials. As TechWithMani I promote apps, websites, AI tools and services through short videos.',
    'photo_influencer' => 'images/mubeen-influencer.jpg',
    'hero_photo' => 'images/mubeen-cutout.webp', // transparent background

    'contact' => [
        'email' => 'saeedmubeen20@gmail.com',
        'whatsapp' => '+92 326 5874740',
        'whatsapp_name' => 'TechWithMani team',
    ],

    // 'image' is a screenshot in public/images. Without one, 'art' picks a built-in
    // animated illustration: shop, schedule, route, chart, pay.
    // 'details' becomes the rows on the project's own page.
    'projects' => [
        [
            'slug' => 'mani-clips',
            'title' => 'Mani Clips',
            'kind' => 'Windows desktop app and website',
            'summary' => 'Turns YouTube links and local videos into captioned shorts, on your own PC with no upload.',
            'details' => [
                'What it does' => 'Takes a YouTube link or a local video and cuts it into short clips, with captions you can place where you want.',
                'Why it is different' => 'All processing happens offline on the user’s computer, so nothing has to be uploaded.',
                'My part' => 'Founder. The website, built on Laravel, presents the app and handles the download.',
            ],
            'stack' => ['Laravel', 'PHP', 'Windows app'],
            'image' => 'images/maniclips.jpg',
            'live' => 'https://maniclips.site/',
        ],
        [
            'slug' => 'prompy',
            'title' => 'Prompy',
            'kind' => 'Web platform',
            'summary' => 'A library where creators discover, copy and share AI prompts for images, video and text.',
            'details' => [
                'What it does' => 'Visitors browse hot and trending looks, search by style, then copy the exact prompt in one click.',
                'For creators' => 'People can sign up and share their own prompts with the library.',
            ],
            'stack' => ['Laravel', 'PHP'],
            'image' => 'images/prompy.jpg',
            'live' => 'https://www.prompy.site/',
        ],
        [
            'slug' => 'assigntech-solutions',
            'title' => 'AssignTech Solutions',
            'kind' => 'Business website',
            'summary' => 'The site for a studio offering writing support, websites, software and content, with quote requests built in.',
            'details' => [
                'What it does' => 'Presents eight services, explains how an order works, and turns visitors into leads through a quote form.',
                'Also included' => 'Client login, reviews and a blog.',
            ],
            'stack' => ['Laravel', 'PHP'],
            'image' => 'images/assigntech.jpg',
            'live' => 'https://assigntechsolutions.com/',
        ],
        [
            'slug' => 'smart-erp',
            'title' => 'SaaS ERP System',
            'kind' => 'SaaS platform',
            'summary' => 'An all-in-one ERP for internet providers and businesses, with billing, accounting, CRM and more.',
            'details' => [
                'What it does' => 'Brings billing, accounting, HR, CRM, inventory and reporting into one dashboard.',
                'My part' => 'Backend development at SmartISPSolutions: CRM modules, reporting features, admin workflows and RESTful APIs for broadband and fiber services.',
            ],
            'stack' => ['Laravel', 'PHP', 'REST APIs'],
            'image' => 'images/erp.jpg',
            'live' => 'https://erp.smartispsolutions.net/',
        ],
    ],

    // The TechWithMani side.
    'social_name' => 'TechWithMani',
    'social_intro' => 'Social media marketer. I promote websites, apps and services through short videos that people actually watch.',

    // Videos live in public/videos, covers in public/images.
    'posts' => [
        ['title' => 'Free website and app creation', 'video' => 'videos/Dcvhj7kqjcd.mp4', 'image' => 'images/reel-Dcvhj7kqjcd.jpg', 'url' => 'https://www.instagram.com/reel/Dcvhj7kqjcd/'],
        ['title' => 'Crown Solar Energy promotion', 'video' => 'videos/DhIE3phNID8.mp4', 'image' => 'images/reel-DhIE3phNID8.jpg', 'url' => 'https://www.instagram.com/reel/DhIE3phNID8/'],
        ['title' => 'AI pictures that keep your face', 'video' => 'videos/DcijOYJqQnL.mp4', 'image' => 'images/reel-DcijOYJqQnL.jpg', 'url' => 'https://www.instagram.com/reel/DcijOYJqQnL/'],
        ['title' => 'AI is amazing', 'video' => 'videos/DguJfxzgQSn.mp4', 'image' => 'images/reel-DguJfxzgQSn.jpg', 'url' => 'https://www.instagram.com/reel/DguJfxzgQSn/'],
        ['title' => 'Proxy service promotion', 'video' => 'videos/DhSWKquqiTB.mp4', 'image' => 'images/reel-DhSWKquqiTB.jpg', 'url' => 'https://www.instagram.com/reel/DhSWKquqiTB/'],
        ['title' => 'Free text to speech', 'video' => 'videos/Dg2A4BeApOG.mp4', 'image' => 'images/reel-Dg2A4BeApOG.jpg', 'url' => 'https://www.instagram.com/reel/Dg2A4BeApOG/'],
    ],

    // Follower counts were read from the public profiles on 24 Dec 2026. Update them as you grow.
    'socials' => [
        ['name' => 'Instagram', 'url' => 'https://www.instagram.com/techwithmani2.0', 'audience' => '129K followers'],
        ['name' => 'Facebook', 'url' => 'https://www.facebook.com/share/1HveeQT5tQ/', 'audience' => '60K followers'],
        ['name' => 'TikTok', 'url' => 'https://www.tiktok.com/@techwithmani1', 'audience' => '24.4K followers'],
    ],

    'experience' => [
        [
            'place' => 'SmartISPSolutions',
            'role' => 'Backend developer',
            'when' => '2024 to 2026',
            'points' => [
                'Developed the backend of a self-built SaaS platform in Laravel.',
                'Built CRM modules, reporting features and admin workflows.',
                'Built a charity approval system with approve and disapprove steps.',
                'Developed two RESTful APIs for broadband and fiber services.',
            ],
        ],
        [
            'place' => 'Creatics',
            'role' => 'Backend developer',
            'when' => 'Internship',
            'points' => [
                'Integrated PayPal, Stripe and Google Pay for secure payments.',
                'Developed backend features in core PHP and Laravel.',
                'Designed and optimised MySQL and MongoDB databases.',
                'Worked with frontend teams, using Git for versions and code review.',
            ],
        ],
        [
            'place' => 'KIET, Karachi',
            'role' => 'Bachelor’s in Software Engineering',
            'when' => 'Education',
            'points' => ['Karachi Institute of Economics and Technology.'],
        ],
    ],

    // 'w' is the key width. Rows look best when they add up to 10.
    'stack' => [
        ['name' => 'Laravel', 'w' => 3, 'use' => 'My main framework, for SaaS platforms, admin panels and APIs.'],
        ['name' => 'PHP', 'w' => 2, 'use' => 'Core PHP for backend features and business logic.'],
        ['name' => 'JavaScript', 'w' => 3, 'use' => 'Dynamic pages, with AJAX for updates without a reload.'],
        ['name' => 'Git', 'w' => 2, 'use' => 'Version control and code reviews, with GitHub.'],
        ['name' => 'MySQL', 'w' => 2, 'use' => 'Database design and optimisation.'],
        ['name' => 'Vue.js', 'w' => 2, 'use' => 'Interactive interfaces on the front end.'],
        ['name' => 'REST APIs', 'w' => 3, 'use' => 'Building them and connecting to other people’s.'],
        ['name' => 'MongoDB', 'w' => 3, 'use' => 'Document databases, used alongside MySQL.'],
        ['name' => 'Payments', 'w' => 3, 'use' => 'PayPal, Stripe and Google Pay integration.'],
        ['name' => 'Bootstrap', 'w' => 3, 'use' => 'Responsive layouts, delivered fast.'],
        ['name' => 'HTML', 'w' => 2, 'use' => 'Clean structure for every page.'],
        ['name' => 'CSS', 'w' => 2, 'use' => 'Layout, styling and motion.'],
        ['name' => 'Flutter', 'w' => 3, 'use' => 'Mobile apps, at a basic level.'],
        ['name' => 'Postman', 'w' => 3, 'use' => 'Testing APIs before they ship.'],
        ['name' => 'Social marketing', 'w' => 4, 'use' => 'Promoting websites, apps and services as TechWithMani.'],
    ],
];
