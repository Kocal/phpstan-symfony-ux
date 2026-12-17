<?php

declare(strict_types=1);

namespace Kocal\PHPStanSymfonyUX\Tests\Extension\LiveComponent\LivePropInitializedExtension\Fixture;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;

#[AsLiveComponent]
final class ValidLiveComponent extends BaseLiveComponent
{
    #[LiveProp]
    public Product $product;

    #[LiveProp(writable: true)]
    public string $query;
}
