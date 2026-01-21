<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    //
    function index(){
        $posts = Post::all();
        return view("index",compact("posts"));
    }

    function store(Request $request) {
        $title = $request["title"];
        $content = $request["content"];
        Post::create([
            'title' => $title,
            "content" => $content,
        ]);
        return redirect()->route("post.index");
    }

    function delete(Request $request,Post $id) {
        $id->delete();
        return redirect()->route("post.index")->with("");
    }
}
