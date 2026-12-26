<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use jeremykenedy\LaravelRoles\Traits\HasRoleAndPermission;
use DB; 
class User extends Authenticatable
{
    use HasRoleAndPermission;
    use Notifiable;
    use SoftDeletes;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are not mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'activated',
        'token',
        'signup_ip_address',
        'signup_confirmation_ip_address',
        'signup_sm_ip_address',
        'admin_ip_address',
        'updated_ip_address',
        'deleted_ip_address',
        'date_of_birth',
        'gender',
        'phone',
        'home_address',
        'next_of_kin',
        'emergency_contact',
        'start_date',
        'termination_date',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'activated',
        'token',
    ];

    protected $dates = [
        'deleted_at',
    ];

    /**
     * Build Social Relationships.
     *
     * @var array
     */
    public function social()
    {
        return $this->hasMany('App\Models\Social');
    }

    /**
     * User Profile Relationships.
     *
     * @var array
     */
    public function profile()
    {
        return $this->hasOne('App\Models\Profile');
    }

    // User Profile Setup - SHould move these to a trait or interface...

    public function profiles()
    {
        return $this->belongsToMany('App\Models\Profile')->withTimestamps();
    }

    public function hasProfile($name)
    {
        foreach ($this->profiles as $profile) {
            if ($profile->name == $name) {
                return true;
            }
        }

        return false;
    }

    public function assignProfile($profile)
    {
        return $this->profiles()->attach($profile);
    }

    public function removeProfile($profile)
    {
        return $this->profiles()->detach($profile);
    }

    public static function getDocuments($category_id, $user_id)
    {
        $query = DB::table('documents as d')
                ->where(['d.category_id'=>$category_id, 'd.user_id'=>$user_id])
                ->join('category as c', 'c.id', '=', 'd.category_id')
                ->select('subject', 'description', 'created_at', 'updated_at', 'reminder_status', 'c.name as category_name', 'file_id', 'uploaded_by', 'category_id', 'reminder_status', 'user_id', 'd.id')
                ->latest('d.id')
                ->first(); 
        return $query; 
    }

    public static function getFiles($file_ids)
    {
        $query = DB::table('files')
                ->whereIn('id', $file_ids)
                ->select('url', 'file_name', 'id', 'issue_date', 'expiry_date')
                ->get()
                ->toArray(); 
        return $query; 
    }
}
