<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Support\Akili;
use App\Support\Bank\Bank;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BankTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_every_subject_starts_with_at_least_500_good_questions(): void
    {
        $counts = Question::selectRaw('subject, count(*) as total')->groupBy('subject')->pluck('total', 'subject');
        foreach (array_keys(config('akili.subjects')) as $subject) {
            $this->assertGreaterThanOrEqual(500, $counts[$subject] ?? 0, $subject);
        }

        foreach (Question::all() as $question) {
            $this->assertCount(4, array_unique($question->options), $question->text);
            $this->assertContains($question->answer, [0, 1, 2, 3]);
            $this->assertArrayHasKey($question->band, config('akili.bands'));
        }
    }

    public function test_every_level_has_questions_in_its_subjects(): void
    {
        foreach (array_keys(config('akili.bands')) as $band) {
            foreach (array_keys(Akili::subjectsFor($band)) as $subject) {
                $this->assertGreaterThanOrEqual(20, Question::where('subject', $subject)->where('band', $band)->count(), "$subject $band");
            }
        }
    }

    public function test_installing_again_updates_instead_of_copying(): void
    {
        $before = Question::count();
        $question = Question::whereNotNull('key')->first();
        $question->update(['text' => 'changed']);
        $mine = Question::create(['subject' => 'physics', 'band' => 'lower', 'topic' => 'Mine', 'text' => 'Own question?', 'options' => ['a', 'b', 'c', 'd'], 'answer' => 0]);

        Bank::install();

        $this->assertSame($before + 1, Question::count());
        $this->assertNotSame('changed', $question->fresh()->text);
        $this->assertModelExists($mine);
    }

    public function test_the_bank_is_the_same_every_time(): void
    {
        $this->assertSame(array_column(Bank::all('chemistry'), 'options', 'key'), array_column(Bank::all('chemistry'), 'options', 'key'));
    }
}
