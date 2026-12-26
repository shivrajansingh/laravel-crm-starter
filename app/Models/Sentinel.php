<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Carbon\Carbon; 
class Sentinel extends Model
{
    protected $table = 'sentinel'; 

    public static function getSentinelRecords()
    {
        $query = DB::table('sentinel')
                ->join('users','users.id', '=', 'sentinel.user_id')
                ->select('sentinel.*', 'users.first_name', 'users.last_name')
                ->get()
                ->toArray();
        return $query; 
    }

    /** 
     * Get Cateogry ID in array by frequenct basis
     */

    public function getCatgoryIds($frequency)
    {
        $category = getData('category', ['reminder'=>'1', 'frequency'=>$frequency]);
        $category_ids = array();
        foreach($category as $cat)
        {
            $category_ids[] = $cat->id;  
        }

        return $category_ids; 
    }

    /** 
     * Get Dcuments by Category ids 
     */
    public function getDocumentIds($category_ids)
    {
        $query = DB::table('documents')
                ->where(['reminder_status'=>'on'])
                ->whereIn('category_id', $category_ids)
                ->get()
                ->toArray(); 

        $document_ids = array(); 
        foreach($query as $value)
        {
            $document_ids[] = $value->id;  
        }
        return $document_ids; 
    }

    /**
     * Get Files which is expiry in next 30 days 
     * 
     */
    public function getFiles($document_ids, $frequency)
    {
        $current =  Carbon::today();
        $next_30_day = Carbon::today()->addDays(30);
        $query = DB::table('files')
        ->whereBetween('files.expiry_date', [$current, $next_30_day])
        ->whereIn('document_id', $document_ids)
        ->where(['c.frequency'=>$frequency])
        ->join('documents as d', 'd.id', '=', 'files.document_id')
        ->join('category as c', 'c.id', '=', 'd.category_id')
        ->join('users as u', 'u.id', '=', 'd.user_id')
        ->select('d.user_id','files.issue_date', 'files.expiry_date', 'files.file_name', 'files.url as file_url', 'c.name as type', 'c.id as category_id', 'c.frequency', 'd.subject', 'd.description', 'u.first_name', 'u.last_name', 'u.email')
        ->get()
        ->toArray(); 
        return $query; 
    }


    public function getLastSentDate($where)
    {
        $query = DB::table('sentinel')
                ->where($where)
                ->get();
        $count = $query->count(); 
        if($count == 0)
        {
            return Carbon::today(); 
        }
        else
        {
            $data = $query->toArray();
            return $data[0]->updated_at; 
        }
       
    }

    public function getTodaysReminders()
    {
        $today = Carbon::today(); 
        $where = array('to_be_send'=>$today); 
        $query = DB::table('crondata')
        ->where($where)
        ->get();
        $count = $query->count(); 
        if($count == 0)
        {
            return false;
        }
        else
        {
            return $query->toArray(); 
        }

    }



    /**
     * get file which is expiring in next 30 days 
     * 
     */
    public function getClientFiles()
    {
        $current =  Carbon::today();
        $next_30_day = Carbon::today()->addDays(30);
        $query = DB::table('client_files')
                 ->whereBetween('expiry_date', [$current, $next_30_day])
                 ->where('expiry_date', '!=', null)
                 ->select('id as client_file_id', 'client_id', 'uploaded_by as user_id', 'document_id')
                 ->get()
                 ->toArray(); 

        return $query; 

    }
     


    
    
}
