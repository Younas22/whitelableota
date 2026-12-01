<?php

namespace App\Http\Middleware;

/**
 * Blog & category routes. Same role check as the rest of the panel —
 * the "blog" module in config/admin_modules.php decides who gets in.
 */
class BlogAccessMiddleware extends AdminMiddleware
{
}
