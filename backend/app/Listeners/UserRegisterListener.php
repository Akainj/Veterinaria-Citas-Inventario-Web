<?php

namespace App\Listeners;

use App\Events\UserRegister;
use App\MailjetClass;
use App\MailTemplate;
use App\Models\Token;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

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
        Token::create([
            'user_id'=>$event->user->id,
            'token'=>hash('sha256',$randomToken),
            'type'=>'reclamar',
            'expired_at'=>Carbon::now()->addDay(2),
        ]);
        $baseURl = env('APP_URL').'/verification?token='.$randomToken;
        $this->mailjet->from()->to(['Email'=>$event->user->email,'Name'=>$event->user->name])->subject('Confirmar cuenta')->htmlContent(MailTemplate::EmailVerification($baseURl,$event->user))->send();
    }
}
