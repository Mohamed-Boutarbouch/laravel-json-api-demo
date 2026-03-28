<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class CategoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection(Category::all());
    }

    public function show(Category $category): CategoryResource
    {
        // Always eager-load books and surface them regardless of ?include.
        // includePreviouslyLoadedRelationships() bypasses the query-string check.
        return $category->load('books')
            ->toResource()
            ->includePreviouslyLoadedRelationships();
    }

    public function store(Request $request): JsonResponse
    {
        $category = Category::create($request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug',
            'description' => 'nullable|string',
        ]));

        return (new CategoryResource($category))->response()->setStatusCode(201);
    }

    public function update(Request $request, Category $category): CategoryResource
    {
        $category->update($request->validate([
            'name' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|unique:categories,slug,'.$category->id,
            'description' => 'nullable|string',
        ]));

        return new CategoryResource($category->fresh());
    }

    public function destroy(Category $category): Response
    {
        $category->delete();

        return response()->noContent(); // 204
    }
}
