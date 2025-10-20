<?php

namespace App\Helper;

use App\Helper\Constant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class TeamScope implements Scope {

    public function apply(Builder $builder, Model $model): void{
        if (Auth::guard('web')->check()) {
            $user = Auth::user();

            $teams = Cache::remember(Constant::SESS_TEAMS.$user->id, 3600, function() use ($user) {
                $user->load('teams');

                return $user->teams->first();
            });

            $builder->where('team_id', $teams->id);
            return;
        }else if (Auth::guard('sanctum')->check()){
            if ($teamId = app('currentTeam')) {

                $builder->where('team_id', $teamId);
                return;
            }
        }

        $builder->whereNull('team_id');
    }
}
