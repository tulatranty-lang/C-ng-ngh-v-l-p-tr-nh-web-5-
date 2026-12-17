<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Brand;
use Illuminate\Validation\Rule;

class BrandProduct extends Controller
{
    public function AuthLogin()
    {
        if (!Session::has('admin_id')) {
            return redirect('/admin');
        }

        return null;
    }

    public function add_brand_product()
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        return view('admin.add_brand_product');
    }

    public function all_brand_product()
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $all_brand_product = Brand::orderBy('brand_id', 'desc')
            ->get();

        return view('admin.all_brand_product')
            ->with('all_brand_product', $all_brand_product);
    }

    public function save_brand_product(Request $request)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $request->validate([
            'brand_product_name' => 'required|string|max:255',
            'brand_slug' => 'required|string|max:255|unique:tbl_brand,brand_slug',
            'brand_product_desc' => 'required|string',
            'brand_product_status' => 'required|in:0,1',
        ]);

        $brand = new Brand();

        $brand->brand_name = $request->brand_product_name;

        $brand->brand_slug = $request->brand_slug;

        $brand->brand_desc = $request->brand_product_desc;

        $brand->brand_status = $request->brand_product_status;

        $brand->save();

        Session::flash('message', 'Thêm thương hiệu sản phẩm thành công');

        return redirect('/all-brand-product');
    }

    public function unactive_brand_product($brand_product_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $brand = Brand::findOrFail($brand_product_id);

        $brand->brand_status = 0;

        $brand->save();

        Session::flash('message', 'Ẩn thương hiệu sản phẩm thành công');

        return redirect('/all-brand-product');
    }

    public function active_brand_product($brand_product_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $brand = Brand::findOrFail($brand_product_id);

        $brand->brand_status = 1;

        $brand->save();

        Session::flash('message', 'Hiển thị thương hiệu sản phẩm thành công');

        return redirect('/all-brand-product');
    }

    public function edit_brand_product($brand_product_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $edit_brand_product = Brand::findOrFail($brand_product_id);

        return view('admin.edit_brand_product')
            ->with('edit_brand_product', $edit_brand_product);
    }

    public function update_brand_product(
        Request $request,
        $brand_product_id
    )
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $brand = Brand::findOrFail($brand_product_id);

        $request->validate([
            'brand_product_name' => 'required|string|max:255',

            'brand_slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tbl_brand', 'brand_slug')
                    ->ignore($brand->brand_id, 'brand_id'),
            ],

            'brand_product_desc' => 'required|string',

            'brand_product_status' => 'required|in:0,1',
        ]);

        $brand->brand_name = $request->brand_product_name;

        $brand->brand_slug = $request->brand_slug;

        $brand->brand_desc = $request->brand_product_desc;

        $brand->brand_status = $request->brand_product_status;

        $brand->save();

        Session::flash(
            'message',
            'Cập nhật thương hiệu sản phẩm thành công'
        );

        return redirect('/all-brand-product');
    }

    public function delete_brand_product($brand_product_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $brand = Brand::findOrFail($brand_product_id);

        $brand->delete();

        Session::flash(
            'message',
            'Xóa thương hiệu sản phẩm thành công'
        );

        return redirect('/all-brand-product');
    }
}
