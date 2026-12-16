<?php

declare(strict_types=1);

namespace App\Service\TackHubApi;

use App\Service\TackHubApi\Response\Place;
use App\Service\TackHubApi\Response\PlaceImage;
use App\Service\TackHubApi\Response\PlaceListResult;
use App\Service\TackHubApi\Response\PlacesResult;
use App\Service\TackHubApi\Response\Track;
use App\Service\TackHubApi\Response\TrackImage;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Client\ClientInterface;
use RuntimeException;

class HttpClient implements Client
{
    private ClientInterface $client;

    public function __construct(string $url)
    {
        $this->client = new \GuzzleHttp\Client([
            'base_uri' => $url,
        ]);
    }

    public function getPlace(string $id, ?string $locale = null): Place
    {
        $data = $this->sendGraphqlQuery(
            <<<'GRAPHQL'
                query GetPlace($idOrSlug: String!, $locale: Locale) {
                  place(idOrSlug: $idOrSlug, locale: $locale) {
                    id
                    slugOrId
                    slug
                    type
                    name
                    description
                    icon
                    lat
                    lng
                    attraction
                    createdAt
                    images {
                        placeId
                        filepath
                    }
                  }
                }
                GRAPHQL,
            [
                'idOrSlug' => $id,
                'locale' => $locale,
            ],
            'getPlace'
        );

        $place = $data['place'] ?? null;
        if (!is_array($place)) {
            throw new RuntimeException('GraphQL getPlace response did not contain data.place.');
        }

        return $this->hydratePlace($place);
    }

    public function getTrack(string $id, ?string $locale = null): Track
    {
        $data = $this->sendGraphqlQuery(
            <<<'GRAPHQL'
                query GetTrack($idOrSlug: String!, $locale: Locale) {
                  track(idOrSlug: $idOrSlug, locale: $locale) {
                    id
                    slug
                    slugOrId
                    name
                    description
                    type
                    pointNorthEastLat
                    pointSouthWestLat
                    pointNorthEastLng
                    pointSouthWestLng
                  }
                }
                GRAPHQL,
            [
                'idOrSlug' => $id,
                'locale' => $locale,
            ],
            'getTrack'
        );

        $track = $data['track'] ?? null;
        if (!is_array($track)) {
            throw new RuntimeException('GraphQL getTrack response did not contain data.track.');
        }

        return new Track(
            (string) ($track['id'] ?? ''),
            $track['slug'] ?? null,
            (string) ($track['slugOrId'] ?? ''),
            $track['name'],
            $track['description'],
            (int) ($track['type'] ?? 0),
            $track['pointNorthEastLat'],
            $track['pointSouthWestLat'],
            $track['pointNorthEastLng'],
            $track['pointSouthWestLng'],
        );
    }

    /**
     * @return Place[]
     */
    public function listPlacesNearTrack(string $trackId): array
    {
        $data = $this->sendGraphqlQuery(
            <<<'GRAPHQL'
                query ListPlacesNearTrack($trackId: String!) {
                  listPlacesNearTrack(trackId: $trackId) {
                    id
                    slugOrId
                    slug
                    type
                    name
                    description
                    icon
                    lat
                    lng
                    attraction
                    createdAt
                    images {
                        placeId
                        filepath
                    }
                  }
                }
                GRAPHQL,
            ['trackId' => $trackId],
            'listPlacesNearTrack'
        );

        $places = $data['listPlacesNearTrack'] ?? null;
        if (!is_array($places)) {
            throw new RuntimeException('GraphQL listPlacesNearTrack response did not contain data.listPlacesNearTrack.');
        }

        return array_map(
            fn (array $place): Place => $this->hydratePlace($place),
            $places
        );
    }

