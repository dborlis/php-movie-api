<?php

class Request
{
    private string $method;
    private string $path;

    public static function fromGlobals(): Request
    {
        $request = new self();
        $request->method = $_SERVER['REQUEST_METHOD'];
        $request->path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        return $request;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getQueryParam(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }
}
