<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')
                    ->get();

        return view('products.index',['products' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function  create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'sku' => 'required|unique:products,sku',
        'price' => 'required|numeric',
        'status' => 'required',
        'image' => 'image|mimes:jpeg,png,jpg|max:20480',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Save product without image
    $product = new Product();
    $product->name = $request->name;
    $product->sku = $request->sku;
    $product->price = $request->price;
    $product->status = $request->status;
    $product->save();

    // Save image
    if ($request->hasFile('image')) {

        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();

        // Create folder if not exists
        if (!file_exists(public_path('uploads/products'))) {
            mkdir(public_path('uploads/products'), 0777, true);
        }

        $image->move(public_path('uploads/products'), $imageName);

        $product->image = $imageName;
        $product->save();
    }

    return redirect()->route('products.index')->with('success', 'Product created successfully.');

}

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', ['product' => $product]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        $product = Product::findOrFail($id);
        $oldImage = $product->image;

        $validator = Validator::make($request->all(), [
        'name' => 'required',
        'sku' => 'required|unique:products,sku,'.$id,
        'price' => 'required|numeric',
        'status' => 'required',
        'image' => 'image|mimes:jpeg,png,jpg|max:102400',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Save product without image
    $product->name = $request->name;
    $product->sku = $request->sku;
    $product->price = $request->price;
    $product->status = $request->status;
    $product->save();

    // Save image
    if ($request->hasFile('image')) {

        if ($oldImage !=null && File::exists(public_path('uploads/products/'.$oldImage))){
            File::delete(public_path('uploads/products/'.$oldImage));
        }

        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();

        // Create folder if not exists
        if (!file_exists(public_path('uploads/products'))) {
            mkdir(public_path('uploads/products'), 0777, true);
        }

        $image->move(public_path('uploads/products'), $imageName);

        $product->image = $imageName;
        $product->save();
    }

    return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image !=null && File::exists(public_path('uploads/products/'.$product->image))){
            File::delete(public_path('uploads/products/'.$product->image));
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');


    }
}
