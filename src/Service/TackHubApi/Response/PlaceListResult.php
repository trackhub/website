<?php

declare(strict_types=1);

namespace App\Service\TackHubApi\Response;

class PlaceListResult
{
    /**
     * @var Place[]
     */
    public readonly array $places;

    public readonly int $status;

    /**
     * @param Place[] $places
     */
    public function __construct(array $places, int $status)
    {
        $this->places = $places;
        $this->status = $status;
    }
}
