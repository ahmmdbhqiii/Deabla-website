<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function home(): View
    {
        $products = Product::orderBy('id')->get();

        return view('welcome', compact('products'));
    }

    public function blog(): View
    {
        return view('blog');
    }

    public function contact(Request $request): View
    {
        $products = Product::orderBy('id')->get();

        $allowedSizes = ['M', 'L', 'XL', 'XXL'];
        $requestedSize = strtoupper((string) $request->query('size', 'L'));
        $initialSize = in_array($requestedSize, $allowedSizes, true) ? $requestedSize : 'L';

        $requestedProduct = (string) $request->query('product', '');
        $defaultProduct = '';

        if ($requestedProduct !== '' && $products->contains('name', $requestedProduct)) {
            $defaultProduct = $requestedProduct;
        } else {
            $inStock = $products->first(fn (Product $item) => $item->stock > 0);
            $defaultProduct = $inStock?->name ?? ($products->first()?->name ?? '');
        }

        return view('contact', compact('products', 'initialSize', 'defaultProduct'));
    }
}
