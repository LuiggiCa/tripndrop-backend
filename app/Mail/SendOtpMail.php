<?php
 
namespace App\Mail;
 
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
 
class SendOtpMail extends Mailable
{
    use Queueable, SerializesModels;
 
    public $otp;
 
    public function __construct($otp)
    {
        $this->otp = $otp;
       // dd($otp);
    }
 
    public function build()
    {
        // dd($this->otp);
           return $this->subject(__('message.otp_formme'))
                    ->view('emails.send_otp')
                    ->with(['otp' => $this->otp]);
    }
}