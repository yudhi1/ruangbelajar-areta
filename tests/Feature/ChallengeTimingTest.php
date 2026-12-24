<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ChallengeTimingTest extends TestCase
{
    use RefreshDatabase;

    public function test_challenge_duration_is_measured_on_the_server_and_returned_with_the_result(): void
    {
        $parent = User::factory()->create();
        $child = Child::create([
            'user_id' => $parent->id,
            'nickname' => 'Nara',
            'avatar' => '🐢',
            'pin_hash' => bcrypt('1234'),
            'grade' => 2,
        ]);
        $startedAt = now()->startOfSecond();
        $this->travelTo($startedAt);

        $this->actingAs($parent)
            ->withSession(['active_child_id' => $child->id])
            ->get('/challenges/matematika/penjumlahan/1')
            ->assertInertia(fn (Assert $page) => $page
                ->where('activeChallenge.startedAt', $startedAt->timestamp));

        $runs = session()->get('challenge_runs');
        $token = array_key_first($runs);
        $run = $runs[$token];
        $answers = array_column($run['questions'], 'answer', 'id');
        $this->travelTo($startedAt->copy()->addSeconds(125));

        $response = $this->post('/challenges/matematika/penjumlahan/1/complete', [
            'challenge_token' => $token,
            'answers' => $answers,
            'duration_seconds' => 1,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('last_result', fn (array $result) => $result['durationSeconds'] === 125);
        $this->assertDatabaseHas('learning_attempts', [
            'child_id' => $child->id,
            'duration_seconds' => 125,
        ]);

        $this->get('/')
            ->assertInertia(fn (Assert $page) => $page
                ->where('recentAttempts.0.durationSeconds', 125)
                ->where('lastResult.durationSeconds', 125));
    }
}
