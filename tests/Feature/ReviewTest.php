<?php

namespace Tests\Feature;

use App\Models\FacilityReview;

class ReviewTest extends FundFlowTestCase
{
    public function test_student_can_submit_review_as_pending(): void
    {
        $student = $this->makeUser('student');
        $sector = $this->makeSector();

        $this->actingAs($student)->post("/sektor/{$sector->id}/ulasan", [
            'rating' => 4,
            'review_comment' => 'Fasilitas cukup baik dan terawat.',
            'status' => 'approved',
        ])->assertSessionHasNoErrors();

        $review = FacilityReview::firstOrFail();
        $this->assertSame('pending', $review->status);
        $this->assertSame($student->id, $review->user_id);
    }

    public function test_rating_and_comment_are_validated(): void
    {
        $student = $this->makeUser('student');
        $sector = $this->makeSector();

        $this->actingAs($student)->post("/sektor/{$sector->id}/ulasan", [
            'rating' => 8,
            'review_comment' => 'x',
        ])->assertSessionHasErrors(['rating', 'review_comment']);

        $this->assertSame(0, FacilityReview::count());
    }

    public function test_staff_cannot_submit_review(): void
    {
        $sector = $this->makeSector();
        $staff = $this->makeUser('campus_staff');

        $this->actingAs($staff)->post("/sektor/{$sector->id}/ulasan", [
            'rating' => 5,
            'review_comment' => 'Komentar cukup panjang untuk pengujian.',
        ])->assertForbidden();
    }

    public function test_admin_review_page_is_read_only_at_this_stage(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->get('/admin/ulasan')->assertOk();
        $this->actingAs($admin)->post('/admin/ulasan/1/moderasi', [
            'decision' => 'approved',
        ])->assertNotFound();
    }
}
