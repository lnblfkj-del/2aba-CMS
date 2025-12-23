<?php

declare(strict_types=1);

namespace app;

abstract class BaseController
{
    protected function success(mixed $data = null, string $message = 'success', int $code = 0): array
    {
        return [
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ];
    }

    protected function fail(string $message, int $code = 1, mixed $data = null): array
    {
        return [
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ];
    }
}
