<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Cache;

class PostController extends Controller
{
    public function index()
    {
        $posts = Cache::remember('posts:all', 60, fn () => Post::all())
        ->each(fn ($post) => Cache::put('posts:' . $post->id, $post, 60));

        dd($posts->pluck('title'));
    }

    public function show($id)
    {
        $post = Cache::get('posts:' . $id);
        dd($post->title);
    }
}
