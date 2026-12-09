<?php

namespace Bpjs\Framework\Core;

class FileCacheDriver implements CacheDriver
{
    private string $path;

    public function __construct(string $path)
    {
        $this->path = rtrim($path, '/');

        if (!is_dir($this->path)) {
            mkdir($this->path, 0777, true);
        }
    }

    private function filename(string $key): string
    {
        return $this->path . '/' . md5($key) . '.cache';
    }

    // FileCacheDriver
    public function set(string $key, $value, int $ttl = 60)
    {
        $file = $this->filename($key);
        $tmp  = $file . '.' . uniqid('', true) . '.tmp';

        file_put_contents($tmp, serialize([
            'expired_at' => time() + $ttl,
            'value'      => $value,          // cukup satu kali serialize
        ]), LOCK_EX);

        rename($tmp, $file);                 // atomic, aman dari race condition
    }

    public function get(string $key)
    {
        $file = $this->filename($key);
        $raw = @file_get_contents($file);

        if ($raw === false) {
            return null;
        }

        $data = @unserialize($raw);

        if (!is_array($data) || $data['expired_at'] < time()) {
            @unlink($file);
            return null;
        }

        return $data['value'];
    }

    public function delete(string $key)
    {
        $file = $this->filename($key);

        if (file_exists($file)) {
            unlink($file);
        }
    }

    public function clear()
    {
        foreach (glob($this->path . '/*.cache') as $file) {
            unlink($file);
        }
    }

    public function has(string $key): bool
    {
        return $this->get($key) !== null;
    }
}
