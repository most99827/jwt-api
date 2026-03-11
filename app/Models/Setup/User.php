<?php

declare(strict_types=1);

namespace App\Models\Setup;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use App\Models\Traits\ToggleFieldTrait;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Models\Van;
use App\Models\LkpVan;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

/**
 * @property int|null $salesrep_id
 */
class User extends Authenticatable implements JWTSubject
{
    use HasFactory;
    use Notifiable;
    use ToggleFieldTrait;

    public $table = 't_users';

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'name',
        'email',
        'password',
        'active_flag',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    public function van(): HasOne
    {
        return $this->hasOne(Van::class, 'salesrep_id', 'salesrep_id')->where('is_active', 'Y');
    }

    public function lkpVan(): HasOneThrough
    {
        return $this->hasOneThrough(
            LkpVan::class,
            Van::class,
            'salesrep_id',    // Foreign key on Van (intermediate)
            'van_id',         // Foreign key on LkpVan (target)
            'salesrep_id',    // Local key on User
            'van_id'          // Local key on Van (intermediate)
        )->where('fs_van_salesreps.is_active', 'Y');
    }
}
