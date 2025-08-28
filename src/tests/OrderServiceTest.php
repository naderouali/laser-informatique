<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Services\OrderService;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;

final class OrderServiceTest extends TestCase
{
    private OrderService $service;
    private OrderRepository $mockOrderRepository;
    private ProductRepository $mockProductRepository;

    protected function setUp(): void
    {
        $this->mockOrderRepository = $this->createMock(OrderRepository::class);
        $this->mockProductRepository = $this->createMock(ProductRepository::class);
        $this->service = new OrderService($this->mockOrderRepository, $this->mockProductRepository);
    }

    public function testCreateOrderWithValidProducts(): void
    {
        $productIds = [1, 2];
        $expectedOrderId = 1;
        $expectedTotal = 1500.0;

        $mockProducts = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 500.0],
            ['id' => 2, 'name' => 'Product 2', 'price' => 1000.0]
        ];

        $this->mockProductRepository
            ->expects($this->once())
            ->method('findManyByIds')
            ->with($productIds)
            ->willReturn($mockProducts);

        $this->mockOrderRepository
            ->expects($this->once())
            ->method('create')
            ->with($productIds, $expectedTotal)
            ->willReturn($expectedOrderId);

        $result = $this->service->create($productIds);

        $this->assertEquals([
            'id' => $expectedOrderId,
            'products' => $productIds,
            'total_price' => $expectedTotal
        ], $result);
    }

    public function testCreateOrderRoundsTotalPriceToTwoDecimals(): void
    {
        $productIds = [1];
        $expectedOrderId = 1;
        $expectedTotal = 100.57;

        $mockProducts = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 100.567]
        ];

        $this->mockProductRepository
            ->expects($this->once())
            ->method('findManyByIds')
            ->with($productIds)
            ->willReturn($mockProducts);

        $this->mockOrderRepository
            ->expects($this->once())
            ->method('create')
            ->with($productIds, $expectedTotal)
            ->willReturn($expectedOrderId);

        $result = $this->service->create($productIds);

        $this->assertEquals($expectedTotal, $result['total_price']);
    }

    public function testRejectsEmptyProductsArray(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('products must be a non-empty array of IDs');
        
        $this->service->create([]);
    }

    public function testRejectsNonExistentProducts(): void
    {
        $productIds = [1, 999];
        $foundProducts = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 100.0]
        ];

        $this->mockProductRepository
            ->expects($this->once())
            ->method('findManyByIds')
            ->with($productIds)
            ->willReturn($foundProducts);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('one or more products do not exist');
        
        $this->service->create($productIds);
    }

    public function testRejectsPartiallyExistentProducts(): void
    {
        $productIds = [1, 2, 3];
        $foundProducts = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 100.0],
            ['id' => 3, 'name' => 'Product 3', 'price' => 300.0]
        ];

        $this->mockProductRepository
            ->expects($this->once())
            ->method('findManyByIds')
            ->with($productIds)
            ->willReturn($foundProducts);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('one or more products do not exist');
        
        $this->service->create($productIds);
    }

    public function testListOrdersReturnsRepositoryData(): void
    {
        $expectedOrders = [
            ['id' => 1, 'products' => [1, 2], 'total_price' => 1500.0],
            ['id' => 2, 'products' => [1], 'total_price' => 500.0]
        ];

        $this->mockOrderRepository
            ->expects($this->once())
            ->method('all')
            ->willReturn($expectedOrders);

        $result = $this->service->list();

        $this->assertEquals($expectedOrders, $result);
    }

    public function testCreateOrderWithSingleProduct(): void
    {
        $productIds = [1];
        $expectedOrderId = 1;
        $expectedTotal = 500.0;

        $mockProducts = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 500.0]
        ];

        $this->mockProductRepository
            ->expects($this->once())
            ->method('findManyByIds')
            ->with($productIds)
            ->willReturn($mockProducts);

        $this->mockOrderRepository
            ->expects($this->once())
            ->method('create')
            ->with($productIds, $expectedTotal)
            ->willReturn($expectedOrderId);

        $result = $this->service->create($productIds);

        $this->assertEquals([
            'id' => $expectedOrderId,
            'products' => $productIds,
            'total_price' => $expectedTotal
        ], $result);
    }

    public function testCreateOrderWithMultipleProducts(): void
    {
        $productIds = [1, 2, 3];
        $expectedOrderId = 1;
        $expectedTotal = 600.0;

        $mockProducts = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 100.0],
            ['id' => 2, 'name' => 'Product 2', 'price' => 200.0],
            ['id' => 3, 'name' => 'Product 3', 'price' => 300.0]
        ];

        $this->mockProductRepository
            ->expects($this->once())
            ->method('findManyByIds')
            ->with($productIds)
            ->willReturn($mockProducts);

        $this->mockOrderRepository
            ->expects($this->once())
            ->method('create')
            ->with($productIds, $expectedTotal)
            ->willReturn($expectedOrderId);

        $result = $this->service->create($productIds);

        $this->assertEquals([
            'id' => $expectedOrderId,
            'products' => $productIds,
            'total_price' => $expectedTotal
        ], $result);
    }
}
