<?php

namespace App\Http\Controllers;

use App\Events\ScoreAssigned;
use App\Events\ScoreboardFlushed;
use App\Events\SpaceshipMoved;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SpaceshipAttackController extends Controller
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

        $ships = Cache::get('spaceships', []);
        $ships[$player] ??= 1;

        return view('home', [
            'player' => $player,
            'scores' => $scores,
            'ships' => $ships,
        ]);
    }

    public function move(Request $request): Response
    {
        $player = $request->session()->get('player_id');

        abort_unless($player, 403);

        $column = $request->validate([
            'column' => ['required', 'integer', 'between:1,25'],
        ])['column'];

        $ships = Cache::get('spaceships', []);
        $ships[$player] = $column;
        Cache::forever('spaceships', $ships);

        broadcast(new SpaceshipMoved($player, $column));

        return response()->noContent();
    }

    public function flush(): RedirectResponse
    {
        Cache::forget('scoreboard');
        Cache::forget('spaceships');

        broadcast(new ScoreboardFlushed);

        return redirect('/');
    }
}
