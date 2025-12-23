<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicCharityProjectDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'status' => $this->status,
            'start_date' => $this->start_date?->format('Y-m-d H:i:s'),
            'total_donations' => (int) round($this->total_donations),
            'full_description' => $this->full_description,
        ];
    }
}
