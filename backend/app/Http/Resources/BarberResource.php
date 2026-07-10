<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BarberResource extends JsonResource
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
            'user_id' => $this->user_id,
            'name' => $this->user?->name,
            'email' => $this->user?->email,
            'photo' => $this->photo ? asset('storage/' . $this->photo) : null,
            'speciality' => $this->speciality,
            'experience' => $this->experience,
            'rating' => $this->rating,
            'status' => $this->status,
        ];
    }
}
