<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Support\PublicContentTranslations;
use App\Support\PublicSite;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request, PublicContentTranslations $translator)
    {
        $this
            ->seo()
            ->setTitle(PublicSite::title(__('site.nav.blogs')));

        $query = Blog::query()
            ->where('recyclebin', 0);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('minidescription', 'like', "%{$search}%");
            });
        }

        $blogs = $query->latest()->simplePaginate(18)->withQueryString();

        return view('blog', [
            'blogs'  => $blogs,
            'search' => $search ?? null,
            'blogTranslations' => $translator->records($blogs, ['title', 'minidescription'], fetchMissing: false),
        ]);
    }

    public function details(Blog $blog, PublicContentTranslations $translator){
        $translation = $translator->records(
            [$blog],
            ['title', 'minidescription', 'metadesc'],
            ['description'],
            fetchMissing: false,
        )[$blog->id] ?? [];
        $blogTitle = $translation['title'] ?? $blog->title;
        $this
        ->seo()
        ->setTitle($blogTitle)
        ->setDescription($translation['metadesc'] ?? $blog->metadesc);
        
        $relatedBlogs = Blog::query()
            ->where('recyclebin', 0)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();

        $relatedTranslations = $translator->records($relatedBlogs, ['title'], fetchMissing: false);

        return view('blog-details', compact('blog', 'blogTitle', 'relatedBlogs', 'translation', 'relatedTranslations'));
    }
}
