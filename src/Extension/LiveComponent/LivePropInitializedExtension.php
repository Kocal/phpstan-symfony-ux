<?php

declare(strict_types=1);

namespace Kocal\PHPStanSymfonyUX\Extension\LiveComponent;

use PHPStan\Reflection\PropertyReflection;
use PHPStan\Rules\Properties\ReadWritePropertiesExtension;
use Symfony\UX\LiveComponent\Attribute\LiveProp;

/**
 * Treats public #[LiveProp] properties as initialized, for `checkUninitializedProperties: true`.
 *
 * Symfony UX assigns them before any component code runs: from the passed props on the initial render,
 * and through the LiveComponentHydrator on every re-render. Non-public props are left out, because the
 * hydrator writes props through the PropertyAccessor, which cannot write a non-public property without a setter.
 */
final class LivePropInitializedExtension implements ReadWritePropertiesExtension
{
    public function isAlwaysRead(PropertyReflection $property, string $propertyName): bool
    {
        return false;
    }

    public function isAlwaysWritten(PropertyReflection $property, string $propertyName): bool
    {
        return false;
    }

    public function isInitialized(PropertyReflection $property, string $propertyName): bool
    {
        if (! $property->isPublic()) {
            return false;
        }

        $reflClass = $property->getDeclaringClass()->getNativeReflection();
        if (! $reflClass->hasProperty($propertyName)) {
            return false;
        }

        return $reflClass->getProperty($propertyName)->getAttributes(LiveProp::class) !== [];
    }
}
