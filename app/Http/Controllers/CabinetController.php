<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;

class CabinetController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'postsCount' => Blog::count(),
                'authorsCount' => User::role('author')->count(),
                'usersCount' => User::count(),
            ]);
        }

        $posts = Blog::query()
            ->where('user_id', $user->id)
            ->orderByDesc('dt_created')
            ->paginate(10);

        return view('cabinet.author', compact('posts'));
    }
}