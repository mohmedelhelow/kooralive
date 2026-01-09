<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // ====================================================
    // 1. دالة الـ API للصفحة الرئيسية (بترجع JSON لـ Vue)
    // ====================================================
    public function index()
    {
        // بنجيب آخر الأخبار
        $posts = Post::where('is_published', true)->latest()->take(6)->get();

        // بنظبط البيانات عشان Vue يفهمها (بالذات رابط الصورة)
        $data = $posts->map(function ($post) {
            return [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'category' => $post->category ?? 'أخبار',
                'created_at' => $post->created_at,
                'image' => $post->image ? asset('storage/' . $post->image) : null,
            ];
        });

        return response()->json($data);
    }

    // ====================================================
    // 2. دالة عرض الخبر الواحد (بترجع HTML Blade)
    // ====================================================
    public function show($slug)
    {
        // دي الدالة اللي بتشغل ملف الـ Blade اللي أنت بعتهولي
        $post = Post::where('slug', $slug)->firstOrFail();

        return view('post.show', compact('post'));
    }
}
