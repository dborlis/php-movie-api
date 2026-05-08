<?php

class Response
{
    private array $data;
    private ?int $code;

    public function __construct(array $data, ?int $code = null)
    {
        $this->data = $data;
        if (!is_null($code)) {
            $this->code = $code;
        } else {
            $this->code = null;
        }
    }

    public function send(): void
    {
        header('Content-Type: application/json');
        if (!is_null($this->code)) {
            http_response_code($this->code);
        }
        echo json_encode($this->data);
    }

    public static function fromArray(array $array, ?int $code = null): self
    {
        return new self($array, $code);
    }
}
