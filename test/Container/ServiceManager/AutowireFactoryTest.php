<?php

declare(strict_types=1);

namespace LaminasTest\Di\Container\ServiceManager;

use Laminas\Di\Container\AutowireFactory as GenericAutowireFactory;
use Laminas\Di\Container\ServiceManager\AutowireFactory;
use Laminas\ServiceManager\Factory\AbstractFactoryInterface;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use ReflectionMethod;
use stdClass;

/**
 * AutowireFactory test case.
 */
#[CoversClass(AutowireFactory::class)]
final class AutowireFactoryTest extends TestCase
{
    #[Override]
    protected function setUp(): void
    {
        // The deprecated factory cannot be loaded with laminas-servicemanager 4.x
        if ((new ReflectionMethod(AbstractFactoryInterface::class, 'canCreate'))->hasReturnType()) {
            $this->markTestSkipped('AutowireFactory is not compatible with laminas-servicemanager 4.x');
        }
    }

    public function testInvokeIsPassedToGenericFactory()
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

        $factory = new AutowireFactory($mock);

        $this->assertSame($expected, $factory($container, $className));
    }

    public function testCanCreateIsPassedToGenericFactory()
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

        $factory = new AutowireFactory($mock);

        $this->assertTrue($factory->canCreate($container, $className));
    }
}
