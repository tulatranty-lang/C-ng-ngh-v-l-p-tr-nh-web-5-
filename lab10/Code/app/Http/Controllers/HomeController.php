<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Lấy danh mục sản phẩm đang hiển thị
        $cate_product = DB::table('tbl_category_product')
            ->where('category_status', 1)
            ->orderBy('category_id', 'desc')
            ->get();

        // Lấy thương hiệu sản phẩm đang hiển thị
        $brand_product = DB::table('tbl_brand')
            ->where('brand_status', 1)
            ->orderBy('brand_id', 'desc')
            ->get();

        // Truyền dữ liệu sang giao diện trang chủ
        return view('pages.home')
            ->with('category', $cate_product)
            ->with('brand', $brand_product);
    }

    public function hamtin()
    {
        return view('pages.tintuc');
    }
}