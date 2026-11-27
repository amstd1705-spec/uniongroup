<?php

namespace App\Http\Controllers;

use App\Support\Site;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function show(string $path): View
    {
        $page = Site::page($path);

        abort_if($page === null, 404);

        return view('pages.show', [
            'page' => $page,
            'path' => $path,
            'trail' => Site::trail($path),
        ]);
    }
}
