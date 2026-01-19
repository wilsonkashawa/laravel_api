<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::select(['id', 'title', 'body'])->get();
        return response()->json($posts);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $posts = Post::create([
            'title' => $request->title, 
            'body' => $request->body
        ]);
        return response()->json([
            'id' => $posts->id,
            'title' => $posts->title,
            'body' => $posts->body,

        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $posts = Post::find($id);
        return response()->json([
            'id' => $posts->id,
            'title' => $posts->title,
            'body' => $posts->body,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $posts = Post::find($id);
        $posts->update([
            'title' => $request->title,
            'body' => $request->body
        ]);
        return response()->json([
            'id' => $posts->id,
            'title' => $posts->title,
            'body' => $posts->body,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Post::destroy($id);
        return response()->json('post deleted successfully!');
    }
}
