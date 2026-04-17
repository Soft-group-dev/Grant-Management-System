<?php

namespace App\Http\Middleware;

use App\Models\Faculty;
use App\Models\GrantForm;
use App\Models\User;
use Illuminate\Http\Request;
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
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $request->user(),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'applicationStats' => [
                'inProgressCount' => fn () => $request->user()
                    ? GrantForm::query()
                        ->where(function ($statusQuery): void {
                            $pending = ['Jarayonda', 'jarayonda', 'pending'];

                            $statusQuery
                                ->whereNull('reg_status')
                                ->orWhereNull('admin_status')
                                ->orWhereNull('final_status')
                                ->orWhereIn('reg_status', $pending)
                                ->orWhereIn('admin_status', $pending)
                                ->orWhereIn('final_status', $pending);
                        })
                        ->count()
                    : 0,
                'noScoreCount' => fn () => $request->user()
                    ? GrantForm::query()
                        ->where('reg_status', 'approved')
                        ->where('admin_status', 'approved')
                        ->where(function ($query): void {
                            $query
                                ->whereNull('final_status')
                                ->orWhereIn('final_status', ['Jarayonda', 'jarayonda', 'pending'])
                                ->orWhereNull('grant_score')
                                ->orWhere('grant_score', '<=', 0);
                        })
                        ->count()
                    : 0,
                'scoredCount' => fn () => $request->user()
                    ? GrantForm::query()
                        ->where('grant_score', '>', 0)
                        ->where('reg_status', 'approved')
                        ->where('admin_status', 'approved')
                        ->where('final_status', 'approved')
                        ->count()
                    : 0,
                'missingGrantTypeCount' => fn () => $request->user()
                    ? GrantForm::query()
                        ->where(function ($query): void {
                            $query
                                ->whereNull('grant_type')
                                ->orWhere('grant_type', '');
                        })
                        ->count()
                    : 0,
                'rejectedCount' => fn () => $request->user()
                    ? GrantForm::query()
                        ->where(function ($query): void {
                            $query
                                ->where('reg_status', 'rejected')
                                ->orWhere('admin_status', 'rejected')
                                ->orWhere('final_status', 'rejected');
                        })
                        ->count()
                    : 0,
            ],
            'dashboardStats' => [
                'totalApplications' => fn () => $request->user()
                    ? GrantForm::query()->count()
                    : 0,
                'registrar' => fn () => $request->user()
                    ? [
                        'inProgress' => GrantForm::query()->whereIn('reg_status', ['Jarayonda', 'pending'])->count(),
                        'approved' => GrantForm::query()->where('reg_status', 'approved')->count(),
                        'rejected' => GrantForm::query()->where('reg_status', 'rejected')->count(),
                        'reviewers' => User::query()
                            ->where('role', User::ROLE_REGISTRATOR)
                            ->select('id', 'name')
                            ->orderBy('name')
                            ->get()
                            ->map(function (User $registrator) {
                                return [
                                    'id' => $registrator->id,
                                    'name' => $registrator->name,
                                    'reviewed_count' => GrantForm::query()
                                        ->where('reg_reviewed_by', $registrator->id)
                                        ->count(),
                                ];
                            })
                            ->values(),
                    ]
                    : [
                        'inProgress' => 0,
                        'approved' => 0,
                        'rejected' => 0,
                        'reviewers' => [],
                    ],
                'admin' => fn () => $request->user()
                    ? [
                        'inProgress' => GrantForm::query()->whereIn('admin_status', ['Jarayonda', 'pending'])->count(),
                        'approved' => GrantForm::query()->where('admin_status', 'approved')->count(),
                        'rejected' => GrantForm::query()->where('admin_status', 'rejected')->count(),
                        'reviewers' => User::query()
                            ->where('role', User::ROLE_ADMIN)
                            ->select('id', 'name')
                            ->orderBy('name')
                            ->get()
                            ->map(function (User $admin) {
                                return [
                                    'id' => $admin->id,
                                    'name' => $admin->name,
                                    'reviewed_count' => GrantForm::query()
                                        ->where('admin_reviewed_by', $admin->id)
                                        ->count(),
                                ];
                            })
                            ->values(),
                    ]
                    : [
                        'inProgress' => 0,
                        'approved' => 0,
                        'rejected' => 0,
                        'reviewers' => [],
                    ],
                'final' => fn () => $request->user()
                    ? [
                        'inProgress' => GrantForm::query()->whereIn('final_status', ['Jarayonda', 'pending'])->count(),
                        'approved' => GrantForm::query()->where('final_status', 'approved')->count(),
                        'rejected' => GrantForm::query()->where('final_status', 'rejected')->count(),
                    ]
                    : [
                        'inProgress' => 0,
                        'approved' => 0,
                        'rejected' => 0,
                    ],
                'reviewedApplications' => fn () => $request->user()
                    ? GrantForm::query()
                        ->where(function ($query): void {
                            $query
                                ->whereNotIn('reg_status', ['Jarayonda', 'pending'])
                                ->orWhereNotIn('admin_status', ['Jarayonda', 'pending'])
                                ->orWhereNotIn('final_status', ['Jarayonda', 'pending']);
                        })
                        ->count()
                    : 0,
                'reviewedToday' => fn () => $request->user()
                    ? GrantForm::query()
                        ->whereDate('updated_at', now())
                        ->where(function ($query): void {
                            $query
                                ->whereNotIn('reg_status', ['Jarayonda', 'pending'])
                                ->orWhereNotIn('admin_status', ['Jarayonda', 'pending'])
                                ->orWhereNotIn('final_status', ['Jarayonda', 'pending']);
                        })
                        ->count()
                    : 0,
                'facultyDistribution' => fn () => $request->user()
                    ? (function () {
                        $facultyRows = GrantForm::query()
                            ->select('faculty')
                            ->selectRaw('COUNT(*) as applications_count')
                            ->whereNotNull('faculty')
                            ->where('faculty', '!=', '')
                            ->groupBy('faculty')
                            ->orderByDesc('applications_count')
                            ->get();

                        $facultyDeanMap = Faculty::query()
                            ->pluck('dean_full_name', 'name');

                        return $facultyRows
                            ->map(function ($row) use ($facultyDeanMap) {
                                return [
                                    'faculty_name' => $row->faculty,
                                    'dean_full_name' => $facultyDeanMap[$row->faculty] ?? '-',
                                    'applications_count' => (int) $row->applications_count,
                                ];
                            })
                            ->values();
                    })()
                    : [],
            ],
        ];
    }
}
