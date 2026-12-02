<?php

/*
|--------------------------------------------------------------------------
| WhiteLabelOTA homepage content
|--------------------------------------------------------------------------
| Business facts shown on the homepage. Keep these accurate — every number,
| plan feature and integration here is published on the live site.
*/

return [

    // Section 03 — business statistics
    'stats' => [
        ['value' => '500', 'suffix' => '+',   'label' => 'Travel businesses',  'text' => 'running on our platform worldwide'],
        ['value' => '15',  'suffix' => ' min', 'label' => 'Deployment',         'text' => 'from purchase to a live booking site'],
        ['value' => '24/7','suffix' => '',    'label' => 'Support',            'text' => 'human help when your business needs it'],
        ['value' => '6',   'suffix' => '+',   'label' => 'Years of experience','text' => 'building travel technology'],
    ],

    // Section 04 / 09 — integrations that are available today (logos in public/assets/partner)
    'suppliers' => [
        ['name' => 'Amadeus',   'logo' => 'assets/partner/amadeus_enterprise.png', 'type' => 'Flights · GDS'],
        ['name' => 'Sabre',     'logo' => 'assets/partner/SABR.webp',              'type' => 'Flights · GDS'],
        ['name' => 'Duffel',    'logo' => 'assets/partner/duffel.png',             'type' => 'Flights · NDC'],
        ['name' => 'Hotelbeds', 'logo' => 'assets/partner/hotelbeds.png',          'type' => 'Hotels'],
        ['name' => 'WebBeds',   'logo' => 'assets/partner/webbeds.jpeg',           'type' => 'Hotels'],
        ['name' => 'Agoda',     'logo' => 'assets/partner/agoda.png',              'type' => 'Hotels'],
    ],

    // Section 09 — integration categories
    'ecosystem' => [
        'available' => [
            ['icon' => 'plane',       'name' => 'Flights & GDS',    'text' => 'Amadeus, Sabre, Duffel'],
            ['icon' => 'hotel',       'name' => 'Hotels',           'text' => 'Hotelbeds, WebBeds, Agoda'],
            ['icon' => 'credit-card', 'name' => 'Payment Gateways', 'text' => 'Online card payments'],
        ],
        'custom' => [
            ['icon' => 'car',            'name' => 'Cars'],
            ['icon' => 'compass',        'name' => 'Tours'],
            ['icon' => 'card-sim',       'name' => 'SIM / eSIM'],
            ['icon' => 'ship',           'name' => 'Ferries'],
            ['icon' => 'sailboat',       'name' => 'Cruises'],
            ['icon' => 'plane-landing',  'name' => 'Airport Services'],
            ['icon' => 'parking-circle', 'name' => 'Parking'],
            ['icon' => 'train-front',    'name' => 'Rail'],
        ],
    ],

    // Section 12 — one-time pricing in USD (20% off)
    'plans' => [
        [
            'name' => 'Starter', 'was' => 1599, 'price' => 1279, 'popular' => false,
            'tagline' => 'Everything to launch a branded B2C travel website.',
            'features' => ['Core Travel Modules', 'Flight Booking', 'Hotel Booking', 'Tours', 'Visa', 'Customer Website', 'Admin Dashboard',
                           'White-Label Branding', 'Responsive Design', 'Full Source Code', 'Standard Installation', 'Basic Support'],
        ],
        [
            'name' => 'Agency Pro', 'was' => 2999, 'price' => 2399, 'popular' => true,
            'tagline' => 'For agencies selling B2C and B2B in multiple markets.',
            'features' => ['Everything in Starter', 'Agent Panel', 'Arabic RTL', 'Multi-Language', 'Multi-Currency', 'Advanced Markup Control',
                           'Lifetime Updates', 'Custom Branding', 'Priority Deployment', 'Priority Support'],
        ],
        [
            'name' => 'Enterprise Plus', 'was' => 4999, 'price' => 3999, 'popular' => false,
            'tagline' => 'Full B2B operations and complete customization rights.',
            'features' => ['Everything in Agency Pro', 'Advanced B2B Management', 'Wallet System', 'Premium Themes', 'Remove Powered By Branding',
                           'Full Customization Rights', 'Priority Installation', 'Dedicated Chat Support', 'Technical Assistance'],
        ],
    ],

    // Section 13 — package comparison (true = included, false = not included, string = value)
    'compare' => [
        'Modules' => [
            'Flight, Hotel, Tour & Visa modules' => [true, true, true],
        ],
        'Panels' => [
            'Customer website'        => [true, true, true],
            'Admin dashboard'         => [true, true, true],
            'Agent panel (B2B)'       => [false, true, true],
            'Advanced B2B management' => [false, false, true],
            'Wallet system'           => [false, false, true],
        ],
        'Branding' => [
            'White-label branding'        => [true, true, true],
            'Custom branding'             => [false, true, true],
            'Premium themes'              => [false, false, true],
            'Remove "Powered by" branding' => [false, false, true],
        ],
        'Source Code' => [
            'Full source code' => [true, true, true],
        ],
        'Integrations' => [
            'Supplier API integrations' => ['On request', 'On request', 'On request'],
        ],
        'Localization' => [
            'Arabic RTL'     => [false, true, true],
            'Multi-language' => [false, true, true],
            'Multi-currency' => [false, true, true],
            'Advanced markup control' => [false, true, true],
        ],
        'Support' => [
            'Support level' => ['Basic', 'Priority', 'Dedicated chat + technical assistance'],
            'Installation'  => ['Standard', 'Priority deployment', 'Priority installation'],
        ],
        'Customization' => [
            'Full customization rights' => [false, false, true],
        ],
        'Updates' => [
            'Lifetime updates' => [false, true, true],
        ],
    ],

    // Section 16 — FAQs (also published as FAQPage structured data)
    'faqs' => [
        ['q' => 'What is WhiteLabelOTA?',
         'a' => 'WhiteLabelOTA is a complete white-label travel booking platform. It gives travel agencies, tour operators and entrepreneurs their own branded booking website, admin panel, agent panel, customer panel and mobile app, with flight, hotel, tour, Umrah and visa modules.'],
        ['q' => 'How does a white-label travel booking platform work?',
         'a' => 'We install the platform on your domain with your logo, colours and content. Your customers and agents book under your brand, supplier inventory is connected through APIs, and you manage bookings, markups, users and payments from your own admin panel.'],
        ['q' => 'Do I own the source code?',
         'a' => 'Yes. Every package includes the full source code, so the platform is yours to host, extend and customize.'],
        ['q' => 'Are there monthly subscription fees?',
         'a' => 'No. All packages are a one-time purchase in USD. There are no monthly platform subscriptions.'],
        ['q' => 'Which supplier APIs are supported?',
         'a' => 'Flights through Amadeus, Sabre and Duffel, and hotels through Hotelbeds, WebBeds and Agoda, plus online payment gateways. Supplier accounts and credentials are contracted directly between you and each supplier.'],
        ['q' => 'Can I integrate my own API?',
         'a' => 'Yes. Our team offers custom integration services for additional suppliers such as cars, tours, eSIM, ferries, cruises, airport services, parking and rail. Talk to us about the API you want to connect.'],
        ['q' => 'Does it support B2B and B2C?',
         'a' => 'Yes. The customer website and customer panel serve B2C travellers, and the agent panel (Agency Pro and Enterprise Plus) lets sub-agents book with their own markups. Enterprise Plus adds advanced B2B management and a wallet system.'],
        ['q' => 'Can I use my own domain and branding?',
         'a' => 'Yes. The platform runs on your own domain with your logo, colours and content — it is 100% white-label. Enterprise Plus also removes the "Powered by" branding.'],
        ['q' => 'Does it support Arabic RTL?',
         'a' => 'Yes. Arabic right-to-left layouts, multi-language and multi-currency are included in Agency Pro and Enterprise Plus.'],
        ['q' => 'How long does installation take?',
         'a' => 'Deployment can be completed in as little as 15 minutes once your domain and hosting are ready. Agency Pro includes priority deployment and Enterprise Plus includes priority installation.'],
        ['q' => 'Do you provide customization?',
         'a' => 'Yes. Because you receive the source code you can customize everything, and our team also offers customization services. Enterprise Plus includes full customization rights.'],
        ['q' => 'What technical support is included?',
         'a' => 'Starter includes basic support, Agency Pro includes priority support, and Enterprise Plus includes dedicated chat support and technical assistance.'],
    ],

    // Real product screenshots. Put files under public/ (e.g. public/assets/images/product/hero.webp)
    // and set the path relative to public/. Empty or missing files fall back to the built-in UI mockups.
    'screenshots' => [
        'hero'     => 'assets/images/product/hero.webp',
        'website'  => 'assets/images/product/customer-website.webp',
        'admin'    => 'assets/images/product/admin-panel.webp',
        'agent'    => 'assets/images/product/agent-panel.webp',
        'customer' => 'assets/images/product/customer-panel.webp',
    ],

    // Section 11 — verified customer testimonials only. Leave empty until approved stories are available.
    // Format: ['quote' => '', 'name' => '', 'role' => '', 'company' => '', 'logo' => 'assets/...']
    'testimonials' => [],
];
