<?php

namespace Bpjs\Framework\Core;

use Bpjs\Framework\Helpers\View;

class App
{
    protected array $bindings = [];
    protected array $instances = [];

    public function singleton(string $abstract, callable $concrete): void
    {
        $this->bindings[$abstract] = $concrete;
    }

    public function make(string $abstract)
    {
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }
        if (!isset($this->bindings[$abstract])) {
            throw new \Exception("Service {$abstract} tidak terdaftar.");
        }
        return $this->instances[$abstract] = ($this->bindings[$abstract])($this);
    }

    public function reset(): void
    {
        $this->instances = [];
    }
}
