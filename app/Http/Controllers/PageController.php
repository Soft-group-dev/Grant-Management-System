<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\GrantForm;
use App\Models\Information;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

class PageController extends Controller
{
    public function home()
    {
        $latestInformation = Information::query()
            ->latest()
            ->select('allocated_amount', 'application_start_date', 'application_end_date', 'grant_winners_count')
            ->first();
        $facultiesCount = Schema::hasTable('faculties')
            ? Faculty::query()->count()
            : 0;
        $grantWinnersCount = $latestInformation?->grant_winners_count;

        if ($grantWinnersCount === null) {
            $grantWinnersCount = Schema::hasTable('grant_forms')
                ? GrantForm::query()
                    ->whereNotNull('grant_type')
                    ->where('grant_type', '!=', '')
                    ->whereRaw("CAST(REPLACE(grant_type, '%', '') AS DECIMAL(8,2)) >= 25")
                    ->count()
                : 0;
        }

        return Inertia::render('Welcome', [
            'allocatedAmount' => $latestInformation?->allocated_amount,
            'applicationStartDate' => $latestInformation?->application_start_date,
            'applicationEndDate' => $latestInformation?->application_end_date,
            'facultiesCount' => $facultiesCount,
            'grantWinnersCount' => $grantWinnersCount,
        ]);
    }

    public function form()
    {
        return Inertia::render('Form', [
            'faculties' => Faculty::query()
                ->with([
                    'directions' => function ($query) {
                        $query
                            ->select('id', 'faculty_id', 'name')
                            ->with(['groups:id,direction_id,name'])
                            ->orderBy('name');
                    },
                ])
                ->select('id', 'name', 'dean_full_name')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function results()
    {
        $application = GrantForm::where('user_id', Auth::id())->latest()->first();
        $notifications = collect();
        $user = Auth::user();

        if ($user && Schema::hasTable('notifications')) {
            $user->unreadNotifications()->update([
                'read_at' => now(),
            ]);

            $notifications = $user
                ->notifications()
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'message' => $notification->data['message'] ?? 'Yangi bildirishnoma',
                        'created_at' => $notification->created_at?->diffForHumans(),
                    ];
                }) ?? collect();
        }

        return Inertia::render('Result', [
            'application' => $application,
            'notifications' => $notifications,
        ]);
    }

    public function grantApplication() {}

    public function clearNotifications(): RedirectResponse
    {
        $user = Auth::user();

        if ($user && Schema::hasTable('notifications')) {
            $user->notifications()->delete();
        }

        return back()->with('success', 'Bildirishnomalar tozalandi.');
    }

    public function pollNotifications(): JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! Schema::hasTable('notifications')) {
            return response()->json([
                'unread_count' => 0,
                'latest' => [],
            ]);
        }

        $latestUnread = $user
            ->unreadNotifications()
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'message' => $notification->data['message'] ?? 'Yangi bildirishnoma',
                    'created_at' => $notification->created_at?->toISOString(),
                ];
            })
            ->values();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'latest' => $latestUnread,
        ]);
    }
}
