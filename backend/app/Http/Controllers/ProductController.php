<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Catalogue;
use Illuminate\Http\Request;

/**
 * The products. catalogue() answers the list page with its filters; the other
 * lists are the older addresses of the API. Every list has an end, so the size
 * of an answer does not grow with the shop.
 */
class ProductController extends Controller
{
    private const RELATED = 4;

    public function catalogue(Request $request)
    {
        return (new Catalogue($request->query()))->answer();
    }

    /** All products, or the ones named in ids=1,2,3: a basket kept in the browser knows only their numbers. */
    public function index(Request $request)
    {
        $ids = $request->query('ids');
        $wanted = is_string($ids) ? array_slice(array_filter(array_map(intval(...), explode(',', mb_substr($ids, 0, 400)))), 0, Catalogue::LARGEST_PAGE) : null;

        return $this->few(Product::when($wanted !== null, fn ($query) => $query->whereIn('id', $wanted)));
    }

    public function show($id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product, 200);
    }

    /** Others from the same department, the nearest price first. */
    public function related(Product $product)
    {
        return Product::where('category', $product->category)->whereKeyNot($product->id)->limit(Catalogue::LARGEST_PAGE)->get()
            ->sortBy(fn (Product $other) => abs($other->final_price - $product->final_price))->take(self::RELATED)->values();
    }

    public function categories()
    {
        return response()->json(Product::distinct()->pluck('category'));
    }

    public function brands($category)
    {
        return response()->json(Product::where('category', $category)->distinct()->pluck('brand'));
    }

    public function productsByCategory($category)
    {
        return $this->few(Product::where('category', $category));
    }

    public function productsByBrand($brand)
    {
        return $this->few(Product::where('brand', $brand));
    }

    public function search(Request $request)
    {
        return $this->few(Catalogue::matching(Product::query(), Catalogue::words($request->query('query'))));
    }

    private function few($query)
    {
        return response()->json($query->orderBy('id')->limit(Catalogue::LARGEST_PAGE)->get(), 200);
    }
}
