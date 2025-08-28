<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Controllers\ProductController;
use App\Controllers\OrderController;
use App\Http\Request;
use App\Services\ProductService;
use App\Services\OrderService;

final class ControllerTest extends TestCase
{
    private ProductService $mockProductService;
    private OrderService $mockOrderService;

    protected function setUp(): void
    {
        $this->mockProductService = $this->createMock(ProductService::class);
        $this->mockOrderService = $this->createMock(OrderService::class);
    }

    public function testProductControllerIndexReturnsServiceData(): void
    {
        $expectedProducts = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 100.0],
            ['id' => 2, 'name' => 'Product 2', 'price' => 200.0]
        ];

        $this->mockProductService
            ->expects($this->once())
            ->method('list')
            ->willReturn($expectedProducts);

        $controller = new ProductController($this->mockProductService);
        
        // Capture output
        ob_start();
        $controller->index();
        $output = ob_get_clean();
        
        $response = json_decode($output, true);
        $this->assertEquals(['data' => $expectedProducts], $response);
    }

    public function testProductControllerStoreWithValidData(): void
    {
        $requestData = ['name' => 'Test Product', 'price' => 150.0];
        $expectedProduct = ['id' => 1, 'name' => 'Test Product', 'price' => 150.0];

        $this->mockProductService
            ->expects($this->once())
            ->method('create')
            ->with('Test Product', 150.0)
            ->willReturn($expectedProduct);

        $request = $this->createMockRequest($requestData);
        $controller = new ProductController($this->mockProductService);
        
        // Capture output
        ob_start();
        $controller->store($request);
        $output = ob_get_clean();
        
        $response = json_decode($output, true);
        $this->assertEquals(['data' => $expectedProduct], $response);
    }

    public function testProductControllerStoreWithValidationError(): void
    {
        $requestData = ['name' => 'Test Product', 'price' => -100];

        $this->mockProductService
            ->expects($this->once())
            ->method('create')
            ->willThrowException(new InvalidArgumentException('price must be greater than 0'));

        $request = $this->createMockRequest($requestData);
        $controller = new ProductController($this->mockProductService);
        
        // Capture output
        ob_start();
        $controller->store($request);
        $output = ob_get_clean();
        
        $response = json_decode($output, true);
        $this->assertEquals('Validation failed', $response['message']);
        $this->assertEquals('price must be greater than 0', $response['errors']['detail']);
    }

    public function testOrderControllerIndexReturnsServiceData(): void
    {
        $expectedOrders = [
            ['id' => 1, 'products' => [1, 2], 'total_price' => 300.0],
            ['id' => 2, 'products' => [1], 'total_price' => 100.0]
        ];

        $this->mockOrderService
            ->expects($this->once())
            ->method('list')
            ->willReturn($expectedOrders);

        $controller = new OrderController($this->mockOrderService);
        
        // Capture output
        ob_start();
        $controller->index();
        $output = ob_get_clean();
        
        $response = json_decode($output, true);
        $this->assertEquals(['data' => $expectedOrders], $response);
    }

    public function testOrderControllerStoreWithValidData(): void
    {
        $requestData = ['products' => [1, 2]];
        $expectedOrder = ['id' => 1, 'products' => [1, 2], 'total_price' => 300.0];

        $this->mockOrderService
            ->expects($this->once())
            ->method('create')
            ->with([1, 2])
            ->willReturn($expectedOrder);

        $request = $this->createMockRequest($requestData);
        $controller = new OrderController($this->mockOrderService);
        
        // Capture output
        ob_start();
        $controller->store($request);
        $output = ob_get_clean();
        
        $response = json_decode($output, true);
        $this->assertEquals(['data' => $expectedOrder], $response);
    }

    public function testOrderControllerStoreWithNonArrayProducts(): void
    {
        $requestData = ['products' => 'not_an_array'];

        $request = $this->createMockRequest($requestData);
        $controller = new OrderController($this->mockOrderService);
        
        // Capture output
        ob_start();
        $controller->store($request);
        $output = ob_get_clean();
        
        $response = json_decode($output, true);
        $this->assertEquals('Validation failed', $response['message']);
        $this->assertEquals('must be an array', $response['errors']['products']);
    }

    public function testOrderControllerStoreWithValidationError(): void
    {
        $requestData = ['products' => [99999]];

        $this->mockOrderService
            ->expects($this->once())
            ->method('create')
            ->willThrowException(new InvalidArgumentException('one or more products do not exist'));

        $request = $this->createMockRequest($requestData);
        $controller = new OrderController($this->mockOrderService);
        
        // Capture output
        ob_start();
        $controller->store($request);
        $output = ob_get_clean();
        
        $response = json_decode($output, true);
        $this->assertEquals('Validation failed', $response['message']);
        $this->assertEquals('one or more products do not exist', $response['errors']['detail']);
    }

    public function testProductControllerStoreWithMissingName(): void
    {
        $requestData = ['price' => 100.0]; // Missing name

        $this->mockProductService
            ->expects($this->once())
            ->method('create')
            ->with('', 100.0) // Empty string for missing name
            ->willThrowException(new InvalidArgumentException('name is required'));

        $request = $this->createMockRequest($requestData);
        $controller = new ProductController($this->mockProductService);
        
        // Capture output
        ob_start();
        $controller->store($request);
        $output = ob_get_clean();
        
        $response = json_decode($output, true);
        $this->assertEquals('Validation failed', $response['message']);
        $this->assertEquals('name is required', $response['errors']['detail']);
    }

    public function testProductControllerStoreWithMissingPrice(): void
    {
        $requestData = ['name' => 'Test Product']; // Missing price

        $this->mockProductService
            ->expects($this->once())
            ->method('create')
            ->with('Test Product', 0.0) // 0 for missing price
            ->willThrowException(new InvalidArgumentException('price must be greater than 0'));

        $request = $this->createMockRequest($requestData);
        $controller = new ProductController($this->mockProductService);
        
        // Capture output
        ob_start();
        $controller->store($request);
        $output = ob_get_clean();
        
        $response = json_decode($output, true);
        $this->assertEquals('Validation failed', $response['message']);
        $this->assertEquals('price must be greater than 0', $response['errors']['detail']);
    }

    private function createMockRequest(array $jsonData): Request
    {
        $request = $this->getMockBuilder(Request::class)
            ->disableOriginalConstructor()
            ->getMock();
        $request->method('json')->willReturn($jsonData);
        return $request;
    }
}
