<?php

namespace App\Http\Resources\Games;

use App\Http\Resources\User\UserResource;
use App\Services\UserPermissions;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GameReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'content' => $this->content,
            'ratings' => $this->ratings,
            'avg_rating' => round($this->average_rating, 1),
            'user' => $this->whenLoaded(
                'user',
                fn () => UserResource::make($this->user)->toArray($request)
            ),
            'game' => $this->whenLoaded(
                'game',
                fn () => [
                    ...GamesListResource::make($this->game)->toArray($request),
                    'description' => $this->game->description
                ]
            ),
            'created_at' => $this->created_at->format('Y-m-d'),
            'permissions' => [
                'destroy' => UserPermissions::checkPermissions('delete', $this->resource),
            ],
        ];
    }
}
