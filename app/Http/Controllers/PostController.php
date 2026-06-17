<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PostController extends Controller
{
    public function index(Request $request) {
        
        $posts = Post::get();

        return Inertia::render('Post/Index', ['posts' => $posts]);
    }

    public function create() {
        
        return Inertia::render('Post/Create');
    }

    public function store(Request $request) {

        $request->request->add(['user_id' => Auth::user()->id]);

        //return $request->all();

        $post = Post::create($request->all());

        return redirect()->route('post.index')->with('success', 'registrado!');
    }

    public function edit(int $id) {

        $post = Post::findOrFail($id);

        return Inertia::render('Post/Edit', ['post'=> $post]);
    }

    public function update(Request $request) { 

        $post = Post::findOrFail($request->id);

        $post->update([
            'titulo' => $request->titulo,
            'contenido'=> $request->contenido,
        ]);

        return redirect()->route('post.index')->with('success', 'registrado!');
    }
}
