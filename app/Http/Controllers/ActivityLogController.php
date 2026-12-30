<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\RoleName;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasRole(RoleName::SUPER_ADMIN->value), 403);

        $query = Activity::query()->with('causer')->latest();

        if ($request->filled('event')) {
            $query->where('event', $request->string('event')->toString());
        }

        if ($request->filled('subject_type')) {
            $query->where('subject_type', $request->string('subject_type')->toString());
        }

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($sub) use ($search): void {
                $sub->where('description', 'like', "%{$search}%")
                    ->orWhere('subject_id', 'like', "%{$search}%")
                    ->orWhere('properties', 'like', "%{$search}%")
                    ->orWhereHas('causer', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        $logs = $query->paginate(15)->withQueryString();

        $subjectTypes = Activity::query()
            ->whereNotNull('subject_type')
            ->distinct()
            ->pluck('subject_type')
            ->sort()
            ->values();

        $stats = [
            'total' => Activity::query()->count(),
            'created' => Activity::query()->where('event', 'created')->count(),
            'updated' => Activity::query()->where('event', 'updated')->count(),
            'deleted' => Activity::query()->where('event', 'deleted')->count(),
        ];

        return view('audit-logs.index', compact('logs', 'subjectTypes', 'stats'));
    }
}
