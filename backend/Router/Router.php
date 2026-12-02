<?php
declare(strict_types=1);

final class Router
{
    public function __construct(
        private readonly CoursController $cours,
        private readonly MatiereController $matieres
    ) {
    }

    public function dispatch(string $method, array $query, string $rawBody): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');

        try {
            $resource = $query['resource'] ?? null;
            if (!is_string($resource) || !in_array($resource, ['cours', 'matieres'], true)) {
                throw new OutOfBoundsException('Resource not found.');
            }

            $controller = $resource === 'cours' ? $this->cours : $this->matieres;
            $idParameter = $resource === 'cours' ? 'id_cours' : 'id_matiere';
            $id = $this->parseId($query[$idParameter] ?? $query['id'] ?? null);

            switch ($method) {
                case 'GET':
                    $this->respond(['data' => $id === null
                        ? $controller->index()
                        : $controller->show($id)]);
                    return;
                case 'POST':
                    $this->ensureCollectionRequest($id);
                    $this->respond(['data' => $controller->store($this->decodeBody($rawBody))], 201);
                    return;
                case 'PUT':
                case 'PATCH':
                    if ($id === null) {
                        throw new InvalidArgumentException('An id is required for updates.');
                    }
                    $this->respond([
                        'data' => $controller->update(
                            $id,
                            $this->decodeBody($rawBody),
                            $method === 'PATCH'
                        ),
                    ]);
                    return;
                case 'DELETE':
                    if ($id === null) {
                        throw new InvalidArgumentException('An id is required for deletion.');
                    }
                    $controller->destroy($id);
                    $this->respond(['data' => ['deleted' => true]]);
                    return;
                default:
                    header('Allow: GET, POST, PUT, PATCH, DELETE');
                    $this->respond(['error' => ['message' => 'Method not allowed.']], 405);
            }
        } catch (OutOfBoundsException $exception) {
            $this->respond(['error' => ['message' => $exception->getMessage()]], 404);
        } catch (InvalidArgumentException $exception) {
            $this->respond(['error' => ['message' => $exception->getMessage()]], 400);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $this->respond(
                    ['error' => ['message' => 'Cet enregistrement est encore utilisé et ne peut pas être supprimé.']],
                    409
                );
                return;
            }
            error_log((string) $exception);
            $this->respond(['error' => ['message' => 'An unexpected server error occurred.']], 500);
        } catch (Throwable $exception) {
            error_log((string) $exception);
            $this->respond(['error' => ['message' => 'An unexpected server error occurred.']], 500);
        }
    }

    private function parseId(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $id = filter_var($value, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            throw new InvalidArgumentException('id must be a positive integer.');
        }

        return $id;
    }

    private function ensureCollectionRequest(?int $id): void
    {
        if ($id !== null) {
            throw new InvalidArgumentException('POST must target a collection, not an id.');
        }
    }

    /** @return array<string, mixed> */
    private function decodeBody(string $rawBody): array
    {
        try {
            $decoded = json_decode($rawBody, false, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new InvalidArgumentException('Request body must contain valid JSON.');
        }

        if (!$decoded instanceof stdClass) {
            throw new InvalidArgumentException('Request body must be a JSON object.');
        }

        return get_object_vars($decoded);
    }

    /** @param array<string, mixed> $payload */
    private function respond(array $payload, int $status = 200): void
    {
        http_response_code($status);
        echo json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }
}
