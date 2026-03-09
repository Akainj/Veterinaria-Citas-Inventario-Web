<?php

namespace App\Listeners;

use App\Events\UserRegister;
use App\MailjetClass;
use App\MailTemplate;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserRegisterListener
{
    /**
     * Create the event listener.
     */
    public $mailjet;
    public function __construct(public MailjetClass $mail)
    {
        $this->mailjet = $mail;
    }

    /**
     * Handle the event.
     */
    public function handle(UserRegister $event): void
    {
        $randomToken = bin2hex(random_bytes(40));
       DB::table('tokens_users')->insert([
            'user_id'=>$event->user->id,
            'token'=>hash('sha256',$randomToken),
            'type'=>'confirmar',
            'expired_at'=>Carbon::now()->addDay(1),
        ]);
        $baseURl = env('APP_URL').'/verification?token='.$randomToken;
       $data =  $this->mailjet->from()->to(['Email'=>$event->user->email,'Name'=>$event->user->name])->subject('Confirmar cuenta')->htmlContent(MailTemplate::EmailVerification($baseURl,$event->user))->send();
    }
}
