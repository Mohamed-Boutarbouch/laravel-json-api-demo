<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Response;

class CategoryController extends Controller
{
    public function index(): ResourceCollection
    {
        // ?include=books               → include full book resources
        // ?fields[categories]=name     → sparse fieldsets
        return CategoryResource::collection(category::all());
    }

    public function show(category $category): CategoryResource
    {
        // Always eager-load books on the detail endpoint,
        // then expose them regardless of the ?include query string.
        // Try hitting /api/categories/{id} without ?include=books
        // and you'll still see books in the response.
        return $category->load('books')
            ->toResource()
            ->includePreviouslyLoadedRelationships();
    }

    public function store(Request $request): CategoryResource
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug',
            'description' => 'nullable|string',
        ]);

        return new CategoryResource(category::create($validated));
    }

    public function update(Request $request, category $category): CategoryResource
    {
        $category->update($request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]));

        return new CategoryResource($category);
    }

    public function destroy(category $category): Response
    {
        $category->delete();

        // JSON:API spec: 204 No Content on successful delete
        return response()->noContent();
    }
}
