<?php

namespace App\Http\Controllers;

use App\Enum\UserProfileTab;
use App\Http\Resources\Comment\UserProfileCommentResource;
use App\Http\Resources\Discussion\ListDiscussionResource;
use App\Http\Resources\Games\GameReviewResource;
use App\Http\Resources\Games\GamesListResource;
use App\Http\Resources\Genre\GenreListResource;
use App\Http\Resources\User\GamesWithListTypeListResource;
use App\Http\Resources\User\UserResource;
use App\Models\Game;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class UserProfileController extends Controller
{
    public function __invoke(User $user, UserProfileTab $tab = UserProfileTab::CREATED_GAMES): Response
    {
        [$query, $perPage, $resource] = match ($tab) {
            UserProfileTab::CREATED_GAMES => [
                Game::query()
                    ->gamesListContent()
                    ->where('games.user_id', $user->id)
                    ->orderBy('title', 'ASC'),
                30,
                GamesListResource::class,
            ],
            UserProfileTab::GAMES => [
                Game::query()
                    ->gamesListContent()
                    ->withLists($user)
                    ->orderBy('title', 'DESC'),
                30,
                GamesWithListTypeListResource::class,
            ],
            UserProfileTab::GENRES => [
                $user->genres()
                    ->withCount(['games', 'discussions'])
                    ->orderBy('name', 'ASC'),
                15,
                GenreListResource::class,
            ],
            UserProfileTab::REVIEWS => [
                $user->reviews()
                    ->select(['reviews.created_at', 'reviews.slug', 'reviews.content', 'reviews.ratings', 'reviews.game_id'])
                    ->with(['game:id,title,slug'])
                    ->orderBy('created_at', 'DESC'),
                15,
                GameReviewResource::class,
            ],
            UserProfileTab::DISCUSSIONS => [
                $user->discussions()
                    ->select(['discussions.title', 'discussions.slug', 'discussions.created_at', 'discussions.discussable_id', 'discussions.discussable_type'])
                    ->with(['discussable'])
                    ->withCount(['comments'])
                    ->orderBy('created_at', 'DESC'),
                10,
                ListDiscussionResource::class,
            ],
            UserProfileTab::COMMENTS => [
                $user->comments()
                    ->with('discussion:id,slug,title')
                    ->orderBy('created_at', 'DESC'),
                20,
                UserProfileCommentResource::class,
            ],
        };

        return Inertia::render('app/UserProfile', [
            'user' => UserResource::make($user),
            'content' => Inertia::defer(fn() => $resource::collection($query->paginate($perPage))->onEachSide(1)),
            'tabs' => Inertia::once(fn() => array_map(
                fn(UserProfileTab $t) => [
                    'name'  => $t->value,
                    'route' => route('users.profile', ['user' => $user, 'tab' => $t]),
                ],
                UserProfileTab::cases()
            )),
            'activeTab' => $tab->value,
        ]);
    }
}
