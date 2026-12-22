<?php

namespace Tests\Feature;

use App\Models\LiveGame;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LiveTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_a_class_plays_live_with_a_pin(): void
    {
        $teacher = User::factory()->create();
        $this->actingAs($teacher)->post(route('live.store'), ['subject' => 'geography', 'band' => 'lower', 'count' => 5, 'seconds' => 20])->assertRedirect();
        $game = LiveGame::sole();
        $this->assertMatchesRegularExpression('/^\d{6}$/', $game->pin);
        $this->get(route('live.host', $game))->assertOk()->assertSee(substr($game->pin, 0, 3));
        auth()->logout();

        $this->post(route('live.enter'), ['pin' => '000000', 'nickname' => 'Asha'])->assertSessionHasErrors('pin');
        $this->post(route('live.enter'), ['pin' => $game->pin])->assertSessionHasErrors('nickname');
        $this->post(route('live.enter'), ['pin' => $game->pin, 'nickname' => 'Asha'])->assertRedirect(route('live.play', $game));
        $this->get(route('live.play', $game))->assertOk();
        $this->getJson(route('live.state', $game))->assertJson(['status' => 'lobby', 'playerCount' => 1, 'me' => ['nickname' => 'Asha']]);
        $this->postJson(route('live.next', $game))->assertUnauthorized();

        $this->actingAs($teacher)->postJson(route('live.next', $game))->assertJson(['status' => 'question']);
        auth()->logout();

        $state = $this->getJson(route('live.state', $game))->assertJson(['status' => 'question', 'current' => 0, 'answer' => null])->json();
        $this->assertCount(4, $state['question']['options']);
        $right = Question::find($game->questions[0])->answer;
        $this->travel(5)->seconds();
        $this->postJson(route('live.answer', $game), ['question' => 0, 'choice' => $right])->assertJson(['accepted' => true]);
        $this->postJson(route('live.answer', $game), ['question' => 0, 'choice' => $right])->assertStatus(409);

        // Everyone has answered, so the answer shows by itself.
        $state = $this->getJson(route('live.state', $game))->assertJson(['status' => 'reveal', 'answer' => $right, 'me' => ['correct' => true, 'rank' => 1]])->json();
        $this->assertGreaterThan(500, $state['me']['points']);
        $this->assertLessThan(1000, $state['me']['points']);

        $this->actingAs($teacher)->postJson(route('live.next', $game))->assertJson(['status' => 'question']);
        auth()->logout();
        $this->travel(25)->seconds();
        $this->postJson(route('live.answer', $game), ['question' => 1, 'choice' => 0])->assertStatus(409);
        $this->getJson(route('live.state', $game))->assertJson(['status' => 'reveal', 'me' => ['correct' => false, 'points' => 0]]);

        $this->actingAs($teacher);
        foreach (range(1, 7) as $step) {
            $this->postJson(route('live.next', $game));
        }
        $this->assertSame('finished', $game->fresh()->status);
        $this->getJson(route('live.state', $game))->assertJson(['status' => 'finished', 'players' => [['nickname' => 'Asha']]]);
    }

    public function test_nobody_joins_a_started_game_or_reads_its_state_without_joining(): void
    {
        $teacher = User::factory()->create();
        $this->actingAs($teacher)->post(route('live.store'), ['subject' => 'english', 'band' => 'primary', 'count' => 5, 'seconds' => 10]);
        $game = LiveGame::sole();
        $this->actingAs(User::factory()->create())->get(route('live.host', $game))->assertNotFound();
        $this->postJson(route('live.next', $game))->assertNotFound();
        auth()->logout();

        $this->getJson(route('live.state', $game))->assertForbidden();
        $this->get(route('live.play', $game))->assertRedirect(route('live.join', ['pin' => $game->pin]));

        $this->actingAs($teacher)->postJson(route('live.next', $game));
        auth()->logout();
        $this->post(route('live.enter'), ['pin' => $game->pin, 'nickname' => 'Late'])->assertSessionHasErrors('pin');
    }

    public function test_a_student_with_an_account_joins_with_their_username(): void
    {
        $teacher = User::factory()->create();
        $this->actingAs($teacher)->post(route('live.store'), ['subject' => 'civics', 'band' => 'upper', 'count' => 5, 'seconds' => 15]);
        $game = LiveGame::sole();

        $this->actingAs(User::factory()->create(['username' => 'grace']))->post(route('live.enter'), ['pin' => $game->pin])->assertRedirect(route('live.play', $game));
        $this->getJson(route('live.state', $game))->assertJson(['me' => ['nickname' => 'grace']]);
    }
}
