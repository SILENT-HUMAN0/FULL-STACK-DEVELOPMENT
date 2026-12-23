<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Workshop5Test extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_is_scoped_to_the_user(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        Course::create(['name' => 'Laravel Basics', 'duration' => '6 weeks', 'fee' => 5000, 'difficulty' => 'Beginner', 'user_id' => $owner->id]);
        Course::create(['name' => 'Laravel Advanced', 'duration' => '8 weeks', 'fee' => 7000, 'difficulty' => 'Advanced', 'user_id' => $other->id]);

        $response = $this->actingAs($owner)->getJson('/courses/search?search=Laravel');

        $response->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonFragment(['name' => 'Laravel Basics']);
        $response->assertJsonMissing(['name' => 'Laravel Advanced']);
    }

    public function test_course_search_returns_no_matches_as_an_empty_list(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/courses/search?search=not-found');

        $response->assertOk();
        $response->assertExactJson([]);
    }

    public function test_admin_can_search_all_courses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'user']);
        Course::create(['name' => 'Laravel Basics', 'duration' => '6 weeks', 'fee' => 5000, 'difficulty' => 'Beginner', 'user_id' => $owner->id]);

        $response = $this->actingAs($admin)->getJson('/courses/search?search=Laravel');

        $response->assertOk();
        $response->assertJsonCount(1);
    }

    public function test_student_view_does_not_return_students_and_data_endpoint_paginates(): void
    {
        $user = User::factory()->create();
        Student::insert([
            ['name' => 'John One', 'email' => 'john1@example.com', 'phone' => '111', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Jane Two', 'email' => 'jane@example.com', 'phone' => '222', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->actingAs($user)->get('/students')->assertOk()->assertSee('student-table-body');

        $response = $this->actingAs($user)->getJson('/students/data?search=john&page=1');

        $response->assertOk();
        $response->assertJsonPath('current_page', 1);
        $response->assertJsonPath('last_page', 1);
        $response->assertJsonCount(1, 'students');
    }

    public function test_student_index_does_not_query_student_records(): void
    {
        $user = User::factory()->create();
        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->actingAs($user)->get('/students');
        $studentQueries = array_filter(
            DB::getQueryLog(),
            fn (array $query): bool => str_contains(strtolower($query['query']), 'students')
        );
        DB::disableQueryLog();

        $response->assertOk();
        $this->assertSame([], array_values($studentQueries));
    }

    public function test_guest_cannot_access_course_search(): void
    {
        $this->getJson('/courses/search?search=Laravel')
            ->assertUnauthorized();
    }

    public function test_student_search_returns_no_results_payload(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/students/data?search=does-not-exist&page=1');

        $response->assertOk();
        $response->assertJsonCount(0, 'students');
        $response->assertJsonPath('current_page', 1);
        $response->assertJsonPath('last_page', 1);
    }

    public function test_student_pagination_returns_the_last_page(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 15; $i++) {
            Student::create([
                'name' => "Student {$i}",
                'email' => "student{$i}@example.com",
                'phone' => "98000000{$i}",
            ]);
        }

        $response = $this->actingAs($user)->getJson('/students/data?page=2');

        $response->assertOk();
        $response->assertJsonPath('current_page', 2);
        $response->assertJsonPath('last_page', 2);
        $response->assertJsonCount(5, 'students');
    }

    public function test_normal_user_cannot_view_another_users_course(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $course = Course::create([
            'name' => 'Private Laravel',
            'duration' => '6 weeks',
            'fee' => 5000,
            'difficulty' => 'Beginner',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($other)->get("/courses/{$course->id}")
            ->assertForbidden();
    }
}
