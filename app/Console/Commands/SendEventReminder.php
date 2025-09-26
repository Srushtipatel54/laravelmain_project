<?php

namespace App\Console\Commands;

use App\Http\Controllers\Admin\SmsController;
use App\Jobs\sendEventReminderJob;
use App\Repositories\Entities\Event;
use Berkayk\OneSignal\OneSignalFacade as OneSignal;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendEventReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:sendEventReminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Event Reminder';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $datetime = date('Y-m-d H:i:s');
        $date_time = explode(' ',$datetime);
        $send_reminder = Event::with('createdBy')->where('remind_on',$date_time[0])->where('reminder_send','0')->get();
        //->where('remind_on_time',$date_time[1])

        $job = (new sendEventReminderJob($send_reminder));
        dispatch($job);
    }
}
