<?php

namespace Tests\Feature;

use App\Models\Attempt;
use App\Models\Question;
use App\Models\User;
use App\Support\Akili;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PlayTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function student(array $changes = []): User
    {
        return User::factory()->create($changes + ['level' => 'form2']);
    }

    /**
     * Answers a game; $right says which questions to answer correctly.
     *
     * @param  callable(int): bool  $right
     */
    private function play(Attempt $attempt, callable $right, int $msEach = 3000): Attempt
    {
        foreach ($attempt->questions as $i => $id) {
            $this->travel($msEach)->milliseconds();
            $answer = Question::find($id)->answer;
            $this->postJson(route('play.answer', $attempt), ['index' => $i, 'choice' => $right($i) ? $answer : ($answer + 1) % 4])->assertOk();
        }

        return $attempt->fresh();
    }

    public function test_every_page_opens_in_both_languages(): void
    {
        $this->seed(DemoSeeder::class);
        $admin = User::where('username', 'admin')->first();
        $attempt = $admin->attempts()->whereNotNull('finished_at')->where('mode', 'weekly')->first();
        $question = Question::first();

        foreach (['sw', 'en'] as $locale) {
            $this->withSession(['locale' => $locale]);
            $this->get(route('home'))->assertOk();
            $this->get(route('live.join'))->assertOk();
            $this->actingAs($admin);
            foreach ([route('dashboard'), route('play.index'), route('play.subject', 'mathematics'), route('play.subject', ['chemistry', 'band' => 'advanced']), route('play.result', $attempt),
                route('play.duel', $attempt), route('ranks'), route('ranks', ['board' => 'fastest', 'scope' => 'friends', 'week' => 'last']), route('ranks', ['board' => 'blitz', 'subject' => 'english']), route('winners'),
                route('live.create'), route('worksheets.index'), route('worksheets.show', ['subject' => 'kiswahili', 'band' => 'primary', 'count' => 10]), route('friends', ['q' => 'a']),
                route('profiles.show', 'asha'), route('account.edit'), route('admin.index'), route('admin.questions.index', ['subject' => 'physics']), route('admin.questions.edit', $question)] as $url) {
                $this->get($url)->assertOk();
            }
            auth()->logout();
        }
        $this->actingAs($admin)->get(route('winners'))->assertSee('asha');
    }

    public function test_a_classic_game_is_checked_by_the_server(): void
    {
        $user = $this->student();
        $this->actingAs($user)->post(route('play.start'), ['subject' => 'physics', 'band' => 'lower', 'mode' => 'classic', 'count' => 10])->assertRedirect();
        $attempt = Attempt::sole();
        $this->assertCount(10, $attempt->questions);
        $this->assertNull($attempt->week);

        $page = $this->get(route('play.show', $attempt))->assertOk()->getContent();
        $this->assertStringNotContainsString('"answer"', $page);

        $this->postJson(route('play.answer', $attempt), ['index' => 3, 'choice' => 0])->assertStatus(409);
        $first = Question::find($attempt->questions[0]);
        $this->travel(2)->seconds();
        $this->postJson(route('play.answer', $attempt), ['index' => 0, 'choice' => $first->answer])->assertOk()->assertJson(['correct' => true, 'answer' => $first->answer]);
        $this->assertGreaterThan(100, $attempt->fresh()->score);

        $second = Question::find($attempt->questions[1]);
        $this->travel(30)->seconds();
        $this->postJson(route('play.answer', $attempt), ['index' => 1, 'choice' => $second->answer])->assertOk()->assertJson(['correct' => false, 'points' => 0]);

        $this->actingAs($this->student())->get(route('play.show', $attempt))->assertNotFound();
        $this->actingAs($this->student())->postJson(route('play.answer', $attempt), ['index' => 2, 'choice' => 0])->assertNotFound();

        $this->actingAs($user);
        $attempt = $this->play(Attempt::sole()->forceFill(['questions' => array_slice($attempt->questions, 2)]), fn () => true);
        $this->assertNotNull($attempt->fresh()->finished_at);
        $this->get(route('play.result', $attempt))->assertOk()->assertSee('wa.me');
    }

    public function test_only_the_first_weekly_try_counts_and_everyone_gets_the_same_questions(): void
    {
        [$asha, $juma] = [$this->student(['username' => 'asha']), $this->student(['username' => 'juma'])];

        $this->actingAs($asha)->post(route('play.weekly', 'biology'));
        $this->actingAs($asha)->post(route('play.weekly', 'biology'));
        $this->actingAs($juma)->post(route('play.weekly', 'biology'));
        [$first, $second, $third] = Attempt::orderBy('id')->get()->all();

        $this->assertTrue($first->ranked);
        $this->assertSame(Akili::week(), $first->week);
        $this->assertFalse($second->ranked);
        $this->assertSame($first->questions, $third->questions);
        $this->assertCount(10, $first->questions);

        $this->actingAs($asha);
        $this->play($first, fn ($i) => $i < 9, 2000);
        $this->actingAs($juma);
        $this->play($third, fn () => true, 4000);

        $this->actingAs($asha)->get(route('ranks', ['subject' => 'biology']))->assertSeeInOrder(['juma', 'asha']);
        $this->get(route('ranks', ['board' => 'fastest', 'subject' => 'biology']))->assertSeeInOrder(['asha', 'juma']);
        $this->get(route('play.subject', 'biology'))->assertSee(__('Practise it'));
    }

    public function test_beat_the_clock_stops_after_a_minute_and_has_its_own_ranking(): void
    {
        $user = $this->student(['username' => 'neema']);
        $this->actingAs($user)->post(route('play.start'), ['subject' => 'mathematics', 'band' => 'lower', 'mode' => 'blitz']);
        $attempt = Attempt::sole();
        $this->assertSame(Akili::week(), $attempt->week);

        foreach (range(0, 4) as $i) {
            $this->travel(1)->seconds();
            $this->postJson(route('play.answer', $attempt), ['index' => $i, 'choice' => Question::find($attempt->questions[$i])->answer])->assertJson(['correct' => true, 'points' => 100]);
        }
        $this->travel(2)->minutes();
        $this->postJson(route('play.answer', $attempt), ['index' => 5, 'choice' => 0])->assertStatus(409);
        $this->get(route('play.show', $attempt))->assertRedirect(route('play.result', $attempt));
        $this->get(route('play.result', $attempt))->assertOk();
        $this->assertSame(5, $attempt->fresh()->correct);
        $this->assertNotNull($attempt->fresh()->finished_at);

        $this->get(route('ranks', ['board' => 'blitz']))->assertSee('neema');
    }

    public function test_last_weeks_winners_are_announced(): void
    {
        $winner = $this->student(['username' => 'bingwa']);
        $this->travel(-7)->days();
        $attempt = $winner->attempts()->create(['subject' => 'english', 'band' => 'lower', 'mode' => 'weekly', 'questions' => Akili::weeklyQuestions('english', 'lower'), 'ranked' => true, 'week' => Akili::week()]);
        $attempt->forceFill(['answered' => 10, 'correct' => 10, 'score' => 1400, 'duration_ms' => 30000, 'finished_at' => now()])->save();
        $this->travelBack();

        $this->actingAs($this->student())->get(route('winners'))->assertSee('bingwa');
        $this->get(route('dashboard'))->assertSee('bingwa');
        $this->get(route('profiles.show', $winner))->assertSee(__('Winner of the week'));
    }

    public function test_a_friend_takes_the_same_challenge(): void
    {
        [$asha, $juma] = [$this->student(['username' => 'asha']), $this->student(['username' => 'juma'])];
        $this->actingAs($asha)->post(route('play.start'), ['subject' => 'english', 'band' => 'lower', 'mode' => 'classic', 'count' => 10]);
        $original = $this->play(Attempt::sole(), fn ($i) => $i % 2 === 0);

        $this->post(route('play.duel.accept', $original))->assertNotFound();
        $this->actingAs($juma)->get(route('play.duel', $original))->assertOk()->assertSee('asha');
        $this->post(route('play.duel.accept', $original))->assertRedirect();
        $duel = Attempt::where('user_id', $juma->id)->sole();
        $this->assertSame($original->questions, $duel->questions);
        $this->play($duel, fn () => true);
        $this->get(route('play.result', $duel))->assertSeeInOrder(['juma', 'asha']);
        $this->post(route('play.duel.accept', $original))->assertRedirect(route('play.result', $duel));
    }

    public function test_friends_follow_each_other_but_cannot_message(): void
    {
        [$asha, $juma] = [$this->student(['username' => 'asha', 'school' => 'Mlimani']), $this->student(['username' => 'juma', 'school' => 'Mlimani'])];

        $this->actingAs($asha)->get(route('friends'))->assertSee('juma');
        $this->get(route('friends', ['q' => 'ju']))->assertSee('juma');
        $this->post(route('profiles.follow', $juma));
        $this->assertTrue($asha->following()->whereKey($juma->id)->exists());
        $this->post(route('profiles.follow', $asha))->assertNotFound();

        $this->actingAs($juma)->post(route('play.start'), ['subject' => 'civics', 'band' => 'lower', 'mode' => 'classic', 'count' => 10]);
        $this->play(Attempt::sole(), fn () => true);
        $this->actingAs($asha)->get(route('dashboard'))->assertSee('juma');

        foreach (app('router')->getRoutes() as $route) {
            $this->assertDoesNotMatchRegularExpression('/messag|chat|inbox/i', $route->uri());
        }
    }

    public function test_worksheets_print_with_answers_and_can_be_made_again(): void
    {
        $this->actingAs($this->student());
        $first = $this->get(route('worksheets.show', ['subject' => 'geography', 'band' => 'lower', 'count' => 20, 'seed' => 42, 'title' => 'Form 2 B']))->assertOk()->assertSee('Form 2 B')->getContent();
        $again = $this->get(route('worksheets.show', ['subject' => 'geography', 'band' => 'lower', 'count' => 20, 'seed' => 42, 'title' => 'Form 2 B']))->getContent();
        $this->assertSame($first, $again);
        $this->assertSame(40, substr_count($first, '<li'));
        $this->get(route('worksheets.show', ['subject' => 'geography', 'band' => 'lower', 'count' => 500]))->assertSessionHasErrors('count');
    }
}
