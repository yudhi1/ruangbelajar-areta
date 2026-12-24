<?php

namespace Tests\Unit;

use App\Services\ChallengeGenerator;
use Tests\TestCase;

class ChallengeGeneratorTest extends TestCase
{
    public function test_every_island_generates_a_complete_quiz_with_valid_options(): void
    {
        $generator = new ChallengeGenerator;

        foreach (config('learning.subjects') as $subject => $subjectData) {
            foreach ($subjectData['topics'] as $topic => $topicData) {
                for ($level = 1; $level <= $topicData['island_count']; $level++) {
                    $questions = $generator->generate($subject, $topic, $level);

                    $this->assertCount(20, $questions, "{$subject}/{$topic}/{$level} should have twenty questions.");
                    $this->assertCount(
                        20,
                        array_unique(array_column($questions, 'prompt')),
                        "{$subject}/{$topic}/{$level} should have distinct questions.",
                    );

                    foreach ($questions as $question) {
                        $this->assertCount(4, $question['options']);
                        $this->assertCount(4, array_unique($question['options']));
                        $this->assertContains($question['answer'], $question['options']);
                    }
                }
            }
        }
    }

    public function test_manual_parent_questions_are_included_in_the_twenty_question_quiz(): void
    {
        $manualQuestion = [
            'prompt' => 'Berapa hasil 2 + 3?',
            'options' => ['5', '4', '6', '7'],
            'answer' => '5',
        ];

        $questions = (new ChallengeGenerator)->generate('matematika', 'penjumlahan', 1, [$manualQuestion]);

        $this->assertCount(20, $questions);
        $this->assertContains($manualQuestion, $questions);
    }

    public function test_every_learning_topic_has_grade_mapped_lesson_metadata(): void
    {
        foreach (config('learning.subjects') as $subject => $subjectData) {
            foreach ($subjectData['topics'] as $topic => $topicData) {
                $curriculum = config("curriculum.subjects.{$subject}.topics.{$topic}");

                $this->assertIsArray($curriculum, "{$subject}/{$topic} must have curriculum metadata.");
                $this->assertNotEmpty($curriculum['grades'] ?? [], "{$subject}/{$topic} must have grade coverage.");
                $this->assertNotEmpty($curriculum['objective'] ?? null, "{$subject}/{$topic} must have an objective.");
                $this->assertNotEmpty($curriculum['lesson'] ?? null, "{$subject}/{$topic} must have a lesson.");
                $this->assertNotEmpty($curriculum['example'] ?? null, "{$subject}/{$topic} must have an example.");

                foreach ($curriculum['grades'] as $grade) {
                    $this->assertContains($grade, range(1, 6), "{$subject}/{$topic} has an invalid grade.");
                }
            }
        }
    }
}
