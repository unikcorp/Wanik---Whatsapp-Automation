<?php

/**
 * Hardcoded replacement for the old "Page Settings" admin page.
 * get_option() (app/Autoload/functions.php) reads these arrays directly
 * instead of hitting the `options` database table for these keys.
 *
 * To change the logo/favicon: just overwrite the files at
 * public/assets/frontend/img/site/logo.png       (header logo, dark)
 * public/assets/frontend/img/site/logo-light.png (footer / offcanvas logo, light)
 * public/assets/frontend/img/site/favicon.png    (browser tab icon)
 * with a new image of the same filename - no code change needed for that.
 *
 * To change any other text/link/image below, edit the values in this file directly.
 */

return [

    'theme_path' => 'frontend.index-1',

    'primary_data' => [
        'logo' => 'assets/frontend/img/site/logo.png',
        'footer_logo' => 'assets/frontend/img/site/logo-light.png',
        'favicon' => 'assets/frontend/img/site/favicon.png',
        'contact_email' => 'info@unikcorp.in',
        'contact_phone' => '9447778024',
        'address' => 'Vayanashala Jn, Adoor, Kerala',
        'socials' => [
            'facebook' => 'https://www.facebook.com/share/1BXEKEw8PY/',
            'youtube' => 'https://youtube.com/',
            'twitter' => 'https://twitter.com/',
            'instagram' => 'https://www.instagram.com/unik.digitalhub/',
            'linkedin' => 'https://linkedin.com/',
        ],
    ],

    'header_footer' => [
        'header' => [
            'announcement_type' => 'Want a Whatsapp automation tool or bot :',
            'announcement_title' => 'Contact us now !!',
            'announcement_link' => '/contact',
        ],
        'footer' => [
            'title' => 'Ready To Launch 🚀',
            'description' => 'Automate your conversations and boost your marketing strategy',
            'right_image_link' => '/login',
            'left_image_link' => '/pricing',
        ],
        'footer_button_image' => 'uploads/26/07/1783058028fIa3VRwEp6zPm6MU9gNx.png',
        'footer_left_button_image' => 'uploads/23/03/1678211121yYLog9HsVoV5QCJAvX4g.png',
    ],

    'contact-page' => [
        'address' => 'Vayanashala Jn, Adoor, Kerala',
        'country' => 'India',
        'map_link' => null,
        'contact1' => '9447778328',
        'contact2' => '9447778328',
        'email1' => 'info@unikcorp.in',
        'email2' => 'support@unikcorp.in',
    ],

    'why-choose' => [
        'title' => 'Why choose WhaTSender 🎖️',
        'subtitle' => 'Get start',
        'left_button_link' => '/pricing',
        'right_button_link' => '/pricing',
        'left_block_title' => 'Active Customers',
        'left_block_value' => '1200',
        'center_block_title' => 'Total Customers',
        'center_block_value' => '1500',
        'right_block_title' => 'Positive Reviews',
        'right_block_value' => '600',
        'left_button_image' => 'uploads/23/03/1678120554l1bhGUjz28tmiBtCqTK6.png',
        'right_button_image' => 'uploads/23/03/1678120554IAVDm9xBLZXYtGAamM0I.png',
        'left_block_image' => 'uploads/23/03/1678120554hneDbhf9WG6aXvdV0h6q.png',
        'center_block_image' => 'uploads/23/03/1678120554PcP79pqqlziQ71Yf1T70.png',
        'right_block_image' => 'uploads/23/03/1678120554dGH99dtfF4slpDVVHjT1.png',
    ],

    'home-page' => [
        'heading' => [
            'title' => 'Boost your marketing with <strong>Wanik</strong>',
            'left_button_link' => '/pricing',
            'right_button_link' => '/pricing',
        ],
        'brand' => [
            'title' => 'Over 32K+ software businesses growing with Wanik',
            'status' => 'active',
        ],
        'cta' => [
            'title' => 'More than 13,000 teams use our platform',
            'description' => 'Send bulk campaigns, auto-reply with chatbots, and manage every WhatsApp conversation from one simple dashboard - no coding required.',
            'stats' => [
                ['value' => '13K+', 'label' => 'Active Teams'],
                ['value' => '98%', 'label' => 'Delivery Rate'],
                ['value' => '24/7', 'label' => 'Support'],
            ],
        ],
        'features' => [
            'title' => 'Explore Our Amazing Features',
            'status' => 'active',
        ],
        'platform' => [
            'title' => 'Start Building Chatbot using Wanik',
            'description' => 'We provide a bird`s eye perspective of your entire bot, which aids in the development of a highly engaging bot. You can create, test, and build chatbots graphically using a single no-code online interface.',
            'button_title' => 'Get Started',
            'button_link' => '/pricing',
        ],
        'account_area' => [
            'heading' => 'Create your free account',
            'subheading' => 'It takes only 3 minutes to get started',
            'description' => "Plug your messaging channels, install your widget and\r\nyou're ready to go",
            'form_link' => '/register/2',
            'status' => 'active',
            'button_link1' => '/pricing',
            'button_link2' => '/pricing',
        ],
        'about' => [
            'title' => 'Whatsapp Automation',
            'description' => 'A WhatsApp bot can work around the clock and can handle multiple requests simultaneously, which means that it is always available to assist customers, even outside of regular business hours.',
            'action_area_title' => 'Lets create a Whatsapp chatbot 🚀',
        ],
        'top_faq' => [
            'title' => 'Wanik For Creatives business 😇',
            'description' => 'Wanik is the best quaint james bond victoria sponge happy days cras arse over blatant',
        ],
        'integration' => [
            'title' => 'Top Integration 🤝🏻',
        ],
        'testimonial' => [
            'title' => 'User Feedback 🎖️',
        ],
        'calltoaction' => [
            'title' => 'Discover a better way to <br> manage spendings',
            'button_title' => 'Get Started Now',
            'button_link' => '/pricing',
        ],
        'right_button_image' => 'uploads/26/07/1784631778DWPU3H2bDXAS2t1nX8b7.png',
        'left_button_image' => 'uploads/26/07/1784704392nuI6FZY7O15Y0Yjnebob.jpg',
        'hero_left_image' => 'uploads/26/07/1784706665yUx6RSkWRjCrYYON0eeN.jpg',
        'hero_image' => 'assets/frontend/img/home/banner.png',
        'testimonial_cover' => 'uploads/23/04/1680990550b4VGZjg5I0mHrS0ZEzEO.png',
        'integration_cover' => 'uploads/23/04/1680691072MdDwD8iZV7nFu32OLg7Z.png',
        'integration_left' => 'uploads/23/04/1680687785yK5jB6wU8F0njvElGAqE.png',
        'integration_right' => 'uploads/23/04/1680687785b4Qk1bP8HMnMCuedEqOo.png',
        'hero_right_image' => 'uploads/26/07/1784706665XbWADKTpQEuxvoaFEXZk.jpg',
        'cta_logo' => 'assets/frontend/img/site/logo.png',
        'cta_thumbnail' => 'assets/frontend/img/home/phone.png',
        'platform_thumbnail' => 'assets/frontend/img/home/chatbot.jpeg',
        'account_area_thumbnail' => 'uploads/23/03/1678140032Wxqq2w6cndL4uWiEHf8B.png',
        'account_area_top_thumbnail' => 'uploads/23/03/1678039536eRShFlGn3Uw9tN1X14E0.png',
        'account_area_bottom_thumbnail' => 'uploads/23/03/16780395365JXHyeVBXUVAldB1V5Se.png',
        'account_footer_left_image' => 'uploads/26/07/1784636235iHXyxUbaxmhM6DegtHy1.png',
        'account_footer_right_image' => 'uploads/26/07/1784636235kNGLPLhkOM2vv5U3DzNx.png',
        'faq_cover' => 'uploads/23/04/1680990550DfwMWKaP9MfCYR6fPued.png',
        'about_cover' => 'uploads/23/04/1680989187xEbFX8vGfdBmWfMkb3Xo.gif',
    ],

];
