<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    
    public function likedPost(){
        $posts = auth()->user()->likedPosts()->with("user")->get();
        return view("liked-post" , ["posts" => $posts]);
    }

    public function toggle(Post $post){
        $like = Like::where("user_id", auth()->id())
        ->where("post_id" , $post->id)
        ->first();

        if($like){
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                "user_id" => auth()->id(),
                "post_id" => $post->id,
            ]);
            $liked = true;
        }

        return response()->json([
            "liked" => $liked,
            "likes_count" => $post->likes()->count(),
        ]);
    }
}
