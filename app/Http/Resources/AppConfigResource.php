<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppConfigResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Try to decode JSON, fallback to original string if not valid JSON
        $decodedValue = json_decode($this->value, true);
        $value = (json_last_error() === JSON_ERROR_NONE) ? $decodedValue : $this->value;

        return [
            $this->key => $value
        ];
    }
}
