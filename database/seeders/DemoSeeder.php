<?php

namespace Database\Seeders;

use App\Models\Attempt;
use App\Models\LiveGame;
use App\Models\Question;
use App\Models\User;
use App\Support\Akili;
use Illuminate\Database\Seeder;

/**
 * Pretend students, games and rankings, to look at the app. Run: php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create(['name' => 'Mwalimu Akili', 'username' => 'admin', 'phone' => '0700000001', 'school' => 'Akili Academy', 'curriculum' => 'necta', 'level' => 'form2', 'avatar' => '🦉', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();

        $students = collect([
            ['Asha Mussa', 'asha', 'Akili Academy', 'necta', 'form2', '🦒'], ['Baraka John', 'baraka', 'Akili Academy', 'necta', 'form2', '🦁'], ['Neema Paul', 'neema', 'Mlimani Secondary', 'necta', 'form2', '🐬'],
            ['Juma Ali', 'juma', 'Mlimani Secondary', 'necta', 'form1', '🚀'], ['Grace Peter', 'grace', 'Kibo International', 'cambridge', 'cam_lower', '🎨'], ['David Mushi', 'david', 'Kibo International', 'ib', 'myp_lower', '⚽'],
        ])->map(fn (array $row) => User::create(['name' => $row[0], 'username' => $row[1], 'school' => $row[2], 'curriculum' => $row[3], 'level' => $row[4], 'avatar' => $row[5], 'password' => 'password']));

        $admin->following()->attach($students->take(3)->pluck('id'));
        $students[0]->following()->attach([$students[1]->id, $students[2]->id]);

        foreach ([Akili::week(), Akili::lastWeek()] as $n => $week) {
            foreach (['mathematics', 'biology', 'english', 'geography'] as $subject) {
                $ids = Akili::weeklyQuestions($subject, 'lower', $week);
                foreach ([$admin, ...$students] as $i => $user) {
                    if (count($ids) < 10) {
                        continue;
                    }
                    $correct = max(3, 10 - (($i * 3 + strlen($subject) + $n) % 7));
                    $this->finished($user, ['subject' => $subject, 'band' => 'lower', 'mode' => 'weekly', 'questions' => $ids, 'ranked' => true, 'week' => $week], $correct, 40000 + $i * 7300 + $n * 1000, $n === 0 ? now()->subHours($i) : now()->subWeek());
                    $blitz = Question::where('subject', $subject)->where('band', 'lower')->inRandomOrder()->limit(30)->pluck('id')->all();
                    $this->finished($user, ['subject' => $subject, 'band' => 'lower', 'mode' => 'blitz', 'questions' => $blitz, 'week' => $week], 8 + ($i * 5) % 14, 60000, $n === 0 ? now()->subHours($i + 1) : now()->subWeek());
                }
            }
        }

        $game = new LiveGame(['subject' => 'geography', 'band' => 'lower', 'questions' => Question::where('subject', 'geography')->where('band', 'lower')->limit(5)->pluck('id')->all(), 'seconds' => 20]);
        $game->host_id = $admin->id;
        $game->save();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function finished(User $user, array $data, int $correct, int $ms, mixed $at): void
    {
        $attempt = $user->attempts()->create($data);
        $count = count($data['questions']);
        $answered = $data['mode'] === 'blitz' ? min($count, $correct + 3) : $count;
        $correct = min($correct, $answered);
        $answers = [];
        foreach (array_slice($data['questions'], 0, $answered) as $i => $id) {
            $answers[] = ['c' => null, 'ok' => $i < $correct, 'ms' => intdiv($ms, max(1, $answered))];
        }
        $score = $data['mode'] === 'blitz' ? $correct * 100 : $correct * 100 + max(0, 50 * $correct - intdiv($ms, 1000));
        $attempt->forceFill(['answers' => $answers, 'answered' => $answered, 'correct' => $correct, 'score' => $score, 'duration_ms' => $ms, 'finished_at' => $at, 'created_at' => $at, 'last_at' => $at])->save();
    }
}
