<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\User; 
use Illuminate\Support\Facades\Auth;
class Common extends Model
{

 /**
 * Get Current Logged in User Details 
 * 
 * @return string
 */
    public static function get($key)
    {  
        return auth()->user()->$key;
    }


/**
 * Get any other users details by deferent parameter
 * like id, name, email etc
 * 
 * @return array
 */
    public static function userBy($key, $value)
    {
       $user =  User::where($key, $value)
                    ->firstOrFail(); 
        return $user; 
    }


/**
 * get any table data 
 * 
 * pass Table name, $where array 
 * 
 * @return array
 * 
 */
   public static function getData($table, $where)
    {
        $query = DB::table($table)
                ->where($where)
                ->get()
                ->toArray();
        return $query; 
    }

/**
 * 
 * check for role
 * 
 * pass role name
 * 
 * @return bool
 */

    public static function hasRole($role, $user_id = null)
     {
        if($user_id == null)
        {
            $user = Auth::user();
        }
        else
        {
            $user = userBy('id', $user_id);
        }

        if ($user->hasRole($role)) { // you can pass an id or slug
            return true;
        }
        else
        {
            return false;
        }
        
     }


 /**
 * 
 * check for permisssion
 * 
 * pass permission slug
 * 
 * @return bool
 */

    public static function hasPermission($per, $user_id = null)
    {
       if($user_id == null)
       {
           $user = Auth::user();
       }
       else
       {
           $user = userBy('id', $user_id);
       }
       if ($user->hasPermission($per)) { // you can pass an id or slug
           return true;
       }
       else
       {
           return false;
       }
       
    }


}
