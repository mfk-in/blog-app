<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use finfo;
use Illuminate\Support\Facades\Blade;

class PostController extends Controller
{
    public function index(){
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }
    public function create() {
        return view('posts.create');
    }
    public function store(Request $request){
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);
        Post::create($request->all());
        return redirect()->route('posts.index')->with('success', 'Post created!');
    }
    public function show($id){
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }
    public function edit($id){
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }
    public function update(Request $request, $id){
        $post = Post::findOrFail($id);
        $post->update($request->all());
        return redirect()->route('posts.index')->with('success', 'Post updated!');
    }
    public function destroy($id){
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted!');
    }
    public function basics(){
        $arr = ['Laravel', 'PHP', 'Blade'];
        $result = array_map(function($item){
            return strtoupper($item);
        }, $arr);
        dd($result);
    }
}
