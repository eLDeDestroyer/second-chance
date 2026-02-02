<?php

namespace App\Helpers;

use App\Exceptions\WithStatusException;
use Exception;

class Response
{
    public static function success($data = null, string $message = "success", int $status = 200)
    {
        return response()->json([
            "success" => true,
            "message" => $message,
            "data" => $data
        ], $status);
    }

    public static function error(Exception $e, string $message = "fails")
    {
        $status = 500; 
        if ($e instanceof WithStatusException) {
            $status = $e->getStatus();
        } else {
            $code = (int) $e->getCode();
            if ($code >= 100 && $code <= 599) {
                $status = $code;
            }
        }

        return response()->json([
            "success" => false,
            "message" => $message,
            "error" => $e->getMessage()
        ], $status);
    }
}
