<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Products::all();

        return response()->json($products, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

         $products = $request->all();

        $createdProducts = [];

        foreach ($products as $productData) {
            $fields = validator($productData, [
                'image' => 'required|string',
                'name' => 'required|string',
                'category' => 'nullable|string',
                'brand' => 'nullable|string',
                'price' => 'required|numeric',
                'sale_price' => 'nullable|numeric',
            ])->validate();

            $createdProducts[] = Products::create($fields);
        }


        // $product = Products::create($fields);
        
        return response()->json($createdProducts, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Products $product)
    {
        return response()->json($product, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Products $product)
    {
        $fields = $request->validate([
            'image' => 'sometimes|required|string',
            'name' => 'sometimes|required|string',
            'category' => 'nullable|string',
            'brand' => 'nullable|string',
            'price' => 'sometimes|required|numeric',
            'sale_price' => 'nullable|numeric',
        ]);

        $product->update($fields);

        return response()->json($product, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Products $product)
    {
        $product->delete();

        return response()->json(["message" => "Product deleted successfully"], 204);
    }
}
