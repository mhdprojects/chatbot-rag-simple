<?php

namespace App\Http\Controllers;

use App\Helper\Constant;
use App\Helper\Layout;

class HomeController extends Controller {

    public function index(): \Inertia\Response{

        return Layout::render('Home', 'Dashboard', [], Constant::MENU_HOME);
    }
}
