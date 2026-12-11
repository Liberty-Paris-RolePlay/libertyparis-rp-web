<?php

namespace Azuriom\Plugin\ContactForm\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Azuriom\Models\Setting;
use Illuminate\Support\Arr;

class SettingsController extends Controller
{
    
    /**
     * Show the home admin page of the plugin.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('contactform::admin.settings.index',[
            'receiver' => setting('contactform.receiver'),
            'login' => setting('contactform.login'),
        ]);
    }
    

    public function save(Request $request)
    {

        $settings = $this->validate($request, [
            'receiver' => ['nullable'],
            'login' => ['nullable'],
        ]);

        if(!empty($request->input('login'))) {
            $settings['login'] = $request->input('login'); 
        }else{
            $settings['login'] = 'off'; 
        }

        //update
        Setting::updateSettings(Arr::prependKeysWith($settings, 'contactform.'));

        return redirect()->route('contactform.admin.settings.index')->with('success', trans('admin.settings.updated'));

    }



}
