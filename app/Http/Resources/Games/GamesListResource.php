<?php

namespace App\Http\Resources\Games;

use App\Http\Resources\User\SimpleProfileResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class GamesListResource extends JsonResource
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
            'title' => $this->title,
            'thumbnail' => asset(Storage::url("games/{$this->slug}/{$this->thumbnail}")),
            'score' => $this->score ? round($this->score, 1) : null,
            'released_at' => $this->released_at?->format('Y-m-d'),
            'favoriteUsers' => $this->whenCounted('favoriteUsers'),
            'creator' => $this->whenLoaded('creator', fn () => SimpleProfileResource::make($this->creator))
        ];
    }
}
