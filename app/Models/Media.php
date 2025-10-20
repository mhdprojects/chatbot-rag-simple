<?php

namespace App\Models;

use App\Helper\DefaultTeam;
use App\Helper\TeamScope;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Media extends Model{
    use SoftDeletes, HasVersion4Uuids;

    protected static function booted(): void{
//        static::addGlobalScope(new TeamScope());

        static::creating(function (Media $model) {
            $model->team_id = DefaultTeam::check();
        });
    }

    protected $fillable = [
        'team_id',
        'original_filename',
        'disk',
        'file_path',
        'file_size',
        'mime_type',
    ];
}
