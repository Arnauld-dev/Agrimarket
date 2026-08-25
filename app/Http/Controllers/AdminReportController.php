<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status', 'pending')->toString();

        $reports = Report::with(['reporter', 'reportable', 'handledBy'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'all'          => Report::count(),
            'pending'      => Report::where('status', 'pending')->count(),
            'under_review' => Report::where('status', 'under_review')->count(),
            'resolved'     => Report::where('status', 'resolved')->count(),
            'rejected'     => Report::where('status', 'rejected')->count(),
        ];

        return view('admin.reports.index', compact('reports', 'status', 'counts'));
    }

    public function show(Report $report)
    {
        $report->load(['reporter', 'reportable', 'handledBy']);
        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $data = $request->validate([
            'status'     => ['required', 'in:under_review,resolved,rejected'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update([
            'status'      => $data['status'],
            'admin_note'  => $data['admin_note'] ?? $report->admin_note,
            'handled_by'  => $request->user()->id,
            'resolved_at' => in_array($data['status'], ['resolved', 'rejected']) ? now() : null,
        ]);

        return redirect()
            ->route('admin.reports.index')
            ->with('status', 'Signalement mis à jour.');
    }
}
