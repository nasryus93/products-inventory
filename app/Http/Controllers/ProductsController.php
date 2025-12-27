<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{   // get all, store, update, destroy

    public function index(){
        // tarik data dari 'products' table
        // guna Product model
        // guna method all()
        // wakilkan guna variable $products
        // return as json response
        $products = Product::all();
        return $products;
    }

    public function store(Request $request){
        // get the request via Request class
        // get the input: name, description, price, stock
        // validate the data, make sure datatype is correct
        // make the Product model save data into 'products' table guna method create()
        // return json response saying store operation successful
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|text',
            'price' => 'required|decimal:10,2',
            'stock' => 'integer|default:0',
        ]);

        // saving/storing data into the products table in database
        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'product' => $product
        ], 201); 
    }
}
