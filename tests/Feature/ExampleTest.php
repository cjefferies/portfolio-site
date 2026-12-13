<?php

namespace Tests\Feature;

use App\Events\ScoreAssigned;
use App\Events\ScoreboardFlushed;
use App\Events\SpaceshipMoved;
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
        $response->assertSee('Home');
        $response->assertSee('Gallery');
        $response->assertSee('Contact');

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

    public function test_flushing_clears_the_scoreboard_and_ships(): void
    {
        Event::fake([ScoreAssigned::class, ScoreboardFlushed::class, SpaceshipMoved::class]);

        $this->get('/');
        $this->postJson(route('spaceship.move'), ['column' => 4])->assertNoContent();

        $this->post(route('scoreboard.flush'))->assertRedirect('/');

        $this->assertNull(Cache::get('scoreboard'));
        $this->assertNull(Cache::get('spaceships'));
        Event::assertDispatched(ScoreboardFlushed::class);
    }

    public function test_moving_a_spaceship_broadcasts_its_column(): void
    {
        Event::fake([ScoreAssigned::class, SpaceshipMoved::class]);

        $this->get('/');

        $this->postJson(route('spaceship.move'), ['column' => 4])->assertNoContent();

        $ships = Cache::get('spaceships');

        $this->assertCount(1, $ships);
        $this->assertSame(4, $ships[array_key_first($ships)]);

        Event::assertDispatched(SpaceshipMoved::class, function (SpaceshipMoved $event) {
            return $event->column === 4
                && $event->broadcastOn()[0]->name === 'game';
        });
    }
}
