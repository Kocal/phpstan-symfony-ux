<?php

declare(strict_types=1);

namespace Kocal\PHPStanSymfonyUX\Tests\Extension\LiveComponent\LivePropInitializedExtension\Fixture;

use Symfony\UX\LiveComponent\Attribute\LiveProp;

abstract class BaseLiveComponent
{
    #[LiveProp]
    public string $parentProp;
}
