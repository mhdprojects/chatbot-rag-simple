<?php

namespace App\Service;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;

class JsonFileService{

    public function __construct(){}

    protected function ensureDirectory(string $path): void{
        $dir = dirname($path);
        if ($dir !== '.' && !Storage::disk('dummy')->exists($dir)) {
            Storage::disk('dummy')->makeDirectory($dir);
        }
    }

    public function read(string $path, array $default = []): array{
        if (!Storage::disk('dummy')->exists($path)) {
            if (!empty($default)) {
                $this->write($path, $default);
                return $default;
            }

            return [];
        }

        $raw = Storage::disk('dummy')->get($path);
        $data = json_decode($raw, true);

        return is_array($data) ? $data : [];
    }

    public function write(string $path, array $data): void{
        $this->ensureDirectory($path);

        $json = json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        Storage::disk('dummy')->put($path, $json);
    }

    public function update(string $path, array $newData): array{
        $existing = $this->read($path, []);
        $merged = array_replace_recursive($existing, $newData);
        $this->write($path, $merged);
        return $merged;
    }

    public function set(string $path, string $dotKey, mixed $value): array{
        $data = $this->read($path, []);
        Arr::set($data, $dotKey, $value);
        $this->write($path, $data);
        return $data;
    }
}
