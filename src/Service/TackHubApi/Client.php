<?php

declare(strict_types=1);

namespace App\Service\TackHubApi;

use App\Service\TackHubApi\Response\Place;
use App\Service\TackHubApi\Response\PlaceImage;
use App\Service\TackHubApi\Response\PlaceListResult;
use App\Service\TackHubApi\Response\PlacesResult;
use App\Service\TackHubApi\Response\Track;
use App\Service\TackHubApi\Response\TrackImage;

interface Client
{
    public function getPlace(string $id, ?string $locale = null): Place;

    public function getTrack(string $id, ?string $locale = null): Track;

    /**
     * @return Place[]
     */
    public function listPlacesNearTrack(string $trackId): array;

    /**
     * @return TrackImage[]
     */
    public function latestTrackImages(string $locale, ?int $limit = null, ?int $offset = null): array;

    /**
     * @return PlaceImage[]
     */
    public function latestPlaceImages(string $locale, ?int $limit = null, ?int $offset = null): array;

    public function places(
        ?int $limit = null,
        ?int $offset = null,
        ?string $order = null,
        ?string $locale = null,
    ): PlacesResult;
}
