<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view("app.dashboard", [
            "posts" => Post::all()
        ]);
    }

    public function storePost(Request $request)
    {
        $post = Post::create($request->all());
    
        return redirect()->route("dashboard");
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route("dashboard");
    }
}