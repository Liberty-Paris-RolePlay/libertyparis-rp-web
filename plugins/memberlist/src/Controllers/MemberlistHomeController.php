<?php

namespace Azuriom\Plugin\Memberlist\Controllers;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Plugin\Memberlist\Models\Memberlist;
use Azuriom\Plugin\Memberlist\Models\Bans;
use Illuminate\Support\Facades\Auth;

use DB;

class MemberlistHomeController extends Controller
{
    /**
     * Show the home plugin page.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        // prüfe ob eingelogt
        if (!Auth::check()) {
            return redirect()->to('/user/login')->send();
        }

        // var
        $permanent = 0;
        $temporary = 0;

        //Game ID
        $game = game()->id();

        //memberlist
        $memberlist = Memberlist::orderBy('id', 'desc')->paginate(13);

        //count members
        $membercountall = Memberlist::orderBy('id', 'desc')->count();
        
        //count bans
        $membercountbanned = Bans::get()->groupBy('user_id')->count();

        // {{-- Das Copyright darf nicht entfernt werden --}} //
        $copy = trans('memberlist::messages.supported');
        // {{-- Das Copyright darf nicht entfernt werden --}} //

        return view('memberlist::index', ['memberlist' => $memberlist, 'permanent' => $permanent, 'temporary' => $temporary, 'membercountall' => $membercountall, 'membercountbanned' => $membercountbanned, 'game' => $game, 'copy' => $copy]);
    }




    
}
