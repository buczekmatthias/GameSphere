<?php

namespace App\Http\Resources\Comment;

use App\Services\UserPermissions;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UserProfileCommentResource extends JsonResource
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
            'media' => collect($this->media)
                    ->map(
                        function (string $file) {
                            $path = "discussions/{$this->discussion->slug}/{$this->slug}/{$file}";

                            return [
                                'filename' => $file,
                                'path' => asset(Storage::url($path)),
                                'type' => str_starts_with(Storage::mimeType($path), "image/") ? 'image' : 'video',
                            ];
                        }
                    )->all(),
            'discussion' => $this->whenLoaded('discussion', fn() => [
                'slug' => $this->discussion->slug,
                'title' => $this->discussion->title,
            ]),
            'permissions' => [
                'update' => UserPermissions::checkPermissions('update', $this->resource),
                'destroy' => UserPermissions::checkPermissions('delete', $this->resource),
            ],
            'created_at' => $this->created_at->format("Y-m-d H:i"),
        ];
    }
}
