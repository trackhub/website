<?php

declare(strict_types=1);

namespace App\Service\TackHubApi\Response;

class PlaceImage
{
    public readonly string $placeId;
    public readonly string $filepath;
    public readonly ?Place $place;

    public function __construct(string $placeId, string $filepath, ?Place $place = null)
    {
        $this->placeId = $placeId;
        $this->filepath = $filepath;
        $this->place = $place;
    }
}
