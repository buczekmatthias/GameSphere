<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;

class UserResource extends SimpleProfileResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'is_verified' => !is_null($this->email_verified_at),
            'created_at' => $this->created_at?->format('M jS, Y'),
        ];
    }
}
