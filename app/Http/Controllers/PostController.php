<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Storage;

class PostController extends Controller
{
        public function store (Request $request){
            $validated = $request->validate([
            'title' => 'required|string',
            'image' => 'required|image|mimes:png,jpg,jpeg,gif|max:2048',
            'description' => 'required|string',
            'time'=> Carbon::now()->format('Y-m-d H:i:s'),
            ]);

            //Handling Image upload
            if($request->hasFile('image')){
                $image = $request->file('image');
                $imagePath = $image->store('posts', 'public');
                $validated['image'] = $imagePath;
            }
            Post::create($validated);
            return redirect()->route('admin')->with('success', 'Post Successfully Created');
        }
        public function index(Post $post){
            $posts = Post::all();
            return view('pages.admin', compact('posts'));
            }
        public function showInWeb()
        {
            $posts = Post::orderBy('created_at', 'desc')->get();
            return view('pages.news', compact('posts'));
        }

        public function showSummary()
        {
            $posts = Post::latest(3)->get();
            return view('index', compact('posts'));
        }
        public function edit(Post $post){
            return view('pages.edit-news', compact('post'));
        }
        public function update(Request $request, Post $post){
            $validated = $request->validate([
            'title' => 'required|string',
            'image' => 'sometimes|image|mimes:png,jpg,jpeg|max:2048',
            'description' => 'required|string',
            'time'=> 'date',
            ]);
            //Handling Image update
            if($request->hasFile('image')){
            if($post->image && Storage::disk('public')->exists($post->image)){
                Storage::disk('public')->delete($post->image);
            }
                $image = $request->file('image');
                $imagePath = $image->store('posts', 'public');
                $validated['image'] = $imagePath;
            }else {
                $validated['image']= $post->image;
            }
            $validated['time'] = now();
            $post->update($validated);
            return redirect()->route('admin')->with('success', 'Post Successfully Updated');
        }

        public function destroy(Post $post){
            $post->delete();
            return redirect()->route('admin')->with('success', 'Post Successfully Deleted');
        }
}
