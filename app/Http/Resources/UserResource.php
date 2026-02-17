<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
