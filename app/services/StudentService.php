<?php

namespace Services;

use Core\Env;

class StudentService
{
    protected ApiClient $client;

    public function __construct()
    {
        $this->client = new ApiClient(
            Env::get('API_BASE_URL')
        );
    }

    public function all(): array
    {
        return $this->client->get('/students');
    }

    public function find(int $id): array
    {
        return $this->client->get("/students/{$id}");
    }

    public function create(array $data): array
    {
        return $this->client->post('/students', $data);
    }

    public function update( array $data): array
    {
        return $this->client->put("/students", $data);
    }
    public function delete(array $id): array
    {
        return $this->client->delete("/students" , $id);
    }
}
