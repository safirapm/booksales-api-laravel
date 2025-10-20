<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();

        if ($authors->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Resource data not found!"
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message" => "Get all resources",
            "data" => $authors
        ], 200);
    }

    public function store(Request $request)
    {
        // Validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:150',
            'description' => 'required|string|'
        ]);

        // Check validator error
        if ($validator->fails()) {
            return response()->json([
                'sucess' => 'False',
                'message' => $validator->errors()
            ], 422);
        }

        // Insert data
        $author = Author::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Response
        return response()->json([
            'success' => true,
            'message' => 'Resources added successfully!',
            'data' => $author
        ], 201);
    }

    public function show(string $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        };

        return response()->json([
            'success' => true,
            'message' => 'Get detail resource',
            'data' => $author
        ], 200);
    }

    public function update(string $id, Request $request)
    {
        // 1. Mencari data
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        // 2. Validasi data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:150',
            'description' => 'required|string|',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'sucess' => 'False',
                'message' => $validator->errors()
            ], 422);
        }

        // 3. Siapkan data yang ingin diperbarui
        $data = [
            'name' => $request->name,
            'description' => $request->description,
        ];

        // 4. Update data baru ke database
        $author->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Resource updated successfully',
            'data' => $author
        ], 200);
    }

    public function destroy(string $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        };

        $author->delete();

        return response()->json([
            'success' => true,
            'message' => 'Resource deleted successfully'
        ], 200);
    }
}
