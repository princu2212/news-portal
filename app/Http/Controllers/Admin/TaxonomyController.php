<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\District;
use App\Models\NewsArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TaxonomyController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('newsArticles')->orderBy('id')->get();
        $districts = District::withCount('newsArticles')->orderBy('name')->get();

        return view('admin.taxonomy', compact('categories', 'districts'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'slug' => 'nullable|string|max:100|unique:categories,slug',
        ]);

        $slug = $data['slug'] ? Str::slug($data['slug']) : (Str::slug($data['name']) ?: 'cat-' . Str::random(6));
        $baseSlug = $slug;
        $i = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        Category::create([
            'name' => trim($data['name']),
            'slug' => $slug,
            'color' => '#2563eb',
        ]);

        return back()->with('success', 'नई श्रेणी जोड़ी गई।');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
        ]);

        $category->update(['name' => trim($data['name'])]);

        return back()->with('success', 'श्रेणी का नाम अपडेट हो गया।');
    }

    public function destroyCategory($id)
    {
        $category = Category::withCount('newsArticles')->findOrFail($id);

        if ($category->news_articles_count > 0) {
            $fallback = Category::where('id', '!=', $category->id)->orderBy('id')->first();
            if (!$fallback) {
                return back()->with('error', 'आखिरी श्रेणी को नहीं हटाया जा सकता।');
            }

            NewsArticle::where('category_id', $category->id)->update(['category_id' => $fallback->id]);
        }

        $category->delete();

        return back()->with('success', 'श्रेणी हटा दी गई।');
    }

    public function storeDistrict(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:districts,name',
            'slug' => 'nullable|string|max:100|unique:districts,slug',
        ]);

        $slug = $data['slug'] ? Str::slug($data['slug']) : (Str::slug($data['name']) ?: 'dist-' . Str::random(6));
        $baseSlug = $slug;
        $i = 1;
        while (District::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        District::create([
            'name' => trim($data['name']),
            'slug' => $slug,
        ]);

        return back()->with('success', 'नया ज़िला जोड़ा गया।');
    }

    public function updateDistrict(Request $request, $id)
    {
        $district = District::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:100|unique:districts,name,' . $district->id,
        ]);

        $district->update(['name' => trim($data['name'])]);

        return back()->with('success', 'ज़िले का नाम अपडेट हो गया।');
    }

    public function destroyDistrict($id)
    {
        $district = District::findOrFail($id);
        $district->delete();

        return back()->with('success', 'ज़िला हटा दिया गया।');
    }
}
