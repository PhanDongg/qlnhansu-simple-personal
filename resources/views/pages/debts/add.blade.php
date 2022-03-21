@extends('layouts.backend')

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Thêm công nợ
                </h1>
            </div>
            @if (Session::has('success'))
                <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('success') }}</h3>
            @endif
            @if (Session::has('fail'))
                <h3 style="color: red; font-size: 15px !important;">{{ Session::get('fail') }}</h3>
            @endif
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content block-content-full">
                <form action="{{ route('debt.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="row push">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8 col-xl-5">
                            <div class="form-group">
                                <label>Tên khách hàng<span class="text-danger">*</span></label>
                                <div class="custom-control custom-switch custom-control-lg mb-2">
                                    <select name="customer_id" tabindex="5" class="form-control" required value="{{ old('') }}"
                                    id="">
                                    @foreach ($customers as $customer )
                                    <option value="{{$customer -> id}}">
                                        {{$customer-> name}}
                                    </option>
                                    @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Tên mặt hàng <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('product_name') is-invalid @enderror"
                                    id="example-text-input" name="product_name" placeholder="Nhập tên mặt hàng"
                                    value="{{ old('product_name') }}">
                                @error('product_name')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Tổng tiền<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('total_price') is-invalid @enderror"
                                    id="example-text-input" name="total_price" placeholder="Nhập tên mặt hàng"
                                    value="{{ old('total_price') }}">
                                @error('total_price')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-email-input">Hình thức thanh toán<span class="text-danger">*</span></label>
                                <select name="pay_type" tabindex="5" class="form-control" required value="{{ old('') }}"
                                id="">
                                <option value="0">Trọn gói</option>
                                <option value="1">Theo tháng</option>
                                <option value="2">Theo quý</option>
                                <option value="3">Theo năm</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Ngày mua<span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                    id="example-text-input" name="start_date" placeholder="Skype"
                                    value="{{ old('') }}">
                                    @error('start_date')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Ngày kết thúc<span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                    id="example-text-input" name="end_date" placeholder="Skype"
                                    value="{{ old('') }}">
                                    @error('end_date')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-email-input">Ghi chú</label>
                                <input type="text" class="form-control @error('note') is-invalid @enderror"
                                    id="example-email-input" name="note" placeholder="Ghi chú"
                                    value="{{ old('note') }}">

                            </div>

                            <div class="form-group">
                                <label>Trạng thái</label>
                                <div class="custom-control custom-switch custom-control-lg mb-2">

                                <select name="status" tabindex="5" class="form-control" required value="{{ old('') }}"
                                id="">
                                <option value="1">Mở</option>
                                <option value="0">Đóng</option>
                                </select>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row items-push">
                        <div class="col-lg-7 offset-lg-4">
                            <button type="submit" class="btn btn-alt-primary">Thêm mới</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
