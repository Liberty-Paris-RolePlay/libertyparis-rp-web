<?php

namespace Azuriom\Plugin\ContactForm\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Azuriom\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;


class HomeController extends Controller
{

    /**
     * Show the home admin page of the plugin.
     *
     * @return \Illuminate\Http\Response
     */
    public function home()
    {

        $response = Http::get('https://market.azuriom.com/api/updates?modern=true');
        $response = $response->object()->plugins;

        foreach($response as $key=>$value){
            if($value->author->name == "RiekMedia"){
                $plugins[$key] = $value;
                $plugins[$key]->name = $value->name;
                $plugins[$key]->downloads = $value->downloads;
                $plugins[$key]->likes = $value->likes;
                if($value->premium == 1){
                    $plugins[$key]->price = $value->price;
                }else{
                    $plugins[$key]->price = 'free';
                } 
            }
        }

        return view('contactform::admin.home.home', ['plugins' => $plugins]);
    }

}
