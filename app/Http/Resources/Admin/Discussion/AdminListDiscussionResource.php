<?php

namespace App\Http\Resources\Admin\Discussion;

use App\Enum\DiscussableType;
use App\Http\Resources\User\SimpleProfileResource;
use App\Services\MorphTypeToLowerString;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminListDiscussionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $s = MorphTypeToLowerString::getTransformedString($this->discussable_type, DiscussableType::class);

        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'author' => $this->whenLoaded(
                'author',
                fn () => SimpleProfileResource::make($this->author)->toArray($request)
            ),
            'discussable' => $this->whenLoaded(
                'discussable',
                fn () => match($s) {
                    DiscussableType::GAME => route('games.show', ['game' => $this->discussable->slug]),
                    DiscussableType::GENRE => route('genres.show', ['genre' => $this->discussable->slug])
                }
            ),
            'discussable_type' => $this->whenLoaded(
                'discussable',
                fn () => $s->value
            ),
            'comments_count' => $this->whenCounted('comments'),
            'reports_count' => $this->whenCounted('reports'),
            'created_at' => $this->created_at->format('Y-m-d')
        ];
    }
}
