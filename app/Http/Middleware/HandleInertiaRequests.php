<?php

namespace App\Http\Middleware;

use App\Helper\Constant;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $menu = [
            ['code' => Constant::MENU_HOME, 'name' => 'Dashboard', 'link' => '/dashboard', 'icon' => 'house', 'sub' => [],],
            ['code' => Constant::MENU_CHATBOT, 'name' => 'Chatbot', 'link' => '/chatbot', 'icon' => 'bot', 'sub' => [],],
            ['code' => Constant::MENU_SETTING, 'name' => 'Setting', 'link' => '/setting', 'icon' => 'cog', 'sub' => [],],
        ];

        $user = $request->user();
        $team = null;

        if ($user){
            $user->load('teams');

            $team = $user->teams->first();
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user,
                'team' => $team,
            ],
            'menu' => $menu,
            'flash' => [
                'type'      => $request->session()->get('type'),
                'message'   => $request->session()->get('message'),
            ],
        ];
    }
}