    /**
     * @return TrackImage[]
     */
    public function latestTrackImages(string $locale, ?int $limit = null, ?int $offset = null): array
    {
        $data = $this->sendGraphqlQuery(
            <<<'GRAPHQL'
                query LatestTrackImages($limit: Int, $offset: Int, $locale: Locale!) {
                  latestTrackImages(limit: $limit, offset: $offset, locale: $locale) {
                    id
                    trackId
                    filepath
                    track {
                      id
                      slug
                      slugOrId
                      name
                      description
                      type
                      pointNorthEastLat
                      pointSouthWestLat
                      pointNorthEastLng
                      pointSouthWestLng
                    }
                  }
                }
                GRAPHQL,
            [
                'limit' => $limit,
                'offset' => $offset,
                'locale' => $locale,
            ],
            'latestTrackImages'
        );

        $images = $data['latestTrackImages'] ?? null;
        if (!is_array($images)) {
            throw new RuntimeException('GraphQL latestTrackImages response did not contain data.latestTrackImages.');
        }

        return array_map(
            fn (array $image): TrackImage => new TrackImage(
                (string) $image['id'],
                $image['trackId'],
                $image['filepath'],
                new Track(
                    $image['track']['id'],
                    $image['track']['slug'] ?? null,
                    $image['track']['slugOrId'],
                    $image['track']['name'] ?? null,
                    $image['track']['description'] ?? null,
                    (int) $image['track']['type'],
                    $image['track']['pointNorthEastLat'],
                    $image['track']['pointSouthWestLat'],
                    $image['track']['pointNorthEastLng'],
                    $image['track']['pointSouthWestLng'],
                ),
            ),
            $images
        );
    }

    /**
     * @return PlaceImage[]
     */
    public function latestPlaceImages(string $locale, ?int $limit = null, ?int $offset = null): array
    {
        $data = $this->sendGraphqlQuery(
            <<<'GRAPHQL'
                query LatestPlaceImages($limit: Int, $offset: Int, $locale: Locale!) {
                  latestPlaceImages(limit: $limit, offset: $offset, locale: $locale) {
                    id
                    placeId
                    filepath
                    place {
                      id
                      slugOrId
                      slug
                      name
                      icon
                      lat
                      lng
                      attraction
                      type
                      description
                      createdAt
                    }
                  }
                }
                GRAPHQL,
            [
                'limit' => $limit,
                'offset' => $offset,
                'locale' => $locale,
            ],
            'latestPlaceImages'
        );

        $images = $data['latestPlaceImages'] ?? null;
        if (!is_array($images)) {
            throw new RuntimeException('GraphQL latestPlaceImages response did not contain data.latestPlaceImages.');
        }

        return array_map(
            fn (array $image): PlaceImage => new PlaceImage(
                $image['placeId'],
                $image['filepath'],
                $this->hydratePlace($image['place']),
            ),
            $images
        );
    }

    public function places(
        ?int $limit = null,
        ?int $offset = null,
        ?string $order = null,
        ?string $locale = null,
    ): PlacesResult {
        $data = $this->sendGraphqlQuery(
            <<<'GRAPHQL'
                query Places($limit: Int, $offset: Int, $order: PlaceOrder, $locale: Locale) {
                  places(limit: $limit, offset: $offset, order: $order, locale: $locale) {
                    totalItems
                    places {
                      id
                      slugOrId
                      slug
                      type
                      name
                      description
                      icon
                      lat
                      lng
                      attraction
                      createdAt
                      images {
                        placeId
                        filepath
                      }
                    }
                  }
                }
                GRAPHQL,
            [
                'limit' => $limit,
                'offset' => $offset,
                'order' => $order,
                'locale' => $locale,
            ],
            'places'
        );

        $result = $data['places'] ?? null;
        if (!is_array($result) || !is_array($result['places'] ?? null)) {
            throw new RuntimeException('GraphQL places response did not contain data.places.places.');
        }

        $places = array_map(
            fn (array $place): Place => $this->hydratePlace($place),
            $result['places']
        );

        return new PlacesResult($places, (int) ($result['totalItems'] ?? 0));
    }

    private function sendGraphqlQuery(string $query, array $variables, string $operation): array
    {
        $body = json_encode([
            'query' => $query,
            'variables' => $variables,
        ], JSON_THROW_ON_ERROR);

        $response = $this->client->sendRequest(
            new Request(
                'POST',
                '/query',
                [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                $body
            )
        );

        $payload = json_decode(
            (string) $response->getBody(),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!empty($payload['errors'])) {
            throw new RuntimeException(sprintf('GraphQL %s request failed: %s', $operation, json_encode($payload['errors'])));
        }

        return $payload['data'] ?? [];
    }

    private function hydratePlace(array $place): Place
    {
        $images = [];
        foreach ($place['images'] ?? [] as $image) {
            $images[] = new PlaceImage(
                $image['placeId'],
                $image['filepath'],
            );
        }

        return new Place(
            $place['id'],
            $place['slugOrId'],
            $place['slug'],
            $place['name'],
            $place['icon'] ?? '',
            (float) $place['lat'],
            (float) $place['lng'],
            $place['attraction'],
            $place['type'],
            $place['description'],
            $images,
            (string) ($place['createdAt'] ?? ''),
        );
    }
}
