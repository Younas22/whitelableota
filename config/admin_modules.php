<?php

/*
|--------------------------------------------------------------------------
| Admin panel modules (sidebar sections) used by roles
|--------------------------------------------------------------------------
| A role stores a list of these keys. AdminMiddleware matches the request
| path against `paths` — so unnamed routes are covered too. Any /admin path
| that matches no module is open to Administrators only, except `open`.
*/

return [

    'sections' => [
        'main'    => 'Overview',
        'crm'     => 'Leads',
        'content' => 'Website & Content',
        'system'  => 'System & Settings',
    ],

    'modules' => [
        'dashboard'        => ['label' => 'Dashboard',         'icon' => 'bi-grid-1x2',          'section' => 'main',    'home' => 'admin.dashboard.index',    'paths' => ['admin/dashboard']],
        'contacts'         => ['label' => 'Contact Messages',  'icon' => 'bi-person-lines-fill', 'section' => 'crm',     'home' => 'admin.contacts.index',     'paths' => ['admin/contacts']],
        'blog'             => ['label' => 'Blog & Categories', 'icon' => 'bi-journal-text',      'section' => 'content', 'home' => 'admin.content.blog.index', 'paths' => ['admin/content/blog', 'admin/content/categories']],
        'settings_website' => ['label' => 'Website Settings',  'icon' => 'bi-sliders',           'section' => 'system',  'home' => 'admin.settings.website',   'paths' => ['admin/settings/website']],
        'settings_email'   => ['label' => 'Email Settings',    'icon' => 'bi-envelope-at',       'section' => 'system',  'home' => 'admin.settings.email',     'paths' => ['admin/settings/email', 'admin/settings/settings']],
        'users'            => ['label' => 'Users & Roles',     'icon' => 'bi-person-gear',       'section' => 'system',  'home' => 'admin.users.index',        'paths' => ['admin/users', 'admin/roles']],
    ],

    // Paths every signed-in panel user may use.
    'open' => ['admin/logout'],
];
