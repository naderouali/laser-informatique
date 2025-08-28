<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ApiIntegrationTest extends TestCase
{
    private string $baseUrl = 'http://localhost/laser-order-management/src/public';

    protected function setUp(): void
    {
        // Ensure we have a clean state for each test
        $this->cleanupTestData();
    }

    protected function tearDown(): void
    {
        // Clean up test data after each test
        $this->cleanupTestData();
    }

    private function cleanupTestData(): void
    {
        // This would ideally clean up test data from the database
        // For now, we'll rely on the tests being independent
    }

    public function testHealthCheckEndpoint(): void
    {
        $response = $this->makeRequest('GET', '/');
        
        $this->assertEquals(200, $response['status']);
        $this->assertEquals(['status' => 'ok'], $response['data']);
    }

    public function testGetProductsReturnsEmptyArrayInitially(): void
    {
        $response = $this->makeRequest('GET', '/api/products');
        
        $this->assertEquals(200, $response['status']);
        $this->assertArrayHasKey('data', $response['data']);
        $this->assertIsArray($response['data']['data']);
        $this->assertEmpty($response['data']['data']);
    }

    public function testCreateProductWithValidData(): void
    {
        $productData = [
            'name' => 'Test Laser Cutter',
            'price' => 1999.99
        ];

        $response = $this->makeRequest('POST', '/api/products', $productData);
        
        $this->assertEquals(201, $response['status']);
        $this->assertArrayHasKey('data', $response['data']);
        $this->assertArrayHasKey('id', $response['data']['data']);
        $this->assertEquals($productData['name'], $response['data']['data']['name']);
        $this->assertEquals($productData['price'], $response['data']['data']['price']);
    }

    public function testCreateProductWithInvalidPrice(): void
    {
        $productData = [
            'name' => 'Test Product',
            'price' => -100
        ];

        $response = $this->makeRequest('POST', '/api/products', $productData);
        
        $this->assertEquals(422, $response['status']);
        $this->assertArrayHasKey('message', $response['data']);
        $this->assertEquals('Validation failed', $response['data']['message']);
    }

    public function testCreateProductWithEmptyName(): void
    {
        $productData = [
            'name' => '',
            'price' => 100
        ];

        $response = $this->makeRequest('POST', '/api/products', $productData);
        
        $this->assertEquals(422, $response['status']);
        $this->assertArrayHasKey('message', $response['data']);
        $this->assertEquals('Validation failed', $response['data']['message']);
    }

    public function testGetOrdersReturnsEmptyArrayInitially(): void
    {
        $response = $this->makeRequest('GET', '/api/orders');
        
        $this->assertEquals(200, $response['status']);
        $this->assertArrayHasKey('data', $response['data']);
        $this->assertIsArray($response['data']['data']);
        $this->assertEmpty($response['data']['data']);
    }

    public function testCreateOrderWithValidProducts(): void
    {
        // First create a product
        $productData = [
            'name' => 'Test Product for Order',
            'price' => 500.0
        ];
        
        $productResponse = $this->makeRequest('POST', '/api/products', $productData);
        $productId = $productResponse['data']['data']['id'];

        // Then create an order with that product
        $orderData = [
            'products' => [$productId]
        ];

        $response = $this->makeRequest('POST', '/api/orders', $orderData);
        
        $this->assertEquals(201, $response['status']);
        $this->assertArrayHasKey('data', $response['data']);
        $this->assertArrayHasKey('id', $response['data']['data']);
        $this->assertEquals([$productId], $response['data']['data']['products']);
        $this->assertEquals(500.0, $response['data']['data']['total_price']);
    }

    public function testCreateOrderWithMultipleProducts(): void
    {
        // Create two products
        $product1Data = ['name' => 'Product 1', 'price' => 300.0];
        $product2Data = ['name' => 'Product 2', 'price' => 700.0];
        
        $product1Response = $this->makeRequest('POST', '/api/products', $product1Data);
        $product2Response = $this->makeRequest('POST', '/api/products', $product2Data);
        
        $product1Id = $product1Response['data']['data']['id'];
        $product2Id = $product2Response['data']['data']['id'];

        // Create order with both products
        $orderData = [
            'products' => [$product1Id, $product2Id]
        ];

        $response = $this->makeRequest('POST', '/api/orders', $orderData);
        
        $this->assertEquals(201, $response['status']);
        $this->assertEquals([$product1Id, $product2Id], $response['data']['data']['products']);
        $this->assertEquals(1000.0, $response['data']['data']['total_price']);
    }

    public function testCreateOrderWithEmptyProductsArray(): void
    {
        $orderData = [
            'products' => []
        ];

        $response = $this->makeRequest('POST', '/api/orders', $orderData);
        
        $this->assertEquals(422, $response['status']);
        $this->assertArrayHasKey('message', $response['data']);
        $this->assertEquals('Validation failed', $response['data']['message']);
    }

    public function testCreateOrderWithNonExistentProduct(): void
    {
        $orderData = [
            'products' => [99999]
        ];

        $response = $this->makeRequest('POST', '/api/orders', $orderData);
        
        $this->assertEquals(422, $response['status']);
        $this->assertArrayHasKey('message', $response['data']);
        $this->assertEquals('Validation failed', $response['data']['message']);
    }

    public function testGetProductsAfterCreation(): void
    {
        // Create a product
        $productData = [
            'name' => 'Test Product for List',
            'price' => 750.0
        ];
        
        $this->makeRequest('POST', '/api/products', $productData);

        // Get all products
        $response = $this->makeRequest('GET', '/api/products');
        
        $this->assertEquals(200, $response['status']);
        $this->assertArrayHasKey('data', $response['data']);
        $this->assertIsArray($response['data']['data']);
        $this->assertNotEmpty($response['data']['data']);
        
        // Verify the product is in the list
        $found = false;
        foreach ($response['data']['data'] as $product) {
            if ($product['name'] === $productData['name'] && $product['price'] == $productData['price']) {
                $found = true;
                break;
            }
        }
        $this->assertTrue($found, 'Created product should be in the list');
    }

    public function testGetOrdersAfterCreation(): void
    {
        // Create a product first
        $productData = ['name' => 'Test Product', 'price' => 400.0];
        $productResponse = $this->makeRequest('POST', '/api/products', $productData);
        $productId = $productResponse['data']['data']['id'];

        // Create an order
        $orderData = ['products' => [$productId]];
        $this->makeRequest('POST', '/api/orders', $orderData);

        // Get all orders
        $response = $this->makeRequest('GET', '/api/orders');
        
        $this->assertEquals(200, $response['status']);
        $this->assertArrayHasKey('data', $response['data']);
        $this->assertIsArray($response['data']['data']);
        $this->assertNotEmpty($response['data']['data']);
        
        // Verify the order is in the list
        $found = false;
        foreach ($response['data']['data'] as $order) {
            if (in_array($productId, $order['products']) && $order['total_price'] == 400.0) {
                $found = true;
                break;
            }
        }
        $this->assertTrue($found, 'Created order should be in the list');
    }

    private function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        $url = $this->baseUrl . $endpoint;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
        
        if (!empty($data)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response === false) {
            throw new RuntimeException('cURL request failed');
        }
        
        $responseData = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Invalid JSON response: ' . json_last_error_msg());
        }
        
        return [
            'status' => $httpCode,
            'data' => $responseData
        ];
    }
}
