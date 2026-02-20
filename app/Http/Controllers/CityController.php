<?php

namespace App\Http\Controllers;

use App\Http\Resources\CityResource;
use App\Models\City;
use OpenApi\Attributes as OA;

class CityController extends Controller
{
    #[OA\Get(
        path: '/governorates/{id}/cities',
        summary: 'Get Cities by Governorate',
        description: 'Returns a list of cities that belong to a specific governorate.',
        tags: ['Locations'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID of the governorate',
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Cities retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Cities retrieved successfully.'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'name', type: 'string', example: 'Nasr City'),
                                    new OA\Property(property: 'governorate_id', type: 'integer', example: 1),
                                ]
                            )
                        ),
                    ]
                )
            ),
        ]
    )]
    public function getByGovernorate($id)
    {
        $cities = City::where('governorate_id', $id)->get();

        return $this->sendResponse(CityResource::collection($cities)->resolve(), 'Cities retrieved successfully.');
    }
}
