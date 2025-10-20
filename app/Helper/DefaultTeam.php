<?php

namespace App\Helper;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DefaultTeam{

    public static function check(): ?string{
        if (Auth::viaRemember() || request()->hasSession()) {
            $user = Auth::user();
            $teams = Cache::remember(Constant::SESS_TEAMS.$user->id, 3600, function() use ($user) {
                $user->load('teams');

                return $user->teams->first();
            });

            return $teams->id;
        }else{
            if ($teamId = app('currentTeam')) {

                return $teamId;
            }
        }

        return null;
    }
}
