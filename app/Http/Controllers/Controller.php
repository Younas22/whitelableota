<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /** Grid / list layout for an index page: ?view= wins and is remembered in the session per page. */
    protected function listView(Request $request, string $page, string $default = 'grid'): string
    {
        $key = 'list_view.' . $page;
        if (in_array($request->query('view'), ['grid', 'list'], true)) {
            $request->session()->put($key, $request->query('view'));
        }
        return $request->session()->get($key, $default);
    }
}
