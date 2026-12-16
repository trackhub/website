<?php

declare(strict_types=1);

namespace App\Service\TackHubApi\Response;

class PlacesResult
{
    /**
     * @var Place[]
     */
    public readonly array $places;

    public readonly int $totalItems;

    /**
     * @param Place[] $places
     */
    public function __construct(array $places, int $totalItems)
    {
        $this->places = $places;
        $this->totalItems = $totalItems;
    }
}
