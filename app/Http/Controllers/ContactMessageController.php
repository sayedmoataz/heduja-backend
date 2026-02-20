<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use OpenApi\Attributes as OA;

class ContactMessageController extends Controller
{
    #[OA\Post(
        path: '/contact-us',
        summary: 'Submit a Contact Us Message',
        description: 'Allows users/guests to submit contact messages. Optionally links the auth token if provided.',
        tags: ['General'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'subject', 'message'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                    new OA\Property(property: 'phone', type: 'string', example: '+201012345678', nullable: true),
                    new OA\Property(property: 'subject', type: 'string', example: 'App Inquiry'),
                    new OA\Property(property: 'message', type: 'string', example: 'I would like to know more about the app.'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Message submitted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Your message has been received.'),
                        new OA\Property(property: 'data', type: 'object', example: []),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation Error'),
        ]
    )]
    public function store(StoreContactMessageRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth('sanctum')->id();

        ContactMessage::create($validated);

        return $this->sendResponse([], 'Your message has been received.');
    }
}
