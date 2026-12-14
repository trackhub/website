<?php

declare(strict_types=1);

namespace App\Service\TackHubApi;

use App\Service\TackHubApi\Response\Place;

interface Client
{
    public function getPlace(string $id, ?string $locale = null): Place;

    /**
     * @return Place[]
     */
    public function listPlacesNearTrack(string $trackId): array;
}
