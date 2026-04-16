<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CategoryApiResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function index(Request $request)
    {
        $categories = Category::withCount(['cosmetics']);

        if ($request->has('limit')) {
            $categories->limit($request->input('limit'));
        }
        //limit digunakan untuk membatasi jumlah data yang diambil dari server

        return CategoryApiResource::collection($categories->get());
        //collection digunakan untuk mengembalikan data dalam bentuk koleksi
    }

    public function show(Category $category)
    {
        $category->laod(['cosmetics', 'popularCosmetics']);
        $category->loadCount(['cosmetics']);

        return new CategoryApiResource($category);
    }
}
