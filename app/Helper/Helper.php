<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Get Current Logged in User Details.
 *
 * @param string $key
 *
 * @return mixed
 */
function get($key)
{
    $user = auth()->user();

    return $user ? $user->$key : null;
}

/**
 * Get any other user's details by a given column.
 *
 * @param string $key
 * @param mixed  $value
 *
 * @return User
 */
function userBy($key, $value)
{
    return User::where($key, $value)->firstOrFail();
}

/**
 * Get rows from any table.
 *
 * @param string     $table
 * @param array|null $where
 *
 * @return array
 */
function getData($table, $where = null)
{
    $query = DB::table($table);

    if ($where !== null) {
        $query = $query->where($where);
    }

    return $query->get()->toArray();
}

/**
 * Count rows in any table.
 *
 * @param string     $table
 * @param array|null $where
 *
 * @return int
 */
function countData($table, $where = null)
{
    $query = DB::table($table);

    if ($where !== null) {
        $query = $query->where($where);
    }

    return $query->count();
}

/**
 * Insert a row and return its id.
 *
 * @param string $table
 * @param array  $data
 *
 * @return int
 */
function insertData($table, $data)
{
    unset($data['_token'], $data['_method']);

    DB::table($table)->insert($data);

    return (int) DB::getPdo()->lastInsertId();
}

/**
 * Delete rows matching a where clause.
 *
 * @param string $table
 * @param array  $where
 *
 * @return bool
 */
function deleteData($table, $where)
{
    DB::table($table)->where($where)->delete();

    return true;
}

/**
 * Delete rows where a column matches any value in a list.
 *
 * @param string $table
 * @param string $column
 * @param array  $whereInArr
 *
 * @return bool
 */
function deleteByWhereIn($table, $column, $whereInArr)
{
    if (empty($whereInArr)) {
        return false;
    }

    DB::table($table)->whereIn($column, $whereInArr)->delete();

    return true;
}

/**
 * Update rows matching a where clause.
 *
 * @param string $table
 * @param array  $where
 * @param array  $data
 *
 * @return bool
 */
function updateData($table, $where, $data)
{
    unset($data['_token'], $data['_method']);

    DB::table($table)->where($where)->update($data);

    return true;
}

/**
 * Check whether a user has a role.
 *
 * @param string   $role
 * @param int|null $user_id
 *
 * @return bool
 */
function hasRole($role, $user_id = null)
{
    if ($user_id === null) {
        $user = Auth::user();
    } else {
        $user = User::find($user_id);
    }

    if ($user === null) {
        return false;
    }

    return (bool) $user->hasRole($role);
}

/**
 * Check whether a user has a permission.
 *
 * @param string   $per
 * @param int|null $user_id
 *
 * @return bool
 */
function hasPermission($per, $user_id = null)
{
    if ($user_id === null) {
        $user = Auth::user();
    } else {
        $user = User::find($user_id);
    }

    if ($user === null) {
        return false;
    }

    return (bool) $user->hasPermission($per);
}

/**
 * Normalise a date string to Y-m-d.
 *
 * @param string|null $date
 *
 * @return string|null
 */
function dateCreate($date)
{
    if ($date === '' || $date === null) {
        return null;
    }

    $parsed = date_create($date);

    if ($parsed === false) {
        return null;
    }

    return date_format($parsed, 'Y-m-d');
}
