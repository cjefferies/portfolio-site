<?php

namespace Tests\Feature;

use App\Events\ScoreAssigned;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_the_application_returns_a_successful_response(): void
    {
        Event::fake([ScoreAssigned::class]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Scoreboard');

        Event::assertDispatched(ScoreAssigned::class, function (ScoreAssigned $event) use ($response) {
            $response->assertSee('data-player="'.$event->player.'"', false);
            $response->assertSee('data-score="'.$event->score.'"', false);
            $response->assertSee('you', false);

            return $event->score >= 1
                && $event->score <= 50
                && $event->broadcastOn()[0]->name === 'scoreboard';
        });
    }

    public function test_a_visitor_keeps_a_single_scoreboard_row(): void
    {
        Event::fake([ScoreAssigned::class]);

        $this->get('/');
        $this->get('/');

        $this->assertCount(1, Cache::get('scoreboard'));
    }
}
