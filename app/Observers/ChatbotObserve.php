<?php

namespace App\Observers;

use App\Enums\ChannelEnum;
use App\Helper\DefaultTeam;
use App\Models\Chatbot;
use App\Models\Conversation;
use App\Models\Member;
use Illuminate\Support\Str;

class ChatbotObserve{
    public function creating(Chatbot $model): void{
        $model->team_id = DefaultTeam::check();
    }

    public function created(Chatbot $model): void{
        $member = Member::query()->create([
            'team_id' => $model->team_id,
            'chatbot_id' => $model->id,
            'channel' => ChannelEnum::TESTING->value,
            'name' => 'Test User '.$model->name,
            'client_id' => Str::random(),
        ])->fresh();

        Conversation::query()->create([
            'team_id' => $model->team_id,
            'chatbot_id' => $model->id,
            'member_id' => $member->id,
            'start_time' => now(),
        ]);
    }

    public function updating(Chatbot $model): void{
    }

    public function updated(Chatbot $model): void{
    }

    public function deleting(Chatbot $model): void{

    }

    public function deleted(Chatbot $model): void{
    }
}
