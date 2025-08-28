<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Services\ProductService;
use App\Repositories\ProductRepository;

final class ProductServiceTest extends TestCase
{
    private ProductService $service;
    private ProductRepository $mockRepository;

    protected function setUp(): void
    {
        $this->mockRepository = $this->createMock(ProductRepository::class);
        $this->service = new ProductService($this->mockRepository);
    }

    public function testCreateProductWithValidData(): void
    {
        $name = 'Laser Cutter Pro X1';
        $price = 2499.99;
        $expectedId = 1;

        $this->mockRepository
            ->expects($this->once())
            ->method('create')
            ->with($name, $price)
            ->willReturn($expectedId);

        $result = $this->service->create($name, $price);

        $this->assertEquals([
            'id' => $expectedId,
            'name' => $name,
            'price' => $price
        ], $result);
    }

    public function testCreateProductRoundsPriceToTwoDecimals(): void
    {
        $name = 'Test Product';
        $price = 100.567;
        $expectedPrice = 100.57;
        $expectedId = 1;

        $this->mockRepository
            ->expects($this->once())
            ->method('create')
            ->with($name, $expectedPrice)
            ->willReturn($expectedId);

        $result = $this->service->create($name, $price);

        $this->assertEquals($expectedPrice, $result['price']);
    }

    public function testRejectsEmptyName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('name is required');
        
        $this->service->create('', 100.0);
    }

    public function testRejectsZeroPrice(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('price must be greater than 0');
        
        $this->service->create('Test Product', 0);
    }

    public function testRejectsNegativePrice(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('price must be greater than 0');
        
        $this->service->create('Test Product', -100.0);
    }

    public function testRejectsInfinitePrice(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('price must be greater than 0');
        
        $this->service->create('Test Product', INF);
    }

    public function testRejectsNaNPrice(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('price must be greater than 0');
        
        $this->service->create('Test Product', NAN);
    }

    public function testListProductsReturnsRepositoryData(): void
    {
        $expectedProducts = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 100.0],
            ['id' => 2, 'name' => 'Product 2', 'price' => 200.0]
        ];

        $this->mockRepository
            ->expects($this->once())
            ->method('all')
            ->willReturn($expectedProducts);

        $result = $this->service->list();

        $this->assertEquals($expectedProducts, $result);
    }
}


