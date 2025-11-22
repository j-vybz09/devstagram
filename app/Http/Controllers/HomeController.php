<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\Middleware;

class HomeController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', only:['login']),
        ];
    }

    public function __invoke()
    {
        //Obtener a quienes seguimos
        $ids = auth()->user()->followings->pluck('id')->toarray();
        // $ids = auth()->user()?->followings?->pluck('id')->toArray() ?? [];
        $post = Post::whereIn('user_id', $ids)->latest()->paginate(15);

        return view('home', [
            'posts' => $post
        ]);
    }
}
