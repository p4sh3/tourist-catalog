<?php

namespace App\Models;

class Destination
{
    public function all(): array
    {
        $file = storage_path('app/destinations.json');

        if (! file_exists($file)) {
            return [];
        }

        $content = json_decode(file_get_contents($file), true);

        return $content['destinations'] ?? [];
    }

    public function find(string $slug): ?array
    {
        foreach ($this->all() as $destination) {
            if (($destination['slug'] ?? null) === $slug) {
                return $destination;
            }
        }

        return null;
    }
}
