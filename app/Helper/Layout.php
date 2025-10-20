<?php

namespace App\Helper;

use Inertia\Inertia;

class Layout{
    public static function render($jsx, $title, array $data = [], $activeMain = null, $activeSub = null): \Inertia\Response{
        $page['title']          = $title;
        $page['active_main']    = $activeMain;
        $page['active_sub']     = $activeSub;

        $data['page']   = $page;

        return Inertia::render($jsx, $data);
    }
}
