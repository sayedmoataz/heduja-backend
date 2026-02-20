<?php

namespace App\Http\Controllers;

use App\Http\Resources\AppConfigResource;
use App\Models\AppConfig;
use OpenApi\Attributes as OA;

class AppConfigController extends Controller
{
    #[OA\Get(
        path: '/app-configs',
        summary: 'Get Global App Configurations',
        description: 'Retrieves all global application configurations (e.g., about us, terms and conditions, social links) in a single API call.',
        tags: ['App Configurations'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Configurations retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Configurations retrieved successfully.'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'about_us', type: 'string', example: '<p>About us HTML content</p>'),
                                new OA\Property(property: 'terms_conditions', type: 'string', example: '<p>Terms HTML content</p>'),
                                new OA\Property(property: 'contact_email', type: 'string', example: 'support@example.com'),
                                new OA\Property(
                                    property: 'social_links',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'platform', type: 'string', example: 'facebook'),
                                            new OA\Property(property: 'icon_url', type: 'string', example: 'https://example.com/icon.png'),
                                            new OA\Property(property: 'link', type: 'string', example: 'https://facebook.com/...'),
                                        ]
                                    )
                                ),
                            ]
                        ),
                    ]
                )
            ),
        ]
    )]
    public function index()
    {
        $configs = AppConfig::all();

        // We use the resource to format each item, then collapse the array of arrays into a single key-value object
        $formattedData = AppConfigResource::collection($configs)->resolve();

        $flattenedData = [];
        foreach ($formattedData as $item) {
            foreach ($item as $key => $value) {
                $flattenedData[$key] = $value;
            }
        }

        return $this->sendResponse($flattenedData, 'Configurations retrieved successfully.');
    }
}
