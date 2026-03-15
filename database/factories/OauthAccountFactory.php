<?php

namespace Database\Factories;

use App\Models\OauthAccount;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class OauthAccountFactory extends Factory
{
	protected $model = OauthAccount::class;

	public function definition(): array
	{
		return [
			'provider' => $this->faker->word(),
			'provider_account_id' => $this->faker->word(),
			'access_token' => Str::random(10),
			'refresh_token' => Str::random(10),
			'expires_at' => Carbon::now(),
			'scope' => $this->faker->word(),
			'token_type' => Str::random(10),
			'created_at' => Carbon::now(),
			'updated_at' => Carbon::now(),

			'user_id' => User::factory(),
		];
	}
}
