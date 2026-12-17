@extends('admin_layout')
@section('admin_content')
<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Cập nhật thương hiệu sản phẩm
            </header>
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <div class="panel-body">

                <div class="position-center">
                    <form role="form"
                        action="{{URL::to('/update-brand-product/'.$edit_brand_product->brand_id)}}"
                        method="post">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <label for="brand_name">Tên thương hiệu</label>

                            <input type="text"
                                name="brand_product_name"
                                class="form-control"
                                id="brand_name"
                                value="{{ old('brand_product_name', $edit_brand_product->brand_name) }}"
                                required>
                        </div>
                        <div class="form-group">
                            <label for="brand_slug">Slug</label>

                            <input type="text"
                                name="brand_slug"
                                class="form-control"
                                id="brand_slug"
                                value="{{ old('brand_slug', $edit_brand_product->brand_slug) }}"
                                required>
                        </div>
                        <div class="form-group">
                            <label for="brand_desc">Mô tả thương hiệu</label>

                            <textarea style="resize: none"
                                    rows="8"
                                    class="form-control"
                                    name="brand_product_desc"
                                    id="brand_desc"
                                    required>{{ old('brand_product_desc', $edit_brand_product->brand_desc) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="brand_status">Hiển thị</label>

                            <select name="brand_product_status"
                                    id="brand_status"
                                    class="form-control input-sm m-bot15">

                                <option value="0"
                                    @selected(old('brand_product_status', $edit_brand_product->brand_status) == 0)>
                                    Ẩn
                                </option>

                                <option value="1"
                                    @selected(old('brand_product_status', $edit_brand_product->brand_status) == 1)>
                                    Hiển thị
                                </option>

                            </select>
                        </div>
                        <button type="submit"
                                name="update_brand_product"
                                class="btn btn-info">
                            Cập nhật thương hiệu
                        </button>
                        <a href="{{URL::to('/all-brand-product')}}"
                            class="btn btn-default">
                            Quay lại
                        </a>
                    </form>
                </div>

            </div>
        </section>
    </div>
</div>
@endsection
