<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'charity_project_id' => $this->charity_project_id,
            'amount' => (float) $this->amount,
            'donation_date' => $this->donation_date?->format('Y-m-d H:i:s'),
            'comment' => $this->comment,
        ];
    }
}
