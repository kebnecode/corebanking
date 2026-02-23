<?php

namespace CoreBank\Auth\Http;

class JsonResponse
{
    private mixed $data;
    private int $status;

    public function __construct(mixed $data, int $status = 200)
    {
        $this->data = $data;
        $this->status = $status;
    }

    public function send(): void
    {
        http_response_code($this->status);
        echo json_encode($this->data);
    }
}

