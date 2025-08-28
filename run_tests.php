<?php
declare(strict_types=1);

// Simple test runner that doesn't require Composer
require_once __DIR__ . '/src/bootstrap.php';

// Mock PHPUnit TestCase for simple testing
abstract class SimpleTestCase
{
    protected function assertTrue($condition, string $message = ''): void
    {
        if (!$condition) {
            throw new Exception("Assertion failed: " . $message);
        }
        echo "✓ " . $message . "\n";
    }

    protected function expectException(string $exceptionClass): void
    {
        $this->expectedException = $exceptionClass;
    }

    protected function assertInstanceOf(string $expectedClass, $object, string $message = ''): void
    {
        if (!($object instanceof $expectedClass)) {
            throw new Exception("Assertion failed: Expected instance of $expectedClass, got " . get_class($object));
        }
        echo "✓ " . $message . "\n";
    }

    protected $expectedException = null;
}

// Run tests
echo "Running Laser Order Management Tests\n";
echo "====================================\n\n";

$tests = [
    'SmokeTest' => function() {
        echo "Testing PHPUnit runs...\n";
        $test = new class extends SimpleTestCase {
            public function testPhpunitRuns(): void
            {
                $this->assertTrue(true, "PHPUnit runs successfully");
            }
        };
        $test->testPhpunitRuns();
    },
    
    'ProductServiceTest' => function() {
        echo "Testing Product Service...\n";
        $test = new class extends SimpleTestCase {
            public function testRejectsInvalidPrice(): void
            {
                $this->expectException(InvalidArgumentException::class);
                try {
                    (new \App\Services\ProductService())->create('A', 0);
                    throw new Exception("Expected InvalidArgumentException was not thrown");
                } catch (InvalidArgumentException $e) {
                    echo "✓ ProductService correctly rejects invalid price\n";
                }
            }
        };
        $test->testRejectsInvalidPrice();
    },
    
    'OrderServiceTest' => function() {
        echo "Testing Order Service...\n";
        $test = new class extends SimpleTestCase {
            public function testRejectsEmptyProducts(): void
            {
                $this->expectException(InvalidArgumentException::class);
                try {
                    (new \App\Services\OrderService())->create([]);
                    throw new Exception("Expected InvalidArgumentException was not thrown");
                } catch (InvalidArgumentException $e) {
                    echo "✓ OrderService correctly rejects empty products\n";
                }
            }
        };
        $test->testRejectsEmptyProducts();
    }
];

$passed = 0;
$total = count($tests);

foreach ($tests as $testName => $testFunction) {
    try {
        $testFunction();
        $passed++;
    } catch (Exception $e) {
        echo "✗ Test failed: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

echo "Test Results: $passed/$total tests passed\n";
if ($passed === $total) {
    echo "🎉 All tests passed!\n";
} else {
    echo "❌ Some tests failed\n";
}
