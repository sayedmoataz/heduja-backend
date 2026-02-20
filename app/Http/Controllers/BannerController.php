<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Http\Resources\BannerResource;
use OpenApi\Attributes as OA;

class BannerController extends Controller
{
    #[OA\Get(
        path: '/banners',
        summary: 'Get Home Banners',
        description: 'Returns a list of active banners for the home screen.',
        tags: ['General'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Banners retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Banners retrieved successfully.'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'image', type: 'string', format: 'uri', example: 'http://127.0.0.1:8000/storage/banners/image.png'),
                                    new OA\Property(property: 'link', type: 'string', format: 'uri', example: 'https://example.com/promo', nullable: true)
                                ]
                            )
                        )
                    ]
                )
            )
        ]
    )]
    public function index()
    {
        $banners = Banner::where('is_active', true)->get();
        return $this->sendResponse(BannerResource::collection($banners)->resolve(), 'Banners retrieved successfully.');
    }
}
