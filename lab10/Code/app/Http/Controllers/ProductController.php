<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ProductController extends Controller {


    public function hamsp() {
    return view('sanpham'); }

    public function AuthLogin() {
        if(!session::has('admin_id')) {
            return redirect('/admin');
        }
        return null;
    }

    public function add_category_product() {
        if($redirect = $this->AuthLogin()) {
            return $redirect;
        }
        return view('admin.add_category_product');
    }

    public function all_category_product() {
        if($redirect = $this->AuthLogin()) {
            return $redirect;
        }
        $all_category_product = DB::table('tbl_category_product')
            ->orderBy('category_id', 'desc')->get();
        return view('admin.all_category_product')->with('all_category_product', $all_category_product);
    }

    public function save_category_product(Request $request) {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $request->validate([
            'category_product_name' => 'required|max:255',
            'slug_category_product' => 'required|max:255|unique:tbl_category_product,slug_category_product',
            'category_product_keywords' => 'required|max:255',
            'category_product_desc' => 'required',
            'category_product_status' => 'required|in:0,1',
        ]);

        $data = array();

        $data['category_name'] = $request->category_product_name;

        $data['category_product_keywords'] =
            $request->category_product_keywords;

        $data['slug_category_product'] =
            $request->slug_category_product;

        $data['category_desc'] =
            $request->category_product_desc;

        $data['category_status'] =
            $request->category_product_status;

        DB::table('tbl_category_product')->insert($data);

        Session::flash('message', 'Thêm danh mục sản phẩm thành công');

        return redirect('/all-category-product');
    }

}