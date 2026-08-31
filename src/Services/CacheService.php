<?php

namespace DeVy\Modules\Cache\Services;

use DeVy\Core\Services\PathService;

class CacheService
{
    protected string $basePath;

    public function __construct(PathService $paths)
    {
        $this->basePath = $paths->public();
    }

    public function getPagesPath(): string
    {
        return $this->basePath . '/cache/pages';
    }

    public function getMediaPath(): string
    {
        return $this->basePath . '/assets/media';
    }

    public function getModulesPath(): string
    {
        return $this->basePath . '/assets/modules';
    }

    public function list(string $path): array
    {
        if (!is_dir($path)) return [];

        $items = [];

        foreach (scandir($path) as $item) {
            if ($item === '.' || $item === '..') continue;

            $full = $path . '/' . $item;

            $items[] = [
                'name' => $item,
                'path' => $full,
                'type' => is_dir($full) ? 'dir' : 'file'
            ];
        }

        return $items;
    }

    public function delete(string $path): bool
    {
        if (!file_exists($path)) return false;

        if (is_file($path)) {
            return unlink($path);
        }

        return $this->deleteRecursive($path);
    }

    protected function deleteRecursive(string $dir): bool
    {
        foreach (scandir($dir) as $item) {
            if ($item === '.' || $item === '..') continue;

            $full = $dir . '/' . $item;

            if (is_dir($full)) {
                $this->deleteRecursive($full);
            } else {
                unlink($full);
            }
        }

        return rmdir($dir);
    }

    public function clearAll(): void
    {
        $this->delete($this->getPagesPath());
        $this->delete($this->getMediaPath());
        $this->delete($this->getModulesPath());
    }
}