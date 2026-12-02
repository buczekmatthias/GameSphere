<?php

namespace App\Http\Controllers;

use App\Enum\HomepageSortingType;
use App\Http\Resources\Games\GamesListResource;
use App\Models\Game;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class HomepageController extends Controller
{
    public function __invoke(HomepageSortingType $type = HomepageSortingType::NEWEST): Response
    {
        return Inertia::render('app/Homepage', [
            'games' => Inertia::defer(
                function () use ($type) {
                    return Cache::flexible("homepage_{$type->value}", [180, 300], function () use ($type) {
                        $games = Game::query()
                            ->gamesListContent()
                            ->addSelect(['games.released_at'])
                            ->when($type !== HomepageSortingType::UPCOMING, fn ($q) => $q->gamesWithScore());

                        match ($type) {
                            HomepageSortingType::NEWEST => $games
                                ->where('released_at', '<=', now()->endOfDay())
                                ->orderBy('released_at', 'DESC'),
                            HomepageSortingType::MOST_POPULAR => $games->whereHas('favoriteUsers')
                                ->withCount('favoriteUsers')
                                ->orderBy('favorite_users_count', 'DESC'),
                            HomepageSortingType::UPCOMING => $games
                                ->whereBetween('released_at', [now()->startOfDay()->addDay(), now()->endOfYear()->addYear()->addDay()])
                                ->orderBy('released_at', 'DESC'),
                        };

                        return GamesListResource::collection($games->limit(40)->get());
                    });
                }
            ),
            'activeType' => $type->value,
            'types' => Inertia::once(fn () => array_map(
                fn ($t) => ['name' => $t, 'route' => route('app.home', ['type' => $t])],
                array_column(HomepageSortingType::cases(), 'value')
            ))
        ]);
    }
}
