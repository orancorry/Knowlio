<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class SocialFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_follow_and_unfollow()
    {
        $studentA = User::factory()->create([
            'role' => 'student',
        ]);

        $studentB = User::factory()->create([
            'role' => 'student',
        ]);

        $this->actingAs($studentA)
            ->post(route('following.follow', $studentB))
            ->assertRedirect();

        $this->assertDatabaseHas('follows', [
            'follower_id' => $studentA->id,
            'followed_id' => $studentB->id,
        ]);

        $this->actingAs($studentA)
            ->delete(route('following.unfollow', $studentB))
            ->assertRedirect();

        $this->assertDatabaseMissing('follows', [
            'follower_id' => $studentA->id,
            'followed_id' => $studentB->id,
        ]);
    }

    public function test_student_cannot_follow_themselves()
    {
        $student = User::factory()->create([
            'role' => 'student',
        ]);

        $this->actingAs($student)
            ->post(route('following.follow', $student))
            ->assertRedirect();

        $this->assertDatabaseMissing('follows', [
            'follower_id' => $student->id,
            'followed_id' => $student->id,
        ]);
    }

    public function test_followed_student_appears_on_leaderboard()
    {
        $studentA = User::factory()->create([
            'role' => 'student',
        ]);

        $studentB = User::factory()->create([
            'role' => 'student',
            'name' => 'Leaderboard User',
        ]);

        $studentA->following()->attach($studentB->id);

        $this->actingAs($studentA)
            ->get(route('following.leaderboard'))
            ->assertStatus(200)
            ->assertSee('Leaderboard User');
    }
}
