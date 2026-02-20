<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Http\Resources\FaqResource;
use OpenApi\Attributes as OA;

class FaqController extends Controller
{
    #[OA\Get(
        path: '/faqs',
        summary: 'Get Frequently Asked Questions',
        description: 'Returns a list of all active FAQs.',
        tags: ['General'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'FAQs retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'FAQs retrieved successfully.'),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'question', type: 'string', example: 'How to use this app?'),
                                    new OA\Property(property: 'answer', type: 'string', example: 'Simply register and login...')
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
        $faqs = Faq::where('is_active', true)->get();
        return $this->sendResponse(FaqResource::collection($faqs)->resolve(), 'FAQs retrieved successfully.');
    }
}
