<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function store (Request $request){
        $validated = $request->validate([
        'title' => 'required|string',
        'image' => 'required',
        'description' => 'required|string',
        'time'=> 'date',
        ]);
        Post::create($validated);
        return redirect()->route('admin')->with('success', 'Post Successfully Created');
    }
    public function show(Post $post){
        $posts = Post::all();
        return view('pages.admin', compact('posts'));
    }
    public function edit(Post $post){
        return view('pages.edit-news', compact('post'));
    }
    public function update(Request $request, Post $post){
        $validated = $request->validate([
        'title' => 'required|string',
        'image' => 'required',
        'description' => 'required|string',
        'time'=> 'date',
        ]);
        $post->update($validated);
        return redirect()->route('admin')->with('success', 'Post Successfully Updated');
    }

    public function destroy(Post $post){
        $post->delete();
        return redirect()->route('admin')->with('success', 'Post Successfully Deleted');
    }
}
