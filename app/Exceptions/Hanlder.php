<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Validation\ValidationException;

class Hanlder extends Exception
{
    protected function invalidJson($request, ValidationException $exception)
{
    return response()->json([
        'message' => 'Validation error',
        'errors' => $exception->errors(),
    ], $exception->status);
}
}
