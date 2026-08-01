<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedulemessage;
use Carbon\Carbon;
use App\Models\Schedulecontact;
use App\Models\User;
use App\Models\Device;
use App\Traits\Whatsapp;
use App\Traits\Notifications;
class SendSchedulesMessage extends Command
{
    use Whatsapp;
    
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schedule:send-message';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this command will execute every minute for sending schedule messages';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
       
        $today=Carbon::now();
          $now = Carbon::parse($today)->tz(env('TIME_ZONE','UTC'));

          $schedulemessages=Schedulemessage::whereHas('contacts')->whereHas('device')->whereHas('user')->with('contacts','device','user','template')->where('schedule_at','<=',$now)->where('status','pending')->get();
          
        

          foreach ($schedulemessages as $key => $schedulemessage) {

                try {
                    $schedule=Schedulemessage::where('id',$schedulemessage->id)->with('user','contacts')->first();

                    if (!$schedule) {
                        continue;
                    }

                    $response = $this->sentRequest($schedulemessage);

                    $schedule->status = $response == 200 ? 'delivered' : 'rejected';
                    $schedule->save();
                } catch (\Throwable $e) {
                    report($e);

                    Schedulemessage::where('id',$schedulemessage->id)->update(['status'=>'rejected']);
                }
          }

            return Command::SUCCESS;
    }

    /**
     * Send a scheduled message to all of its recipients and report back
     * an overall status (200 only if every recipient succeeded).
     */
    public function sentRequest($data)
    {
        try {
            if (getUserPlanData('messages_limit',$data->user_id) == false) {
                return 500;
            }

            if (!empty($data->template)) {
                $template = $data->template;

                if (isset($template->body['text'])) {
                    $body = $template->body;
                    $user = $data->user;

                    $reciverContact['name'] = $data->contacts[0]->name;
                    $reciverContact['phone'] = $data->contacts[0]->phone;

                    $text = $this->formatText($template->body['text'],$reciverContact,$user);
                    $body['text'] = $text;
                }
                else {
                    $body = $template->body;
                }

                $type = $template->type;
                $logs['template_id'] = $data->template_id;
            }
            else {
                $user = $data->user;
                $reciverContact['name'] = $data->contacts[0]->name;
                $reciverContact['phone'] = $data->contacts[0]->phone;

                $text = $this->formatText($data->body,$reciverContact,$user);

                $body = array('text'=>$text);
                $type = 'plain-text';
            }

            $device_id = $data->device_id;
            $from = $data->device->phone;
            $status = 200;

            foreach ($data->contacts as $key => $contact) {
                try {
                    if ($type == 'plain-text') {
                        $response = $this->messageSend($body,$device_id,$contact->phone,$type,true);
                    }
                    else {
                        if (isset($body['text'])) {
                            $text = $this->formatText($body['text'],$contact);
                            $body['text'] = $text;
                            $message = $body;
                        }
                        else {
                            $message = $body;
                        }

                        $response = $this->messageSend($message,$device_id,$contact->phone,$type,true);
                    }

                    if (($response['status'] ?? null) == 200) {
                        $logs['user_id'] = $data->user_id;
                        $logs['device_id'] = $device_id;
                        $logs['from'] = $from;
                        $logs['to'] = $contact->phone;
                        $logs['type'] = 'schedule-message';
                        $this->saveLog($logs);
                    }
                    else {
                        $status = 500;
                    }
                } catch (\Throwable $e) {
                    $status = 500;
                }
            }

            return $status;
        } catch (\Throwable $e) {
            report($e);

            return 500;
        }
    }
}
