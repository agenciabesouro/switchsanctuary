<?php
/**
 * Tests for switchsanctuary
 */

use PHPUnit\Framework\TestCase;
use Switchsanctuary\Switchsanctuary;

class SwitchsanctuaryTest extends TestCase {
    private Switchsanctuary $instance;

    protected function setUp(): void {
        $this->instance = new Switchsanctuary(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Switchsanctuary::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
