<?php

namespace App\Controllers;

use App\Models\Post;

class PostController
{
    public function index()
    {
        $posts = Post::all();
        json_response(['data' => array_map(fn($p) => $p->toArray(), $posts)]);
    }

    public function show()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) return json_response(['error' => 'Missing id'], 400);

        $post = Post::find((int) $id);
        if (!$post) return json_response(['error' => 'Not Found'], 404);

        json_response(['data' => $post->toArray()]);
    }

    public function store()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['title'])) {
            return json_response(['error' => 'Invalid input'], 400);
        }

        $post = Post::create([
            'title' => $input['title'],
            'body' => $input['body'] ?? '',
        ]);

        json_response(['message' => 'Created', 'data' => $post->toArray()], 201);
    }
}
