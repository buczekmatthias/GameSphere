<?php

namespace App\Http\Middleware;

use App\Http\Resources\User\CurrentUserResource;
use App\Services\ReportsServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return array_merge(
            parent::share($request),
            [
                'auth' => [
                    'user' => $request->user() ? CurrentUserResource::make($request->user()) : ['name' => 'Guest', 'avatar' => null, 'role' => 'guest'],
                ],
                'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
                'can_user' => [
                    'interact' => !is_null($request->user()),
                    'use_special_permissions' => $request->user()?->isStaff() ?? false,
                    'add_game' => $request->user()?->canAddGame() ?? false,
                ],
                'constants' => config('globals')
            ],
            ReportsServices::hasReportableContent() ? ['report_reasons' => ReportsServices::getReportReasons()] : []
        );
    }
}
