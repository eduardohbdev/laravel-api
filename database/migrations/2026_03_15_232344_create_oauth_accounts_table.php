<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('oauth_accounts', static function (Blueprint $table) {
			$table->uuid('id')->primary();
			$table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
			$table->string('provider');
			$table->string('provider_account_id');
			$table->text('access_token')->nullable();
			$table->text('refresh_token')->nullable();
			$table->dateTime('expires_at')->nullable();
			$table->text('scope')->nullable();
			$table->string('token_type')->nullable();
			$table->timestamps();

			$table->unique(['provider', 'provider_account_id']);
			$table->index(['user_id', 'provider']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('oauth_accounts');
	}
};
