<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Device extends Model
{
    protected $fillable = ['user_id', 'name', 'imei', 'api_token_hash', 'vehicle_plate', 'active'];

    protected $hidden = ['api_token_hash'];

    public static function hashApiToken(string $plainToken): string
    {
        return hash('sha256', $plainToken);
    }

    public function matchesApiToken(string $plainToken): bool
    {
        if (! $this->api_token_hash) {
            return false;
        }

        return hash_equals($this->api_token_hash, self::hashApiToken($plainToken));
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
