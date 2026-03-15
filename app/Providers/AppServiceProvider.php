<?php

namespace App\Providers;

use Carbon\CarbonInterval;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
	/**
	 * Register any application services.
	 */
	public function register(): void
	{
		//
	}

	/**
	 * Bootstrap any application services.
	 */
	public function boot(): void
	{
		Passport::tokensCan([
			'user:read' => 'Retrieve the user info',
			'orders:create' => 'Place orders',
			'orders:read:status' => 'Check order status',
		]);

		Passport::defaultScopes([
			'user:read',
			'orders:create',
		]);

		Passport::tokensExpireIn(CarbonInterval::minutes(60));
		Passport::refreshTokensExpireIn(CarbonInterval::days(30));
		Passport::personalAccessTokensExpireIn(CarbonInterval::months(6));
	}
}
