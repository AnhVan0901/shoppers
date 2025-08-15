<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Session;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // Lấy query tìm kiếm
        $query = $request->input('q');

        // Nếu có từ khóa, tìm kiếm bằng Meilisearch (tăng độ chính xác)
        if ($query) {
            $products = Product::search($query, function ($meilisearch, $query, $options) {
                $options['matchingStrategy'] = 'all'; // yêu cầu khớp tất cả từ
                return $meilisearch->search($query, $options);
            })->get();

            $categories = Category::all();

            return view('shop', compact('products', 'categories', 'query'))
                ->with(['gender' => null, 'category_id' => null]);
        }

        // Bộ lọc session
        if ($request->has('gender')) {
            session(['filter_gender' => $request->gender]);
        }

        if ($request->has('category_id')) {
            session(['filter_category_id' => $request->category_id]);
        }

        if ($request->has('reset')) {
            session()->forget(['filter_gender', 'filter_category_id', 'filter_price_min', 'filter_price_max']);
        }

        $gender = session('filter_gender');
        $category_id = session('filter_category_id');
        $price_min = session('filter_price_min');
        $price_max = session('filter_price_max');

        $products = Product::query()
            ->when($gender, fn($q) => $q->where('gender', $gender))
            ->when($category_id, fn($q) => $q->where('category_id', $category_id))
            ->when($price_min !== null && $price_max !== null, function ($q) use ($price_min, $price_max) {
                $q->whereBetween('price', [(int) $price_min, (int) $price_max]);
            })
            ->paginate(9);

        $categories = Category::whereHas('products', function ($query) use ($gender) {
            if ($gender) {
                $query->where('gender', $gender);
            }
        })->get();

        return view('shop', compact('products', 'categories', 'gender', 'category_id'));
    }

    public function setPriceFilter(Request $request)
    {
        session([
            'filter_price_min' => $request->price_min,
            'filter_price_max' => $request->price_max
        ]);

        return response()->json(['status' => 'success']);
    }
}

