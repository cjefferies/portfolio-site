<?php

namespace App\Http\Controllers;

use App\Events\ScoreAssigned;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $player = $request->session()->get('player_id');

        if (! $player) {
            $player = Str::upper(Str::random(4));
            $request->session()->put('player_id', $player);
        }

        $score = random_int(1, 50);
        $scores = Cache::get('scoreboard', []);
        $scores[$player] = $score;
        Cache::forever('scoreboard', $scores);

        broadcast(new ScoreAssigned($player, $score));

        arsort($scores);

        return view('home', [
            'player' => $player,
            'scores' => $scores,
        ]);
    }
}
