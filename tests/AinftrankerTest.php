<?php
/**
 * Tests for AINFTRanker
 */

use PHPUnit\Framework\TestCase;
use Ainftranker\Ainftranker;

class AinftrankerTest extends TestCase {
    private Ainftranker $instance;

    protected function setUp(): void {
        $this->instance = new Ainftranker(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftranker::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
