<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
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
            'booking_code' => $this->booking_code,
            'customer_id' => $this->customer_id,
            'customer_name' => $this->customer?->name,
            'barber_id' => $this->barber_id,
            'barber_name' => $this->barber?->user?->name,
            'barber_speciality' => $this->barber?->speciality,
            'service_id' => $this->service_id,
            'service_name' => $this->service?->name,
            'service_duration' => $this->service?->duration,
            'service_price' => $this->service?->price,
            'booking_date' => $this->booking_date->format('Y-m-d'),
            'booking_time' => substr($this->booking_time, 0, 5),
            'end_time' => substr($this->end_time, 0, 5),
            'status' => $this->status,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
