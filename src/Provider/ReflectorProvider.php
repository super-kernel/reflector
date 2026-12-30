<?php

declare(strict_types=1);

namespace SuperKernel\Reflector\Provider;

use Closure;
use SuperKernel\Attribute\FactoryProvider;
use SuperKernel\Contract\ReflectorInterface;
use SuperKernel\Reflector\Facade\ReflectorFacade;
use SuperKernel\Reflector\Reflector;

/**
 * Creates the reflector, a cache of reflection objects for the process.
 *
 * DI discovers it through #[FactoryProvider], and DI's ContainerProvider calls it directly.
 */
#[FactoryProvider(ReflectorInterface::class)]
final readonly class ReflectorProvider
{
    /**
     * Returns a new reflector and makes it the one that ReflectorFacade calls from then on.
     */
    public function __invoke(): ReflectorInterface
    {
        $reflector = new Reflector();

        Closure::bind(
            static function (ReflectorInterface $reflector): void {
                ReflectorFacade::$reflector = $reflector;
            },
            null,
            ReflectorFacade::class,
        )($reflector);

        return $reflector;
    }
}
