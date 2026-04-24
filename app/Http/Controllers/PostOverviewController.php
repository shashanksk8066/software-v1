<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\FbPost;
use App\Models\YtPost;
use Illuminate\Http\Request;

class PostOverviewController extends Controller
{
    /**
     * Show all Instagram posts
     */
    public function instagramPosts()
    {
        $posts = Post::with('instagramAccount')->latest()->paginate(20);
        return view('posts.instagram-posts', compact('posts'));
    }

    /**
     * Show all Facebook posts
     */
    public function facebookPosts()
    {
        $posts = FbPost::with('facebookPage')->latest()->paginate(20);
        return view('posts.facebook-posts', compact('posts'));
    }

    /**
     * Show all YouTube posts
     */
    public function youtubePosts()
    {
        $posts = YtPost::with('youTubeAccount')->latest()->paginate(20);
        return view('posts.youtube-posts', compact('posts'));
    }
}
