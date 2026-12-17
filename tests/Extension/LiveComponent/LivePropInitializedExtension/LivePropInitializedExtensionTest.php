<?php

declare(strict_types=1);

namespace Kocal\PHPStanSymfonyUX\Tests\Extension\LiveComponent\LivePropInitializedExtension;

use Kocal\PHPStanSymfonyUX\Extension\LiveComponent\LivePropInitializedExtension;
use Kocal\PHPStanSymfonyUX\Tests\Extension\LiveComponent\LivePropInitializedExtension\Fixture\InvalidLiveComponent;
use Kocal\PHPStanSymfonyUX\Tests\Extension\LiveComponent\LivePropInitializedExtension\Fixture\ValidLiveComponent;
use PHPStan\Testing\PHPStanTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class LivePropInitializedExtensionTest extends PHPStanTestCase
{
    /**
     * @return iterable<string, array{class-string, string, bool}>
     */
    public static function provideProperties(): iterable
    {
        yield 'public #[LiveProp]' => [ValidLiveComponent::class, 'product', true];
        yield 'public #[LiveProp] with arguments' => [ValidLiveComponent::class, 'query', true];
        yield 'public #[LiveProp] declared in a parent class' => [ValidLiveComponent::class, 'parentProp', true];
        yield 'public property without attributes' => [InvalidLiveComponent::class, 'notALiveProp', false];
        yield 'public property with another attribute' => [InvalidLiveComponent::class, 'otherAttribute', false];
        yield 'private #[LiveProp]' => [InvalidLiveComponent::class, 'privateLiveProp', false];
    }

    /**
     * @param class-string $className
     */
    #[DataProvider('provideProperties')]
    public function testIsInitialized(string $className, string $propertyName, bool $expected): void
    {
        $property = $this->createReflectionProvider()->getClass($className)->getNativeProperty($propertyName);
        $extension = new LivePropInitializedExtension();

        self::assertSame($expected, $extension->isInitialized($property, $propertyName));
        self::assertFalse($extension->isAlwaysRead($property, $propertyName));
        self::assertFalse($extension->isAlwaysWritten($property, $propertyName));
    }
}
