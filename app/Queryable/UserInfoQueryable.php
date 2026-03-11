<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Support\Facades\DB;

final readonly class UserInfoQueryable
{
    public function get(): ?object
    {
        return DB::table('t_users')
            ->where('user_id', auth()->id())
            ->leftJoin('fs_i_lkp_salesreps', 'fs_i_lkp_salesreps.salesrep_id', '=', 't_users.salesrep_id')
            ->leftJoin('fs_i_lkp_supervisors', 'fs_i_lkp_supervisors.supervisor_id', '=', 't_users.supervisor_id')
            ->select(
                't_users.photo','t_users.first_name', 't_users.last_name', 't_users.email',
                'fs_i_lkp_salesreps.salesrep_code', 'fs_i_lkp_salesreps.phone as salesrep_phone',
                'fs_i_lkp_supervisors.supervisor_name', 'fs_i_lkp_supervisors.phone as supervisor_phone')
            ->first();
    }
}
