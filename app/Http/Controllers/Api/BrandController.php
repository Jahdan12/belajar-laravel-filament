<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BrandApiResource;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    //
    public function index(Request $request)
    {
        $categories = Brand::withCount(['cosmetics']);

        if ($request->has('limit')) {
            $categories->limit($request->input('limit'));
        }
        //limit digunakan untuk membatasi jumlah data yang diambil dari server

        return BrandApiResource::collection($categories->get());
        //collection digunakan untuk mengembalikan data dalam bentuk koleksi
    }

    public function show(Brand $brand)
    {
        $brand->load(['cosmetics', 'popularCosmetics']);
        $brand->loadCount(['cosmetics']);

        return new BrandApiResource($brand);
    }
}
