<?php

namespace App\Http\Controllers;

use App\Models\Governorate;
use App\Http\Resources\GovernorateResource;
use OpenApi\Attributes as OA;

class GovernorateController extends Controller
{
    #[OA\Get(
        path: '/governorates',
        summary: 'Get All Governorates',
        description: 'Returns a list of all available governorates in Egypt.',
        tags: ['Locations'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Governorates retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Governorates retrieved successfully.'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'name', type: 'string', example: 'Cairo')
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
        $governorates = Governorate::all();
        return $this->sendResponse(GovernorateResource::collection($governorates)->resolve(), 'Governorates retrieved successfully.');
    }
}
