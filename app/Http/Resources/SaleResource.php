<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'customer_name' => $this->customer_name,
            'subtotal' => (float) $this->subtotal,
            'tax' => (float) $this->tax,
            'total' => (float) $this->total,
            'paid_amount' => $this->paid_amount !== null ? (float) $this->paid_amount : null,
            'change' => $this->paid_amount !== null ? max(0, (float) $this->paid_amount - (float) $this->total) : null,
            'payment_method' => $this->payment_method,
            'cashier' => $this->whenLoaded('user', fn () => $this->user->name),
            'items' => SaleItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
