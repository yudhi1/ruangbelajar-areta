<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

class QuranReviewerAuthorizationTest extends TestCase
{
    public function test_email_allowlisted_reviewer_is_authorized_case_insensitively(): void
    {
        config(['quran.reviewer_emails' => ['reviewer@example.com']]);
        $user = new User;
        $user->email = 'REVIEWER@example.com';

        $this->assertTrue($user->isQuranContentReviewer());
    }

    public function test_parent_not_on_reviewer_allowlist_is_not_authorized(): void
    {
        config(['quran.reviewer_emails' => ['reviewer@example.com']]);
        $user = new User;
        $user->email = 'parent@example.com';

        $this->assertFalse($user->isQuranContentReviewer());
    }
}
