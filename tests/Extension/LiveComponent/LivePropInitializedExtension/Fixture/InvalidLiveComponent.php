<?php

declare(strict_types=1);

namespace Kocal\PHPStanSymfonyUX\Tests\Extension\LiveComponent\LivePropInitializedExtension\Fixture;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\TwigComponent\Attribute\ExposeInTemplate;

#[AsLiveComponent]
final class InvalidLiveComponent
{
    public string $notALiveProp;

    #[ExposeInTemplate]
    public string $otherAttribute;

    #[LiveProp]
    private string $privateLiveProp;
}
