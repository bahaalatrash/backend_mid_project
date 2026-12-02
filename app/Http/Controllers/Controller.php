<?php

namespace App\Http\Controllers;


abstract class Controller
{
    public function successResponse($data, $message = null, $statusCode = 200)
    {
        return response()->json([

            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    public function errorResponse($message, $statusCode = 400)
    {
        return response()->json([

            'message' => $message,
        ], $statusCode);    
    }

    public function error($message){
        return response()->json([

            'message' => $message,
        ]);
    }
}
