<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'order_code' => $this->orderCode,
            'status'=> $this->status,
            'shipping_address' => $this->shipping_address,
            'total_price' => $this->totalPrice,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
