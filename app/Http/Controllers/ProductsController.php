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
        // return as json response saying store operation successful
        $validated = $request->validate([
            /*
            $table->string('name', 255); //name, String (255), Required
            $table->text('description')->nullable(); //description, Text, Nullable
            $table->decimal('price', 10, 2); //price, Decimal (10,2), Required
            $table->integer('stock')->default(0); //stock, Integer, Default: 0
            */
            'name' => 'required|string|max:255',
            'description' => 'nullable|text',
            'price' => 'required|decimal:10,2',
            'stock' => 'required|integer',
        ]);
        $product = Product::create($validated);
        return response()->json(['message' => 'Product created successfully', 'product' => $product], 201); 
    }
}
