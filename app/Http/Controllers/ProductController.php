<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request){
        $query = Product::with('category')->latest();

        if($request->filled('keyword')){
            $query->where('name', 'like', '%'.$request->keyword.'%');
        }
        if($request->filled('category_id')){
            $query->where('category_id', $request->category_id);
        }

        $products = $query->paginate(10)->withQueryString();

        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function show($id){
        $products = Product::with('category')->findOrFail($id);

        return view('products.show', compact('products'));
    }
}
