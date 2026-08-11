<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserUsageModeTest extends TestCase
{
    public function test_partner_and_family_are_treated_as_shared_household_users(): void
    {
        $partnerUser = new User();
        $partnerUser->setAttribute('usage_mode', 'partner');

        $familyUser = new User();
        $familyUser->setAttribute('usage_mode', 'family');

        $individualUser = new User();
        $individualUser->setAttribute('usage_mode', 'individual');

        $this->assertTrue($partnerUser->isPartner());
        $this->assertTrue($partnerUser->isFamily());

        $this->assertTrue($familyUser->isPartner());
        $this->assertTrue($familyUser->isFamily());

        $this->assertFalse($individualUser->isPartner());
        $this->assertFalse($individualUser->isFamily());
    }
}
