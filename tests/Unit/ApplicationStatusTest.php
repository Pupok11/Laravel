<?php

namespace Tests\Unit;

use App\Enums\ApplicationStatus as Status;
use PHPUnit\Framework\TestCase;

class ApplicationStatusTest extends TestCase
{
    public function test_all_sixteen_transitions(): void
    {
        $allowed = ['New-Assigned', 'Assigned-New', 'Assigned-InProgress', 'InProgress-Completed'];
        foreach (Status::cases() as $from) {
            foreach (Status::cases() as $to) {
                $pair = $from->value.'-'.$to->value;
                $this->assertSame(in_array($pair, $allowed), $from->canTransitionTo($to), $pair);
            }
        }
    }
}
