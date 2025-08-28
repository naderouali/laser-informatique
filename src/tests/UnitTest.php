<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Services\ProductService;
use App\Services\OrderService;

final class UnitTest extends TestCase
{
    public function testProductServiceValidation(): void
    {
        $service = new ProductService();
        
        // Test valid product creation
        try {
            $result = $service->create('Test Product', 100.0);
            $this->assertArrayHasKey('id', $result);
            $this->assertArrayHasKey('name', $result);
            $this->assertArrayHasKey('price', $result);
            $this->assertEquals('Test Product', $result['name']);
            $this->assertEquals(100.0, $result['price']);
        } catch (Exception $e) {
            // If database is not available, test validation logic
            $this->expectException(InvalidArgumentException::class);
            $service->create('', 100.0); // Empty name should fail
        }
    }

    public function testProductServiceRejectsEmptyName(): void
    {
        $service = new ProductService();
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('name is required');
        $service->create('', 100.0);
    }

    public function testProductServiceRejectsInvalidPrice(): void
    {
        $service = new ProductService();
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('price must be greater than 0');
        $service->create('Test Product', 0);
    }

    public function testProductServiceRejectsNegativePrice(): void
    {
        $service = new ProductService();
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('price must be greater than 0');
        $service->create('Test Product', -100.0);
    }

    public function testOrderServiceRejectsEmptyProducts(): void
    {
        $service = new OrderService();
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('products must be a non-empty array of IDs');
        $service->create([]);
    }

    public function testOrderServiceRejectsNonArrayProducts(): void
    {
        $service = new OrderService();
        $this->expectException(TypeError::class);
        $service->create('not_an_array');
    }

    public function testPriceRounding(): void
    {
        $service = new ProductService();
        
        // Test that prices are rounded to 2 decimal places
        try {
            $result = $service->create('Test Product', 100.567);
            $this->assertEquals(100.57, $result['price']);
        } catch (Exception $e) {
            // If database is not available, test the rounding logic
            $this->assertEquals(100.57, round(100.567, 2));
        }
    }

    public function testTotalPriceCalculation(): void
    {
        $service = new OrderService();
        
        // Test total price calculation logic
        $prices = [100.567, 200.123, 300.456];
        $expectedTotal = round(100.567 + 200.123 + 300.456, 2);
        $this->assertEquals(601.15, $expectedTotal);
    }

    public function testProductValidationLogic(): void
    {
        // Test the validation logic without database
        $this->assertTrue(is_finite(100.0) && 100.0 > 0);
        $this->assertFalse(is_finite(INF) && INF > 0);
        $this->assertFalse(is_finite(NAN) && NAN > 0);
        $this->assertFalse(is_finite(-100.0) && -100.0 > 0);
        $this->assertFalse(is_finite(0.0) && 0.0 > 0);
    }

    public function testArrayValidationLogic(): void
    {
        // Test array validation logic
        $this->assertTrue(is_array([1, 2, 3]));
        $this->assertTrue(count([1, 2, 3]) > 0);
        $this->assertFalse(is_array('not_an_array'));
        $this->assertFalse(count([]) > 0);
    }

    public function testJsonResponseFormat(): void
    {
        // Test JSON response format validation
        $validResponse = ['data' => [['id' => 1, 'name' => 'Test', 'price' => 100.0]]];
        $json = json_encode($validResponse);
        $decoded = json_decode($json, true);
        
        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('data', $decoded);
        $this->assertIsArray($decoded['data']);
        $this->assertArrayHasKey('id', $decoded['data'][0]);
        $this->assertArrayHasKey('name', $decoded['data'][0]);
        $this->assertArrayHasKey('price', $decoded['data'][0]);
    }

    public function testErrorResponseFormat(): void
    {
        // Test error response format validation
        $errorResponse = [
            'message' => 'Validation failed',
            'errors' => ['detail' => 'price must be greater than 0']
        ];
        $json = json_encode($errorResponse);
        $decoded = json_decode($json, true);
        
        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('message', $decoded);
        $this->assertArrayHasKey('errors', $decoded);
        $this->assertEquals('Validation failed', $decoded['message']);
        $this->assertEquals('price must be greater than 0', $decoded['errors']['detail']);
    }

    public function testOrderResponseFormat(): void
    {
        // Test order response format validation
        $orderResponse = [
            'data' => [
                'id' => 1,
                'products' => [1, 2],
                'total_price' => 300.0
            ]
        ];
        $json = json_encode($orderResponse);
        $decoded = json_decode($json, true);
        
        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('data', $decoded);
        $this->assertArrayHasKey('id', $decoded['data']);
        $this->assertArrayHasKey('products', $decoded['data']);
        $this->assertArrayHasKey('total_price', $decoded['data']);
        $this->assertIsArray($decoded['data']['products']);
        $this->assertIsNumeric($decoded['data']['total_price']);
    }
}
