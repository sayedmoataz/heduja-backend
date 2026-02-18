<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;


#[OA\Schema(
    schema: 'UserResource',
    title: 'User Resource',
    properties: [
        new OA\Property(property: 'id',    type: 'integer', example: 1),
        new OA\Property(property: 'name',  type: 'string',  example: 'Sayed Moataz'),
        new OA\Property(property: 'email', type: 'string',  format: 'email', example: 'sayed@heduja.com'),
        new OA\Property(property: 'image', type: 'string',  example: 'uploads/profiles/default.png'),
    ]
)]

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $imagePath = $this->image ?? 'uploads/profiles/default.png';

        return [
            'id' => $this->id,
            'full_name' => $this->name,
            'user_email' => $this->email,
            'image' => asset($imagePath),
            'member_since' => $this->created_at->format('Y-m-d'),
        ];
    }
}
