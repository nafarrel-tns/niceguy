<?php

namespace Tests\Feature;

use App\Models\FacilityReview;

class ReviewTest extends FundFlowTestCase
{
<<<<<<< HEAD
    private function submit($student, $sector, array $data)
    {
        return $this->actingAs($student)->post("/sektor/{$sector->id}/ulasan", $data);
    }

    public function test_student_creates_pending_review(): void
    {
        $student = $this->makeUser('student');
        $sector = $this->makeSector();
        $this->submit($student, $sector, ['rating' => 4, 'review_comment' => 'Fasilitas cukup baik dan terawat.', 'status' => 'approved'])->assertSessionHasNoErrors();
        $rv = FacilityReview::first();
        $this->assertSame('pending', $rv->status);
        $this->assertSame($student->id, $rv->user_id);
    }

    public function test_rating_is_validated(): void
    {
        $student = $this->makeUser('student');
        $sector = $this->makeSector();
        foreach ([0, 6, 'x', null] as $bad) {
            $this->submit($student, $sector, ['rating' => $bad, 'review_comment' => 'Komentar yang cukup panjang.'])->assertSessionHasErrors('rating');
        }
        $this->assertSame(0, FacilityReview::count());
    }

    public function test_admin_moderates_and_public_sees_approved_only(): void
    {
        $admin = $this->makeUser('admin');
        $student = $this->makeUser('student');
        $sector = $this->makeSector();
        $this->submit($student, $sector, ['rating' => 5, 'review_comment' => 'Ulasan yang akan disetujui admin.']);
        $this->submit($student, $sector, ['rating' => 1, 'review_comment' => 'Ulasan yang akan ditolak admin.']);
        [$a, $b] = FacilityReview::orderBy('id')->get();

        $this->get("/sektor/{$sector->id}")->assertDontSee('akan disetujui admin');

        $this->actingAs($admin)->post("/admin/ulasan/{$a->id}/moderasi", ['decision' => 'approved'])->assertRedirect();
        $this->actingAs($admin)->post("/admin/ulasan/{$b->id}/moderasi", ['decision' => 'rejected'])->assertSessionHasErrors('reason');
        $this->actingAs($admin)->post("/admin/ulasan/{$b->id}/moderasi", ['decision' => 'rejected', 'reason' => 'Tidak sopan'])->assertRedirect();

        $this->get("/sektor/{$sector->id}")->assertSee('akan disetujui admin')->assertDontSee('akan ditolak admin');
    }

    public function test_staff_cannot_submit_review(): void
    {
        $sector = $this->makeSector();
        $this->submit($this->makeUser('campus_staff'), $sector, ['rating' => 5, 'review_comment' => 'Komentar yang cukup panjang.'])->assertForbidden();
=======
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
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    }
}
