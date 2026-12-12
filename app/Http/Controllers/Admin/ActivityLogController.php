<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $action = trim((string) $request->query('action', ''));
        $search = trim((string) $request->query('search', ''));

        $logs = ActivityLog::with('user:id,name,email,role')
            ->when($action !== '', fn ($q) => $q->where('action', $action))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('description', 'like', "%{$search}%")
                        ->orWhere('action', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $actionTypes = ActivityLog::select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.activity-logs', [
            'logs' => $logs,
            'actionTypes' => $actionTypes,
            'filters' => [
                'action' => $action,
                'search' => $search,
            ],
        ]);
    }

    /**
     * Export filtered activity logs to a downloadable PDF document.
     */
    public function exportPdf(Request $request): HttpResponse
    {
        $action = trim((string) $request->query('action', ''));

        $logs = ActivityLog::with('user:id,name,email,role')
            ->when($action !== '', fn ($q) => $q->where('action', $action))
            ->latest()
            ->limit(250)
            ->get();

        $pdf = Pdf::loadView('pdf.activity-logs', [
            'logs' => $logs,
            'generatedAt' => now()->format('d M Y H:i:s'),
            'generatedBy' => $request->user()->name,
            'filterAction' => $action,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('ruangberita-activity-logs.pdf');
    }
}
