<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Performance extends Model
{
    /**
     * Get every non-admin employee with a display name.
     *
     * @param array|null $where
     *
     * @return array
     */
    public static function getAllCarer($where = null)
    {
        $query = DB::table('users')
            ->where('ru.role_id', '!=', '1');

        if ($where !== null) {
            $query = $query->where($where);
        }

        $rows = $query->join('role_user as ru', 'ru.user_id', '=', 'users.id')
            ->select('users.*')
            ->distinct()
            ->get()
            ->toArray();

        foreach ($rows as $row) {
            $row->full_name = trim($row->first_name.' '.$row->last_name);
        }

        return $rows;
    }
}
