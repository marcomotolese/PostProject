<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\User;


use Illuminate\Http\Request;

class PostController extends Controller
{
      public function index(Request $request)
    {
        
        $userId = $request->query('user_id');

       
        $query = Post::with('user');
        
        if ($userId) {
            $query->where('user_id', $userId);
        }

        $posts = $query->get();
        $users = User::all(); 

        return view('posts', compact('posts', 'users', 'userId'));
    }
}
