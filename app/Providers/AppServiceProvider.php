<?php

namespace App\Providers;

use App\Repository\Chatbot\ChatbotRepository;
use App\Repository\Chatbot\ChatbotRepositoryInterface;
use App\Repository\Conversation\ConversationRepository;
use App\Repository\Conversation\ConversationRepositoryInterface;
use App\Repository\ExternalApi\ExternalApiRepository;
use App\Repository\ExternalApi\ExternalApiRepositoryInterface;
use App\Repository\Knowledge\KnowledgeRepository;
use App\Repository\Knowledge\KnowledgeRepositoryInterface;
use App\Repository\Media\MediaRepository;
use App\Repository\Media\MediaRepositoryInterface;
use App\Repository\Member\MemberRepository;
use App\Repository\Member\MemberRepositoryInterface;
use App\Repository\SubscriptionPlan\SubscriptionPlanRepository;
use App\Repository\SubscriptionPlan\SubscriptionPlanRepositoryInterface;
use App\Service\ChatbotConversationProcessor;
use App\Service\ChatbotService;
use App\Service\ConversationService;
use App\Service\ExternalApiClient;
use App\Service\ExternalApiService;
use App\Service\KnowledgeService;
use App\Service\MediaService;
use App\Service\MemberService;
use App\Service\PineconeService;
use App\Service\SemanticSearchService;
use App\Service\SubscriptionPlanService;
use App\Service\ToolSchemaBuilderApiService;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider{
    /**
     * Register any application services.
     */
    public function register(): void{
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void{
        Vite::prefetch(concurrency: 3);

        //Subscription Plan
        $this->app->bind(SubscriptionPlanRepositoryInterface::class, SubscriptionPlanRepository::class);
        $this->app->bind(SubscriptionPlanService::class, function ($app) {
            return new SubscriptionPlanService($app->make(SubscriptionPlanRepositoryInterface::class));
        });

        //chatbots
        $this->app->bind(ChatbotRepositoryInterface::class, ChatbotRepository::class);
        $this->app->bind(ChatbotService::class, function ($app) {
            return new ChatbotService($app->make(ChatbotRepositoryInterface::class));
        });

        //media
        $this->app->bind(MediaRepositoryInterface::class, MediaRepository::class);
        $this->app->bind(MediaService::class, function ($app) {
            return new MediaService($app->make(MediaRepositoryInterface::class));
        });

        //knowledge
        $this->app->bind(KnowledgeRepositoryInterface::class, KnowledgeRepository::class);
        $this->app->bind(KnowledgeService::class, function ($app) {
            return new KnowledgeService($app->make(KnowledgeRepositoryInterface::class));
        });

        //external api
        $this->app->bind(ExternalApiRepositoryInterface::class, ExternalApiRepository::class);
        $this->app->bind(ExternalApiService::class, function ($app) {
            return new ExternalApiService($app->make(ExternalApiRepositoryInterface::class));
        });

        //Member
        $this->app->bind(MemberRepositoryInterface::class, MemberRepository::class);
        $this->app->bind(MemberService::class, function ($app) {
            return new MemberService($app->make(MemberRepositoryInterface::class));
        });

        //Conversation
        $this->app->bind(ConversationRepositoryInterface::class, ConversationRepository::class);
        $this->app->bind(ConversationService::class, function ($app) {
            return new ConversationService($app->make(ConversationRepositoryInterface::class));
        });

        $this->app->bind(SemanticSearchService::class, function ($app) {
            return new SemanticSearchService();
        });
        $this->app->bind(ToolSchemaBuilderApiService::class, function ($app) {
            return new ToolSchemaBuilderApiService($app->make(ExternalApiRepositoryInterface::class));
        });
        $this->app->bind(ExternalApiClient::class, function ($app) {
            return new ExternalApiClient($app->make(ExternalApiRepositoryInterface::class));
        });
        $this->app->bind(ChatbotConversationProcessor::class, function ($app) {
            return new ChatbotConversationProcessor(
                $app->make(ChatbotService::class),
                $app->make(MemberService::class),
                $app->make(ConversationService::class),
                $app->make(SemanticSearchService::class),
                $app->make(ToolSchemaBuilderApiService::class),
                $app->make(ExternalApiClient::class),
            );
        });
    }
}
