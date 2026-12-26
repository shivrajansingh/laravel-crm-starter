<?php

namespace App\Http\Controllers;
use App\Models\Sentinel; 
use Illuminate\Http\Request;
use Input, Session; 
use Carbon\Carbon; 
use App\Models\User;
use App\Notifications\Sentinel as Reminder;
use App\Notifications\ClientSentinel as ClientReminder;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class Cronjob extends Controller
{

	protected $sentinel; 
    public function __construct()
    {
        $this->middleware('web');
        $this->sentinel = new Sentinel();
    }
     public function addCronData($frequency)
    {
        $category_ids = $this->sentinel->getCatgoryIds($frequency); ///getting category ids 
        $document_ids = $this->sentinel->getDocumentIds($category_ids); ///getting document ids 
        $crondata = $this->sentinel->getFiles($document_ids, $frequency); //getting files which expiry date is less than 30 days 
        $i = 0; 
        foreach($crondata as $value)
        {
            $val = json_decode(json_encode($value), true);
            $name = trim($val['first_name'].' '.$val['last_name']);
            unset($val['first_name'], $val['last_name']);
            $val['name'] = $name;
            $type = $val['type'];
            $expiry_date = $val['expiry_date']; 
            $expiring_in_date = $this->expiring_in($expiry_date);
            $val['alert'] = "Dear $name, your $type is going to expire in $expiring_in_date days, Please update your document before $expiry_date."; 
            $val['expiring_in'] = $expiring_in_date;
            $val['next_Send_date'] = $this->getNextDate($frequency, $expiry_date); 
            $val['to_be_send'] = $this->getToBeSendDate($frequency, $expiry_date, $val['user_id'], $val['category_id']);
            $val['category_name'] = $type; 
            $where = array('frequency'=>$val['frequency'], 'expiry_date'=>$val['expiry_date'], 'user_id'=>$val['user_id'], 'category_id'=>$val['category_id'], 'status'=>'not_sent'); 
            $count = countData('crondata', $where);
            if($count == 0)
            {
                $insert = insertData('crondata', $val); 
                $i++; 
            }

        }
        $arr = array('status'=>'success', 'total_data'=>$i, 'cron_type'=>'Add Cron Data', 'frequency'=>$frequency);
        $content = json_encode($arr);
        $add_cronlogs = insertData('cronlogs', ['data'=>$content, 'type'=>"Add Cron Data $frequency"]);
        return response($content)
            ->header('Content-Type', 'application/json'); 
    }

    private function expiring_in($expiry_date)
    {
        $now = Carbon::now();
        $expiry_date = Carbon::parse($expiry_date);
        $expiring_in  = $expiry_date->diffInDays($now);
        return $expiring_in;
    }

    private function getNextDate($frequency, $expiry_date)
    {
        switch ($frequency) {
            case 'daily':
                $date = Carbon::tomorrow(); 
                break;
            
            case 'weekly':
                $date = Carbon::today()->addDays(7); 
                break;

            case 'monthly':
                $date = Carbon::today()->addDays(30); 
                break;
            
            default:
                return null;
                break;
        }
        if($date->lte($expiry_date))
        {
            return $date; 
        }
        else
        {
            return null; 
        }
    }

    /**
     * 
     * This function calculates at which date mail should be sent
     * @param $frequecy, $expiry_date 
     * @return to be sent date or null
     */
    private function getToBeSendDate($frequency, $expiry_date, $user_id, $category_id)
    {
        $where = array('frequency'=>$frequency, 'expiry_date'=>$expiry_date, 'user_id'=>$user_id, 'category_id'=>$category_id); 
        $last_sent_date = $this->sentinel->getLastSentDate($where); 
        $last_sent_date = Carbon::parse($last_sent_date);
        switch ($frequency) {
            case 'daily':
                $date = Carbon::today(); 
                break;
            
            case 'weekly':
                $date = $last_sent_date->addDays(7); 
                break;

            case 'monthly':
                $date = $last_sent_date->addDays(30); 
                break;
            
            case 'oneoff':
                $date = $last_sent_date;
                break;

            default:
                return null;
        }
        if($date->lte($expiry_date))
        {
            return $date; 
        }
        else
        {
            return null; 
        }
    }


    public function sendMail()
    {
       $reminders = $this->sentinel->getTodaysReminders(); 
       if($reminders)
       {
           $i = 0; 
           foreach($reminders as $reminder)
           {
                $data = json_decode(json_encode($reminder), true);
                $user_id = $data['user_id'];
                $user = User::find($user_id);

                if ($user === null) {
                    continue;
                }

                $data['html'] = view('sentinel.reminder_data')->with($data)->render();
                $user->notify(new Reminder($data));
                $this->updateSentinelTable($data);
                $i++;
           }

           $arr = array('status'=> 'success', 'reminder'=> count($reminders), 'reminder_sent'=>$i); 
           $content = json_encode($arr);
       }
       else
       {
           $arr = array('status'=> 'success', 'reminder'=> 0, 'reminder_sent'=>0); 
           $content = json_encode($arr);
       }
     $add_cronlogs = insertData('cronlogs', ['data'=>$content, 'type'=>'SendMail']);
       return response($content)
            ->header('Content-Type', 'application/json'); 

    }


    private function updateSentinelTable($data)
    {
        extract($data);
        $where = array('user_id'=>$user_id, 'frequency'=>$frequency, 'expiry_date'=>$expiry_date, 'category_id'=>$category_id);
        //set crondata table as sent and get next send date
        $crondata = getData('crondata', $where);

        if (empty($crondata)) {
            return false;
        }

        $cron_arr['to_be_send'] = $crondata[0]->next_send_date;
        $frequency = $crondata[0]->frequency;
        $expiry_date = $crondata[0]->expiry_date;
        $cron_arr['next_send_date'] = $this->getNextDate($frequency, $expiry_date);
        $cron_arr['status'] = 'sent';
        updateData('crondata', $where, $cron_arr);

        ///update / insert data in sentinel table
        $count = countData('sentinel', $where);
        if($count == 0)
        {
           $arr =  array('name' => $name,'type' => $type,'alert' => $alert,'alert_repeat' => $frequency,'status' => 'NEW','reminder_times' => '1','user_id' => $user_id,'frequency' => $frequency,'expiry_date' => $expiry_date,'category_id' => $category_id);
            $insert = insertData('sentinel', $arr); 
        }
        else
        {
            $arr =  array('name' => $name,'type' => $type,'alert' => $alert,'alert_repeat' => $frequency,'status' => 'NEW', 'reminder_times' => $count);
            $update = updateData('sentinel', $where, $arr);
        }
        return true; 
    }


    public function addClientCrondata()
    {
        //clear old data before inserting
        \DB::table('client_crondata')->truncate(); 
        $client_files = $this->sentinel->getClientFiles(); 
        $client_files = json_decode(json_encode($client_files), true);
        if(!empty($client_files))
        {
            $i = 0 ; 
            foreach($client_files as $crondata)
            {
                $document_id = $crondata['document_id']; 
                $file_id = $crondata['client_file_id']; 
                $client_id = $crondata['client_id']; 
                $user_id = $crondata['user_id']; 
                $document = getData('client_documents', ['id'=>$document_id]);
                $files = getData('client_files', ['id'=>$file_id]);
                $client_data = getData('form_data', ['id'=>$client_id]);
                $user = User::find($user_id);

                if (empty($document) || empty($files) || empty($client_data) || $user === null) {
                    continue;
                }

                $subject = $document[0]->subject;
                $description = $document[0]->description;
                $file_name = $files[0]->file_name;
                $file_url = $files[0]->url;
                $expiry_date= $files[0]->expiry_date;
                $client_name = $client_data[0]->FirstName.' '.$client_data[0]->LastName;

                $data['name'] = $user->name;
                $data['client_name'] = $client_name;
                $data['expiring_in']= $expiring_in = $this->expiring_in($expiry_date);
                $data['alert'] = "Document for $client_name is expiring in $expiring_in days.";

                $html['subject'] = $subject;
                $html['description'] = $description;
                $html['expiry_date'] = $expiry_date;
                $html['name'] = $client_name;
                $html['file_url'] = $file_url;
                $html['file_name'] = $file_name;
                $data['html'] = view('sentinel.client_reminder')->with($html)->render();
                insertData('client_sentinel', ['name'=>$data['name'], 'client_name'=>$client_name, 'expiring_in'=>$expiring_in, 'alert'=>$data['alert'], 'html'=>$data['html']]);

                //adding to new data 
                $new_data = array_merge($crondata, $data); 
                insertData('client_crondata', $new_data);
                $i++;
            }
            echo $i. ' data added';
        }
    }

    public function sendClientMail()
    {
        $crondata = getData('client_crondata'); 
        $crondata = json_decode(json_encode($crondata), true); 
        if(!empty($crondata))
        {
            $i = 0; 
            foreach($crondata as $value)
            {
                $user_id = $value['user_id']; 
                try{
                    $user = User::findOrFail($user_id);
                    $status = $user->status; 
                    if($status == 'ACTIVE')
                    {
                        $user->notify(new ClientReminder($value));
                    }
                }
                catch(ModelNotFoundException $e)
                {
                    echo "User not found<br>";
                }
                
                
                $i++;
            }
            echo "$i mail  sent"; 
        }
        else
        {
            echo "No Reminder to send"; 
        }
    }






    


}
