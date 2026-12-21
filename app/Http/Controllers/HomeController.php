<?php

namespace Azuriom\Http\Controllers;

use Azuriom\Models\Post;
use Azuriom\Models\Server;
use Azuriom\Support\ServerActivity;
use Illuminate\Support\HtmlString;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $posts = Post::published()
            ->with('author')
            ->latest('published_at')
            ->take(5)
            ->get();
        $homeMessage = setting('home_message');

        return view('home', [
            'message' => $homeMessage ? new HtmlString($homeMessage) : null,
            'posts' => $posts,
        ]);
    }

    public function activity(Server $server)
    {
        abort_unless($server->home_display, 404);

        $activity = ServerActivity::snapshot($server);
        if (request()->integer('since') === $activity['end']) {
            unset($activity['points']);
        }

        return response()->json($activity)
            ->header('Cache-Control', 'no-store');
    }
}
