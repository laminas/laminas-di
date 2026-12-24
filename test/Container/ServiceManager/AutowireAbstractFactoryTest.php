<?php

declare(strict_types=1);

namespace LaminasTest\Di\Container\ServiceManager;

use Laminas\Di\Container\AutowireFactory as GenericAutowireFactory;
use Laminas\Di\Container\ServiceManager\AutowireAbstractFactory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use stdClass;

#[CoversClass(AutowireAbstractFactory::class)]
final class AutowireAbstractFactoryTest extends TestCase
{
    public function testInvokeIsPassedToGenericFactory(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $mock      = $this->createMock(GenericAutowireFactory::class);
        $expected  = new stdClass();
        $className = 'AnyClassName';

        // Container must not be called directly
        $container->expects($this->never())->method('has');
        $container->expects($this->never())->method('get');

        $mock->expects($this->once())
            ->method('create')
            ->with($container, $className)
            ->willReturn($expected);

        $factory = new AutowireAbstractFactory($mock);

        $this->assertSame($expected, $factory($container, $className));
    }

    public function testCanCreateIsPassedToGenericFactory(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $mock      = $this->createMock(GenericAutowireFactory::class);
        $className = 'AnyClassName';

        // Container must not be called directly
        $container->expects($this->never())->method('has');
        $container->expects($this->never())->method('get');

        $mock->expects($this->once())
            ->method('canCreate')
            ->with($container, $className)
            ->willReturn(true);

        $factory = new AutowireAbstractFactory($mock);

        $this->assertTrue($factory->canCreate($container, $className));
    }
}
