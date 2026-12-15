<?php

declare(strict_types=1);

namespace App\Service\TackHubApi\Response;

class Track
{
    public readonly string $id;
    public readonly string $slugOrId;
    public readonly ?string $name;
    public readonly int $type;

    public function __construct(string $id, string $slugOrId, ?string $name, int $type)
    {
        $this->id = $id;
        $this->slugOrId = $slugOrId;
        $this->name = $name;
        $this->type = $type;
    }
}
