<?php

declare(strict_types=1);

namespace App\Models\SalesPerson;

use App\Models\RepTerritory;
use App\Models\Territory;
use App\Models\VanSalesreps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

/**
 * @method static create(array $data)
 */
class SalesPerson extends Model
{
    use Notifiable;

    protected $table = 'FS_I_LKP_SALESREPS';

    protected $primaryKey = 'SALESREP_ID';

    protected $guarded = [];

    public function vans()
    {
        return $this->hasMany(LookupVan::class, 'SALESREP_ID', 'SALESREP_ID');
    }

    public function van(): BelongsTo
    {
        return $this->belongsTo(VanSalesreps::class, 'salesrep_id', 'salesrep_id')->where('is_active', 'Y');
    }

    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class, 'territory_id', 'territory_id');
    }

    public function repTerritory()
    {
        return $this->hasMany(RepTerritory::class, 'salesrep_id', 'salesrep_id');
    }
}
