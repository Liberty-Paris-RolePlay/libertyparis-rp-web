<?php

namespace Azuriom\Plugin\ContactForm\Controllers;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Models\Setting;
use Azuriom\Models\Server;
use Illuminate\Http\Request;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\Messages\MailMessage;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use Azuriom\Plugin\ContactForm\Mail\SendMail;

use Mail;


class ContactFormController extends Controller
{

    public function __construct()
    {
        $this->copy = trans('contactform::messages.copyright');
        $this->middleware('captcha')->only('register');
    }

    /**
     * Show the issues
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        if(setting('contactform.login') == "on"){
            // prüfe ob eingelogt
            if (!Auth::check()) {
                return redirect()->to('/user/login')->send();
            }
        }
        
        return view('contactform::index', 
        [
            'copy' => $this->copy,
        ]);
    }

    

    /**
    * Store a newly created report.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);

        //maildata
        $mailData = [
            'name' => htmlspecialchars($request->input('name')),
            'from' => htmlspecialchars($request->input('email')),
            'email' => '',
            'subject' => htmlspecialchars($request->input('subject')),
            'message' => htmlspecialchars($request->input('message')),
        ];
        $this->to = setting('contactform.receiver');

        try {
            if ((setting('contactform.receiver')) !== null) {
                Mail::to(setting('contactform.receiver'))->send(new SendMail($mailData));
            }else{
                Mail::to(setting('mail.from.address'))->send(new SendMail($mailData));
            }
            return redirect()->route('contactform.index')->with('success', trans('contactform::messages.reportsuccess')); 
        } catch (Exception $e) {
            return redirect()->route('contactform.index')->with('error', $e->getMessage()); 
        }
    }
}
