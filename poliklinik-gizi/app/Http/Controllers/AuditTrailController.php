<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        $logs = Activity::with('user')
            ->when($request->search, fn($q, $s) =>
                $q->where('description', 'like', "%{$s}%")
            )
            ->when($request->action, fn($q, $a) =>
                $q->where('action', $a)
            )
            ->when($request->model_type, fn($q, $m) =>
                $q->where('model_type', 'like', "%{$m}%")
            )
            ->when($request->tanggal_dari, fn($q, $d) =>
                $q->whereDate('created_at', '>=', $d)
            )
            ->when($request->tanggal_sampai, fn($q, $d) =>
                $q->whereDate('created_at', '<=', $d)
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('audit_trail.index', compact('logs'));
    }

    public function show(Activity $activity)
    {
        $activity->load('user');
        return view('audit_trail.show', compact('activity'));
    }
}