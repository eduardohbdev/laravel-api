<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OauthAccount extends Model
{
	use HasFactory;

	protected $fillable = [
		'provider',
		'provider_account_id',
		'access_token',
		'refresh_token',
		'expires_at',
		'scope',
		'token_type',
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	protected function casts(): array
	{
		return [
			'expires_at' => 'datetime',
		];
	}
}
