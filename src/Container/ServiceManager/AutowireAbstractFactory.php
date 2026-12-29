<?php

declare(strict_types=1);

namespace Laminas\Di\Container\ServiceManager;

use Laminas\Di\Container\AutowireFactory as GenericAutowireFactory;
use Laminas\ServiceManager\Factory\AbstractFactoryInterface;
use Override;
use Psr\Container\ContainerInterface;

/**
 * Abstract factory that creates instances with autowiring
 *
 * Compatible with laminas-servicemanager 3.x and 4.x.
 */
final class AutowireAbstractFactory implements AbstractFactoryInterface
{
    private readonly GenericAutowireFactory $factory;

    public function __construct(?GenericAutowireFactory $factory = null)
    {
        $this->factory = $factory ?? new GenericAutowireFactory();
    }

    /**
     * @param string $requestedName
     */
    #[Override]
    public function canCreate(ContainerInterface $container, $requestedName): bool
    {
        return $this->factory->canCreate($container, $requestedName);
    }

    /**
     * @psalm-suppress RedundantCastGivenDocblockType
     * @param string $requestedName
     */
    #[Override]
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): object
    {
        return $this->factory->create($container, (string) $requestedName, $options);
    }
}
