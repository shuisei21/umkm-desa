<?php

namespace App\Providers;

use App\Contracts\PaymentGateway;
use App\Contracts\ShippingRateProvider;
use App\Events\ProductionStageUpdated;
use App\Http\Responses\LogoutResponse;
use App\Listeners\HandleFailedLogin;
use App\Listeners\HandleSuccessfulLogin;
use App\Listeners\SendProductionStageNotification;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\SeasonalCollection;
use App\Models\Shop;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\SeasonalCollectionPolicy;
use App\Policies\ShopPolicy;
use App\Services\Payment\MidtransQrisGateway;
use App\Services\Shipping\ShippingRateService;
use Filament\Auth\Http\Responses\Contracts\LogoutResponse as LogoutResponseContract;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, MidtransQrisGateway::class);
        $this->app->bind(ShippingRateProvider::class, ShippingRateService::class);
    }

    public function boot(): void
    {
        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(Shop::class, ShopPolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(SeasonalCollection::class, SeasonalCollectionPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);

        Event::listen(Failed::class, HandleFailedLogin::class);
        Event::listen(Login::class, HandleSuccessfulLogin::class);
        Event::listen(ProductionStageUpdated::class, SendProductionStageNotification::class);
    }
}
