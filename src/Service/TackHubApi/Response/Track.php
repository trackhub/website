<?php

declare(strict_types=1);

namespace App\Service\TackHubApi\Response;

class Track
{
    public readonly string $id;
    public readonly ?string $slug;
    public readonly string $slugOrId;
    public readonly ?string $name;
    public readonly ?string $description;
    public readonly int $type;
    public readonly float $pointNorthEastLat;
    public readonly float $pointSouthWestLat;
    public readonly float $pointNorthEastLng;
    public readonly float $pointSouthWestLng;

    public function __construct(
        string $id,
        ?string $slug,
        string $slugOrId,
        ?string $name,
        ?string $description,
        int $type,
        float $pointNorthEastLat,
        float $pointSouthWestLat,
        float $pointNorthEastLng,
        float $pointSouthWestLng,
    ) {
        $this->id = $id;
        $this->slug = $slug;
        $this->slugOrId = $slugOrId;
        $this->name = $name;
        $this->description = $description;
        $this->type = $type;
        $this->pointNorthEastLat = $pointNorthEastLat;
        $this->pointSouthWestLat = $pointSouthWestLat;
        $this->pointNorthEastLng = $pointNorthEastLng;
        $this->pointSouthWestLng = $pointSouthWestLng;
    }
}
