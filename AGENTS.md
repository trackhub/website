# Agents

## GraphQL Schema

Use only one schema definition source during a conversation.
If you need to get the schema, ask the user where the schema is:
1. External file `./../track-hub-api/graph/schema.graphqls`
2. `.env` variable `GRAPHQL_PUBLIC_QUERY_URL`
3. `.env` variable `GRAPHQL_BASE_URL`

## TackHubApi GraphQL Client & DTOs

- `App\Service\TackHubApi\Client` (`HttpClient`) uses `GRAPHQL_BASE_URL` from `.env`.
- Response DTOs live in `src/Service/TackHubApi/Response/` (e.g., `Place`, `PlaceImage`, `Track`, `TrackImage`).
- Pass `$request->getLocale()` for queries accepting `Locale` (`en`, `bg`).
- Use the API-specific Twig functions (`app_place_image_api`, `app_track_image_api`) for API response DTOs rather than the Doctrine entity extensions (`app_place_image`, `app_track_image`).

## Symfony Conventions

- Inject Doctrine repositories directly (and register them in `config/services.yaml` using `@doctrine.orm.default_entity_manager` `getRepository` factory) instead of `$this->getDoctrine()`.
- Use `$request->query->all('param')` for array query parameters instead of `$request->query->get('param')`.

## Testing (PHPUnit 13)

- Run tests with `--no-coverage:
  ```bash
  ./vendor/bin/phpunit -c tests/phpunit/phpunit.xml --no-coverage
  ```
- Use PHPUnit attributes (`#[DataProvider('...')]`) rather than docblock annotations (`@dataProvider`).
