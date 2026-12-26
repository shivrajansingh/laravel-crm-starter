<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB; 
class Form extends Model
{
	/**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'form_data'; 

    /**
     * The attributes that are not mass assignable.
     *
     * @var array
     */
    protected $guarded = [
        'id',
    ];


    public function getCarerUsers()
    {
    	$query = DB::table('users as u')
    			->join('role_user as ru', 'ru.user_id', '=', 'u.id')
    			->where(['ru.role_id'=>4])
                ->select('u.*')
    			->get()
    			->toArray();
    	return $query; 
    }

    public function getFormData($id = null, $where= null)
    {
        $query = DB::table('form_data as fd')
                ->where('status', '!=', 'DELETED');
                if($id != null)
                {
                   $query = $query->where(['fd.id'=>$id]); 
                }
                if($where != null)
                {
                     $query = $query->where($where); 
                }

        $query = $query->get()->toArray();
        return $query; 
    }

    public function getFiles($file_ids)
    {
        $query = DB::table('files')
                ->whereIn('id', $file_ids)
                ->select('url', 'file_name', 'id')
                ->get()
                ->toArray(); 
        return $query; 
    }

    public static function getDocuments($category_id, $client_id)
    {
        $query = DB::table('client_documents as d')
                ->where(['d.category_id'=>$category_id, 'd.client_id'=>$client_id])
                ->join('client_category as c', 'c.id', '=', 'd.category_id')
                ->select('subject', 'description', 'created_at', 'updated_at', 'reminder_status', 'c.name as category_name', 'file_id', 'uploaded_by', 'category_id', 'reminder_status', 'client_id', 'd.id')
                ->latest('d.id')
                ->first(); 
        return $query; 
    }

     public static function getFiles2($file_ids)
    {
        $query = DB::table('client_files')
                ->whereIn('id', $file_ids)
                ->select('url', 'file_name', 'id', 'issue_date', 'expiry_date')
                ->get()
                ->toArray(); 
        return $query; 
    }


}
