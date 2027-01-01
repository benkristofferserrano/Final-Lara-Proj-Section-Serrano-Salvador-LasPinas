<?php

namespace Tests\Feature;

use App\Models\Feedback;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackReplyEditTest extends TestCase
{
    use RefreshDatabase;

    private int $studentNumberSequence = 0;

    private function makeUser(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'student_number' => sprintf(
                '999-%05d',
                ++$this->studentNumberSequence
            ),
        ]);
    }

    private function makeFeedback(User $student): Feedback
    {
        return Feedback::create([
            'user_id' => $student->id,
            'subject' => 'Test feedback',
            'message' => 'Original feedback message.',
            'status' => 'pending',
        ]);
    }

    public function test_student_can_edit_own_feedback(): void
    {
        $student = $this->makeUser('student');
        $feedback = $this->makeFeedback($student);

        $response = $this->actingAs($student)->patch(
            route('student.feedback.update', $feedback),
            [
                'subject' => 'Updated subject',
                'message' => 'Updated feedback message.',
            ]
        );

        $response->assertRedirect(route('student.feedback.index'));

        $this->assertDatabaseHas('feedback', [
            'id' => $feedback->id,
            'subject' => 'Updated subject',
            'message' => 'Updated feedback message.',
        ]);

        $this->assertNotNull($feedback->fresh()->edited_at);
    }

    public function test_student_cannot_edit_another_students_feedback(): void
    {
        $owner = $this->makeUser('student');
        $anotherStudent = $this->makeUser('student');
        $feedback = $this->makeFeedback($owner);

        $this->actingAs($anotherStudent)
            ->get(route('student.feedback.edit', $feedback))
            ->assertForbidden();

        $this->actingAs($anotherStudent)
            ->patch(route('student.feedback.update', $feedback), [
                'subject' => 'Unauthorized change',
                'message' => 'This must not be saved.',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('feedback', [
            'id' => $feedback->id,
            'subject' => 'Test feedback',
            'message' => 'Original feedback message.',
        ]);

        $this->assertNull($feedback->fresh()->edited_at);
    }

    public function test_staff_can_reply_to_student_feedback(): void
    {
        $student = $this->makeUser('student');
        $staff = $this->makeUser('staff');
        $feedback = $this->makeFeedback($student);

        $response = $this->actingAs($staff)->patch(
            route('staff.feedback.reply', $feedback),
            ['reply' => 'Thank you for your feedback.']
        );

        $response->assertRedirect(route('staff.feedback.show', $feedback));

        $this->assertDatabaseHas('feedback', [
            'id' => $feedback->id,
            'reply' => 'Thank you for your feedback.',
            'replied_by' => $staff->id,
        ]);

        $this->assertNotNull($feedback->fresh()->replied_at);
    }

    public function test_admin_can_reply_to_student_feedback(): void
    {
        $student = $this->makeUser('student');
        $admin = $this->makeUser('admin');
        $feedback = $this->makeFeedback($student);

        $response = $this->actingAs($admin)->patch(
            route('admin.feedback.reply', $feedback),
            ['reply' => 'Your concern has been received.']
        );

        $response->assertRedirect(route('admin.feedback.show', $feedback));

        $this->assertDatabaseHas('feedback', [
            'id' => $feedback->id,
            'reply' => 'Your concern has been received.',
            'replied_by' => $admin->id,
        ]);

        $this->assertNotNull($feedback->fresh()->replied_at);
    }

    public function test_student_can_view_staff_reply(): void
    {
        $student = $this->makeUser('student');
        $staff = $this->makeUser('staff');
        $feedback = $this->makeFeedback($student);

        $feedback->update([
            'reply' => 'We will look into your concern.',
            'replied_by' => $staff->id,
            'replied_at' => now(),
        ]);

        $response = $this->actingAs($student)
            ->get(route('student.feedback.index'));

        $response->assertOk()
            ->assertSee('We will look into your concern.')
            ->assertSee($staff->name)
            ->assertSee('Response from BITS');
    }

    public function test_staff_and_admin_can_see_feedback_edit_timestamp(): void
    {
        $student = $this->makeUser('student');
        $feedback = $this->makeFeedback($student);

        $feedback->update([
            'edited_at' => now(),
        ]);

        foreach (['staff', 'admin'] as $role) {
            $viewer = $this->makeUser($role);

            $this->actingAs($viewer)
                ->get(route($role . '.feedback.show', $feedback))
                ->assertOk()
                ->assertSee('Edited');

            $this->actingAs($viewer)
                ->get(route($role . '.feedback.index'))
                ->assertOk()
                ->assertSee('Edited');
        }
    }
}