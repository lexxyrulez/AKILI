<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminQuestionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_the_admin_adds_pastes_edits_and_deletes_questions(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        $before = Question::count();

        $this->post(route('admin.questions.store'), ['subject' => 'physics', 'band' => 'lower', 'topic' => 'Forces', 'text' => 'Which unit is used for force?', 'options' => ['Newton', 'Joule', 'Watt', 'Pascal'], 'answer' => 0])->assertSessionHasNoErrors();
        $this->post(route('admin.questions.store'), ['subject' => 'physics', 'band' => 'lower', 'topic' => 'Forces', 'text' => 'Same?', 'options' => ['a', 'a', 'b', 'c'], 'answer' => 0])->assertSessionHasErrors('options.0');
        $this->assertSame($before + 1, Question::count());

        $lines = "history | upper | Independence | Who led Ghana to independence? | Kwame Nkrumah | Jomo Kenyatta | Julius Nyerere | Kenneth Kaunda | A | Ghana became independent in 1957.\n"
            ."biology | lower | Cells | Which organelle releases energy? | Nucleus | Mitochondrion | Vacuole | Ribosome | b\n"
            ."nonsense line\n"
            ."maths | lower | x | y | a | b | c | d | A\n";
        $this->post(route('admin.questions.import'), ['lines' => $lines])->assertSessionHas('status');
        $this->assertSame($before + 3, Question::count());
        $this->assertSame(1, Question::where('text', 'Which organelle releases energy?')->value('answer'));

        $question = Question::where('text', 'Which unit is used for force?')->sole();
        $this->put(route('admin.questions.update', $question), ['subject' => 'physics', 'band' => 'upper', 'topic' => 'Forces', 'text' => 'What is the SI unit of force?', 'options' => ['Joule', 'Newton', 'Watt', 'Pascal'], 'answer' => 1])->assertSessionHasNoErrors();
        $this->assertSame('upper', $question->fresh()->band);
        $this->get(route('admin.questions.index', ['q' => 'SI unit of force']))->assertSee('What is the SI unit of force?');
        $this->delete(route('admin.questions.destroy', $question));
        $this->assertModelMissing($question);

        $this->actingAs(User::factory()->create())->get(route('admin.questions.index'))->assertNotFound();
    }
}
