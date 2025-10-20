<?php

namespace Database\Seeders;

use App\Enums\ChannelEnum;
use App\Models\Chatbot;
use App\Models\Conversation;
use App\Models\Member;
use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder{
    /**
     * Seed the application's database.
     */
    public function run(): void{
        $plan = 'Basic';

        SubscriptionPlan::query()->updateOrCreate([
            'name' => $plan,
        ], [
            'price' => 0.00,
            'features' => [
                'active_duration' => 30, // in days
                'max_channels' => 1,
                'channel_list' => [
                    ChannelEnum::TELEGRAM->value,
                ],
                'knowledge' => [
                    'max_document' => 1,
                    'max_file_size' => 1, // in MB
                    'max_text' => 5,
                ],
                'max_conversation' => 20,
                'max_chat' => 1000,
                'api_integration' => true,
                'api_integration_config' => [
                    'max_api_integration' => 1,
                    'max_end_point' => 2,
                ],
            ],
            'is_active' => true,
            'is_free' => true,
            'description' => 'Free trial plan with limited features.',
        ])->fresh();

        $member = Member::query()->updateOrCreate([
            'chatbot_id' => '9f8e43f7-c875-4804-be11-a039b6704055',
            'team_id' => '9f8e1b29-a1d1-4f05-88f7-0f6509546af5',
        ], [
            'name' => 'Test User',
            'channel' => 'testing',
            'client_id' => Str::random(),
        ])->fresh();

        Conversation::query()->updateOrCreate([
            'chatbot_id' => '9f8e43f7-c875-4804-be11-a039b6704055',
            'team_id' => '9f8e1b29-a1d1-4f05-88f7-0f6509546af5',
        ], [
            'member_id' => $member->id,
            'start_time' => now(),
        ]);
    }
}
