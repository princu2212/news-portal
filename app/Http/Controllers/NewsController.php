<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\District;
use App\Models\NewsArticle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class NewsController extends Controller
{
    /**
     * Fetch the most popular recent news articles (last 7 days, ranked by views then recency).
     */
    protected function getPopularNews(int $limit = 5)
    {
        $popular = NewsArticle::with('category')
            ->whereNotNull('published_at')
            ->where('published_at', '>=', now()->subDays(7))
            ->orderByDesc('views')
            ->orderByDesc('published_at')
            ->take($limit)
            ->get();

        // Fallback to the latest 7 days relative to the newest article in the DB
        // so the panel stays populated with recent headlines even between RSS syncs.
        if ($popular->count() < $limit) {
            $latestPublishedAt = NewsArticle::max('published_at');

            if ($latestPublishedAt) {
                $recentCutoff = Carbon::parse($latestPublishedAt)->subDays(7);

                $popular = NewsArticle::with('category')
                    ->whereNotNull('published_at')
                    ->where('published_at', '>=', $recentCutoff)
                    ->orderByDesc('views')
                    ->orderByDesc('published_at')
                    ->take($limit)
                    ->get();
            }
        }

        return $popular;
    }

    /**
     * Share common navigation data with all views.
     */
    protected function getCommonData()
    {
        $sources = Cache::remember('nav_sources_list', 600, function () {
            return NewsArticle::whereNotNull('author_name')
                ->where('author_name', '!=', '')
                ->select('author_name')
                ->distinct()
                ->orderBy('author_name')
                ->pluck('author_name');
        });

        $lastSyncedAt = Cache::get('rss_last_synced_at');

        return [
            'navCategories' => Category::orderBy('id', 'asc')->get(),
            'navDistricts' => District::orderBy('name', 'asc')->get(),
            'navSources' => $sources,
            'lastSyncedAt' => $lastSyncedAt ? Carbon::parse($lastSyncedAt)->locale('hi')->diffForHumans() : null,
        ];
    }

    /**
     * Return rendered article rows as JSON when requested via Load More AJAX.
     */
    protected function loadMoreResponse($articles)
    {
        $html = '';
        foreach ($articles as $item) {
            $html .= view('news.partials.article-row', ['item' => $item])->render();
        }

        return response()->json([
            'html' => $html,
            'next_page_url' => $articles->nextPageUrl(),
        ]);
    }

    /**
     * Order articles with pinned items first and a per-day round-robin mix across sources
     * so high-volume feeds (e.g., IBC24) don't crowd out other publishers on the same day.
     */
    protected function applyMixedSourceOrder($query, ?string $source = null)
    {
        if ($source) {
            return $query->where('author_name', $source)
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at');
        }

        return $query->orderByDesc('is_featured')
            ->orderByRaw('DATE(published_at) DESC')
            ->orderByRaw("ROW_NUMBER() OVER (PARTITION BY DATE(published_at), COALESCE(author_name, '') ORDER BY published_at DESC) ASC")
            ->orderByDesc('published_at');
    }

    /**
     * Display the portal homepage as a clean, unified headline feed.
     */
    public function index(Request $request)
    {
        $common = $this->getCommonData();
        $source = $request->input('source');

        $query = $this->applyMixedSourceOrder(
            NewsArticle::with(['category', 'district']),
            $source
        );

        $articles = $query->paginate(20)->withQueryString();

        if ($request->ajax() || $request->boolean('ajax')) {
            return $this->loadMoreResponse($articles);
        }

        $popularNews = $this->getPopularNews();

        return view('news.index', array_merge($common, [
            'articles' => $articles,
            'popularNews' => $popularNews,
            'selectedSource' => $source,
        ]));
    }

    /**
     * Display a single press release / article.
     */
    public function show($slug)
    {
        $common = $this->getCommonData();

        $article = NewsArticle::with(['category', 'district', 'tags'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment article views safely
        $article->increment('views');

        // Fetch related articles (same category, excluding current one)
        $relatedArticles = NewsArticle::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $popularNews = $this->getPopularNews();

        return view('news.show', array_merge($common, [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
            'popularNews' => $popularNews,
        ]));
    }

    /**
     * Display news listing for a specific category.
     */
    public function category(Request $request, $slug)
    {
        $common = $this->getCommonData();
        $source = $request->input('source');

        $category = Category::where('slug', $slug)->firstOrFail();

        $query = $this->applyMixedSourceOrder(
            NewsArticle::with(['category', 'district'])->where('category_id', $category->id),
            $source
        );

        $articles = $query->paginate(20)->withQueryString();

        if ($request->ajax() || $request->boolean('ajax')) {
            return $this->loadMoreResponse($articles);
        }

        $popularNews = $this->getPopularNews();

        return view('news.category', array_merge($common, [
            'category' => $category,
            'articles' => $articles,
            'popularNews' => $popularNews,
            'selectedSource' => $source,
        ]));
    }

    /**
     * Display news listing for a specific district.
     */
    public function district(Request $request, $slug)
    {
        $common = $this->getCommonData();
        $source = $request->input('source');

        $district = District::where('slug', $slug)->firstOrFail();

        $query = $this->applyMixedSourceOrder(
            NewsArticle::with(['category', 'district'])->where('district_id', $district->id),
            $source
        );

        $articles = $query->paginate(20)->withQueryString();

        if ($request->ajax() || $request->boolean('ajax')) {
            return $this->loadMoreResponse($articles);
        }

        $popularNews = $this->getPopularNews();

        return view('news.district', array_merge($common, [
            'district' => $district,
            'articles' => $articles,
            'popularNews' => $popularNews,
            'selectedSource' => $source,
        ]));
    }

    /**
     * Search articles by keywords in Hindi or English.
     */
    public function search(Request $request)
    {
        $common = $this->getCommonData();
        $queryText = $request->input('query');
        $source = $request->input('source');

        $articles = NewsArticle::with(['category', 'district'])
            ->where(function ($q) use ($queryText) {
                if ($queryText) {
                    $q->where('title', 'like', "%{$queryText}%")
                        ->orWhere('content', 'like', "%{$queryText}%")
                        ->orWhere('summary', 'like', "%{$queryText}%");
                }
            })
            ->when($source, fn ($q) => $q->where('author_name', $source))
            ->orderByDesc('published_at')
            ->paginate(20)
            ->withQueryString();

        if ($request->ajax() || $request->boolean('ajax')) {
            return $this->loadMoreResponse($articles);
        }

        $popularNews = $this->getPopularNews();

        return view('news.search', array_merge($common, [
            'query' => $queryText,
            'articles' => $articles,
            'popularNews' => $popularNews,
            'selectedSource' => $source,
        ]));
    }

    /**
     * Retrieve district news dynamically for AJAX/fetch requests.
     */
    public function getDistrictNews($id)
    {
        $articles = NewsArticle::where('district_id', $id)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return response()->json($articles);
    }

    /**
     * Dynamic XML sitemap for SEO.
     */
    public function sitemap()
    {
        $categories = Category::orderBy('id')->get();
        $districts = District::orderBy('name')->get();
        $articles = NewsArticle::select('slug', 'updated_at', 'published_at')
            ->orderByDesc('published_at')
            ->take(500)
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $xml .= '  <url><loc>' . e(route('news.index')) . '</loc><changefreq>hourly</changefreq><priority>1.0</priority></url>' . "\n";

        foreach ($categories as $cat) {
            $xml .= '  <url><loc>' . e(route('news.category', $cat->slug)) . '</loc><changefreq>hourly</changefreq><priority>0.8</priority></url>' . "\n";
        }
        foreach ($districts as $dist) {
            $xml .= '  <url><loc>' . e(route('news.district', $dist->slug)) . '</loc><changefreq>daily</changefreq><priority>0.7</priority></url>' . "\n";
        }
        foreach ($articles as $art) {
            $lastmod = ($art->updated_at ?? $art->published_at ?? now())->toAtomString();
            $xml .= '  <url><loc>' . e(route('news.show', $art->slug)) . '</loc><lastmod>' . $lastmod . '</lastmod><changefreq>weekly</changefreq><priority>0.6</priority></url>' . "\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
