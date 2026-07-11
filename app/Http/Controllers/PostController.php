<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Validator;
class PostController extends Controller
{
    //

    public function index()
    {
        $posts = Post::all();
        return response()->json([
            'status' => 200,
            'message' => 'Posts retrieved successfully',
            'data' => $posts,


        ]);

        // return response()->json($posts);
    }
    public function show($id)
    {
        $post = Post::find($id);
        if ($post) {
            return response()->json([
                'status' => 200,
                'message' => 'Post retrieved successfully',
                'data' => $post,
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Post not found',
            ]);
        }
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $post = Post::create([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
        ]);

        return response()->json([

            'status' => 201,
            'message' => 'Post created successfully',
            'data' => $post,
        ]);
    }



        public function update(Request $request, $id)
                {
                    $validator = Validator::make($request->all(), [
                        'title' => 'required',
                        'content' => 'required',
                    ]);

                    if ($validator->fails()) {
                        return response()->json([
                            'err' => $validator->errors()
                        ], 422);
                    }

                    $post = Post::find($id);

                            if (!$post) {
                                return response()->json([
                                    'status' => 404,
                                    'message' => 'Post not found',
                                ], 404);
                            }

                    $post->update($request->all());

                    return response()->json([
                        'status' => 200,
                        'message' => 'Post updated successfully',
                        'data' => $post
                    ]);
                }

        public function destroy($id){
            $post = Post::find($id);
            if(!$post) {
                return response()->json([
                    'status'=> 404,
                    'message'=> 'post not fount',
                    ]);
            }
            $post ->delete();
            return response()->json([
                'status'=> 0,
                'message'=> 'post delete successful',
                ]);


               }











}




