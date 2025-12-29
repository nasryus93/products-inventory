<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductsController extends Controller
{   // get all, store, update, destroy

    public function index(){
        // tarik data dari 'products' table
        // guna Product model
        // guna method all()
        // wakilkan guna variable $products
        // return as json response
        $products = Product::all();
        //return response()->json($products, 200);
        return response()->json($products, Response::HTTP_OK);
    }

    public function show($id){
        // find the product by id using Product model and method findOrFail()
        // return as json response
        $product = Product::findOrFail($id);
        return response()->json($product, Response::HTTP_OK);
    }

    public function store(Request $request){
        // get the request via Request class
        // get the input: name, description, price, stock
        // validate the data, make sure datatype is correct
        // make the Product model save data into 'products' table guna method create()
        // return json response saying store operation successful
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:65535',
            'price' => 'required|numeric|min:0|max:99999999.99', //|decimal:2',
            //'price' => 'required|required:decimal:10,2',
            //'price' => 'required|decimal:10,2',
            'stock' => 'integer',
        ]);

        // saving/storing data into the products table in database
        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Added successfully',
            'data' => $product
        //], 201);
        ], Response::HTTP_CREATED);
    }

    public function update(Request $request, $id){
        // get the request via Request class
        // get the input: name, description, price, stock
        // validate the data, make sure datatype is correct
        // find the product by id using Product model and method findOrFail()
        // update the product details using method update()
        // return json response saying update operation successful
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string|max:65535',
            //'price' => 'sometimes|required:decimal:10,2',
            //'price' => 'sometimes|required|decimal:10,2',
            'price' => 'required|numeric|min:0|max:99999999.99', //|decimal:2',
            'stock' => 'sometimes|integer',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Updated successfully',
            'data' => $product
        //], 200);
        ], Response::HTTP_OK);
    }

    public function destroy($id){
        // find the product by id using Product model and method findOrFail()
        // delete the product using method delete()
        // return json response saying delete operation successful
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully'
        //], 204);
        ], Response::HTTP_NO_CONTENT);
    }

}
