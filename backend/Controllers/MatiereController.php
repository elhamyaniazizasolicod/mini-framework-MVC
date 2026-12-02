<?php
declare(strict_types=1);

final class MatiereController
{
    public function __construct(private readonly MatiereService $service)
    {
    }

    public function index(): array
    {
        return $this->service->getAll();
    }

    public function show(int $id): array
    {
        return $this->service->get($id);
    }

    /** @param array<string, mixed> $input */
    public function store(array $input): array
    {
        return $this->service->create($input);
    }

    /** @param array<string, mixed> $input */
    public function update(int $id, array $input, bool $partial): array
    {
        return $this->service->update($id, $input, $partial);
    }

    public function destroy(int $id): void
    {
        $this->service->delete($id);
    }
}
