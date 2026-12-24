<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\District;
use App\Models\NewsArticle;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Http\Request;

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
        return [
            'navCategories' => Category::orderBy('id', 'asc')->get(),
            'navDistricts' => District::orderBy('name', 'asc')->get(),
        ];
    }

    /**
     * Display the portal homepage as a clean, unified headline feed.
     */
    public function index()
    {
        $common = $this->getCommonData();

        $articles = NewsArticle::with(['category', 'district'])
            ->orderBy('published_at', 'desc')
            ->paginate(20);

        $popularNews = $this->getPopularNews();

        return view('news.index', array_merge($common, [
            'articles' => $articles,
            'popularNews' => $popularNews,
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
            ->orderBy('published_at', 'desc')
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
    public function category($slug)
    {
        $common = $this->getCommonData();

        $category = Category::where('slug', $slug)->firstOrFail();
        
        $articles = NewsArticle::with(['category', 'district'])
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->paginate(20);

        $popularNews = $this->getPopularNews();

        return view('news.category', array_merge($common, [
            'category' => $category,
            'articles' => $articles,
            'popularNews' => $popularNews,
        ]));
    }

    /**
     * Display news listing for a specific district.
     */
    public function district($slug)
    {
        $common = $this->getCommonData();

        $district = District::where('slug', $slug)->firstOrFail();

        $articles = NewsArticle::with(['category', 'district'])
            ->where('district_id', $district->id)
            ->orderBy('published_at', 'desc')
            ->paginate(20);

        $popularNews = $this->getPopularNews();

        return view('news.district', array_merge($common, [
            'district' => $district,
            'articles' => $articles,
            'popularNews' => $popularNews,
        ]));
    }

    /**
     * Search articles by keywords in Hindi or English.
     */
    public function search(Request $request)
    {
        $common = $this->getCommonData();
        $query = $request->input('query');

        $articles = collect();
        if ($query) {
            $articles = NewsArticle::with(['category', 'district'])
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('content', 'like', "%{$query}%")
                        ->orWhere('summary', 'like', "%{$query}%");
                })
                ->orderBy('published_at', 'desc')
                ->paginate(20)
                ->appends(['query' => $query]);
        }

        $popularNews = $this->getPopularNews();

        return view('news.search', array_merge($common, [
            'query' => $query,
            'articles' => $articles,
            'popularNews' => $popularNews,
        ]));
    }

    /**
     * Retrieve district news dynamically for AJax/fetch requests.
     */
    public function getDistrictNews($id)
    {
        $articles = NewsArticle::where('district_id', $id)
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        return response()->json($articles);
    }
}
