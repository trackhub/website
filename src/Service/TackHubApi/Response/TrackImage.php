<?php

declare(strict_types=1);

namespace App\Service\TackHubApi\Response;

class TrackImage
{
    public readonly string $id;
    public readonly string $trackId;
    public readonly string $filepath;
    public readonly Track $track;

    public function __construct(string $id, string $trackId, string $filepath, Track $track)
    {
        $this->id = $id;
        $this->trackId = $trackId;
        $this->filepath = $filepath;
        $this->track = $track;
    }
}
