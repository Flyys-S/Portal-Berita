<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Comment;
use App\Support\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the article publication and performance report page.
     */
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $baseQuery = $this->buildFilteredQuery($filters);

        $articleIds = (clone $baseQuery)->pluck('id');

        $summary = [
            'total_articles' => (clone $baseQuery)->count(),
            'published_articles' => (clone $baseQuery)->where('status', Article::STATUS_PUBLISHED)->count(),
            'total_views' => (int) (clone $baseQuery)->sum('views_count'),
            'total_comments' => Comment::whereIn('article_id', $articleIds)->count(),
            'total_bookmarks' => Bookmark::whereIn('article_id', $articleIds)->count(),
        ];

        $articles = (clone $baseQuery)
            ->with(['author:id,name', 'category:id,name'])
            ->withCount(['comments', 'bookmarks'])
            ->orderByDesc('views_count')
            ->orderByDesc('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports', [
            'summary' => $summary,
            'articles' => $articles,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    /**
     * Export the filtered article publication and performance report to PDF.
     */
    public function exportPdf(Request $request): HttpResponse
    {
        $filters = $this->extractFilters($request);
        $baseQuery = $this->buildFilteredQuery($filters);
        $articleIds = (clone $baseQuery)->pluck('id');

        $summary = [
            'total_articles' => (clone $baseQuery)->count(),
            'published_articles' => (clone $baseQuery)->where('status', Article::STATUS_PUBLISHED)->count(),
            'total_views' => (int) (clone $baseQuery)->sum('views_count'),
            'total_comments' => Comment::whereIn('article_id', $articleIds)->count(),
            'total_bookmarks' => Bookmark::whereIn('article_id', $articleIds)->count(),
        ];

        $articles = (clone $baseQuery)
            ->with(['author:id,name', 'category:id,name'])
            ->withCount(['comments', 'bookmarks'])
            ->orderByDesc('views_count')
            ->orderByDesc('published_at')
            ->limit(300)
            ->get();

        ActivityLogger::log(
            'report.exported',
            'Mengunduh laporan PDF rekap publikasi dan performa artikel.',
            $request->user()
        );

        $pdf = Pdf::loadView('pdf.article-reports', [
            'summary' => $summary,
            'articles' => $articles,
            'filters' => $filters,
            'generatedAt' => now()->format('d M Y H:i:s'),
            'generatedBy' => $request->user()->name,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('ruangberita-rekap-artikel.pdf');
    }

    private function extractFilters(Request $request): array
    {
        return [
            'start_date' => trim((string) $request->query('start_date', '')),
            'end_date' => trim((string) $request->query('end_date', '')),
            'category_id' => trim((string) $request->query('category_id', '')),
            'status' => trim((string) $request->query('status', '')),
        ];
    }

    private function buildFilteredQuery(array $filters): Builder
    {
        return Article::query()
            ->when(
                in_array($filters['status'], ['published', 'pending', 'rejected', 'draft'], true),
                fn (Builder $q) => $q->where('status', $filters['status'])
            )
            ->when(
                $filters['category_id'] !== '',
                fn (Builder $q) => $q->where('category_id', $filters['category_id'])
            )
            ->when(
                $filters['start_date'] !== '',
                fn (Builder $q) => $q->whereDate('created_at', '>=', $filters['start_date'])
            )
            ->when(
                $filters['end_date'] !== '',
                fn (Builder $q) => $q->whereDate('created_at', '<=', $filters['end_date'])
            );
    }
}
