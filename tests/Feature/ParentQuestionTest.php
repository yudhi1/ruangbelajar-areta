<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ParentQuestionTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_can_add_a_question_and_start_a_quiz_in_any_region(): void
    {
        $parent = User::factory()->create();
        $child = Child::create([
            'user_id' => $parent->id,
            'nickname' => 'Nara',
            'avatar' => '🐢',
            'pin_hash' => bcrypt('1234'),
            'grade' => 2,
        ]);
        $question = [
            'subject' => 'matematika',
            'topic' => 'uang',
            'level' => 1,
            'prompt' => 'Berapa rupiah jika menggabungkan dua uang kertas?',
            'options' => ['Rp2.000', 'Rp3.000', 'Rp4.000', 'Rp5.000'],
            'answer' => 'Rp4.000',
        ];

        $this->actingAs($parent)
            ->withSession(['active_child_id' => $child->id])
            ->post('/parent-questions', $question)
            ->assertRedirect('/');

        $this->assertDatabaseHas('parent_questions', [
            'user_id' => $parent->id,
            'subject' => 'matematika',
            'topic' => 'uang',
            'level' => 1,
            'prompt' => $question['prompt'],
        ]);

        $this->get('/challenges/matematika/uang/1')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('activeChallenge.topic', 'uang')
                ->has('activeChallenge.questions', 20));
    }
}
