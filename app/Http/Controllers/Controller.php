<?php

namespace App\Http\Controllers;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    description: 'Heduja API Documentation',
    title: 'Heduja API Documentation',
    contact: new OA\Contact(email: 'sayed@heduja.com'),
    license: new OA\License(
        name: 'Apache 2.0',
        url: 'http://www.apache.org/licenses/LICENSE-2.0.html'
    )
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000/api',
    description: 'Local Development Server'
)]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]

abstract class Controller
{
   public function sendResponse($result, $message, $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $result,
        ], $code);
    }

    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if(!empty($errorMessages)){
            $response['errors'] = $errorMessages;
        }

        return response()->json($response, $code);
    }

    public function sendPaginatedResponse($result, $message, $code = 200)
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        // Handle ResourceCollection (e.g. from Resource::collection($paginator))
        if ($result instanceof \Illuminate\Http\Resources\Json\AnonymousResourceCollection || 
            $result instanceof \Illuminate\Http\Resources\Json\ResourceCollection) {
            
            $paginator = $result->resource;
            $response['data'] = $result->resolve(); // Helper to resolve the data
            
            if ($paginator instanceof \Illuminate\Pagination\LengthAwarePaginator) {
                $response['pagination'] = [
                    'total' => $paginator->total(),
                    'count' => $paginator->count(),
                    'per_page' => $paginator->perPage(),
                    'current_page' => $paginator->currentPage(),
                    'total_pages' => $paginator->lastPage(),
                    'next_page_url' => $paginator->nextPageUrl(),
                    'prev_page_url' => $paginator->previousPageUrl(),
                ];
            }
        } 
        // Handle Paginator directly
        elseif ($result instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator) {
            $response['data'] = $result->items();
            $response['pagination'] = [
                'total' => $result->total(),
                'count' => $result->count(),
                'per_page' => $result->perPage(),
                'current_page' => $result->currentPage(),
                'total_pages' => $result->lastPage(),
                'next_page_url' => $result->nextPageUrl(),
                'prev_page_url' => $result->previousPageUrl(),
            ];
        } else {
            // Fallback for non-paginated results
            $response['data'] = $result;
        }

        return response()->json($response, $code);
    }
}
