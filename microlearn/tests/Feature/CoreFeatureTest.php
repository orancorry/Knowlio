<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Category;
use App\Models\Quiz;
use App\Models\User;

class CoreFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_access_dashboard()
    {
        $student = User::factory()->create([
            'role' => 'student',
        ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertStatus(200);
    }

    public function test_student_cannot_access_educator_dashboard()
    {
        $student = User::factory()->create([
            'role' => 'student',
        ]);

        $this->actingAs($student)
            ->get(route('educator.dashboard'))
            ->assertStatus(403);
    }

    public function test_user_can_update_profile()
    {
        $user = User::factory()->create([
            'role' => 'student',
        ]);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
                'bio' => 'New bio',
                'favourite_category_id' => null,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'bio' => 'New bio',
        ]);
    }

    public function test_educator_can_create_quiz()
    {
        $educator = User::factory()->create([
            'role' => 'educator',
        ]);

        $category = Category::create([
            'name' => 'PHP',
            'slug' => 'php',
            'description' => 'PHP quizzes',
        ]);

        $this->actingAs($educator)
            ->post(route('educator.quizzes.store'), [
                'title' => 'PHP Basics',
                'description' => 'A beginner PHP quiz.',
                'category_id' => $category->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('quizzes', [
            'title' => 'PHP Basics',
            'description' => 'A beginner PHP quiz.',
            'category_id' => $category->id,
            'created_by' => $educator->id,
        ]);
    }

    public function test_student_can_bookmark_quiz()
    {
        $student = User::factory()->create([
            'role' => 'student',
        ]);

        $educator = User::factory()->create([
            'role' => 'educator',
        ]);

        $quiz = Quiz::create([
            'title' => 'Laravel Basics',
            'description' => 'Intro quiz',
            'created_by' => $educator->id,
        ]);

        $this->actingAs($student)
            ->post(route('quizzes.bookmark', $quiz))
            ->assertRedirect();

        $this->assertDatabaseHas('quiz_bookmarks', [
            'user_id' => $student->id,
            'quiz_id' => $quiz->id,
        ]);
    }
}
