@extends('layouts.backend')

@section('css_before')
    <!-- Page JS Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables/buttons-bs4/buttons.bootstrap4.min.css') }}">
@endsection

@section('js_after')
    <!-- Page JS Plugins -->
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.print.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.colVis.min.js') }}"></script>

    <!-- Page JS Code -->
    <script src="{{ asset('js/pages/tables_datatables.js') }}"></script>
@endsection

@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Chỉnh sửa công nợ
                </h1>
            </div>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="container">
            @if (Session::has('success'))
                <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('success') }}</h3>
            @endif
            @if (Session::has('fail'))
                <h3 style="color: red; font-size: 15px !important;">{{ Session::get('fail') }}</h3>
            @endif

            <form style="width: 100%" action="{{ route('debt-pay.update', $pay->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <div class="form-group">
                            <label>Tên khách hàng <span class="text-danger">*</span></label>
                            <div class="custom-control custom-switch custom-control-lg mb-2">
                                <select name="customer_id" tabindex="5" class="form-control" id="">
                                    {{-- @dd($pay->customer->id) --}}
                                    @foreach ($customers as $customer)
                                        <option @if ($pay->customer->id == $customer->id) selected @endif
                                            value="{{ $customer->id }}">
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Số tiền (VNĐ) <span
                                class="text-danger">*</span></label>
                        <input type="number" tabindex="2" class="form-control" name="money" required min="1000"
                            value="{{$pay->money }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('money')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label"> Hình thức thanh toán <span
                                class="text-danger">*</span></label>
                        <select name="pay_type" tabindex="5" class="form-control">
                            <option @if ($pay->pay_type == 0) selected @endif value="0">Thanh toán tiền mặt</option>
                            <option @if ($pay->pay_type == 1) selected @endif value="1">Thanh toán trực tuyến </option>
                        </select>
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('total_price')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label"> Ngày thanh toán <span
                                class="text-danger">*</span></label>
                        <input type="date" tabindex="2" class="form-control" name="pay_date" required
                            value="{{ $pay->pay_date }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>


                    <div class="mb-3 col-lg-6">
                        <label for="example-text-input">Ghi chú <span class="text-danger">*</span> </label>
                        <input type="text" class="form-control @error('end_date') is-invalid @enderror"
                            id="example-text-input" name="note" placeholder="Ghi chú" value="{{ $pay->note }}">
                    </div>


                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label"> Hình thức thanh toán <span
                                class="text-danger">*</span></label>
                        <select name="pay_type" tabindex="5" class="form-control">
                            <option @if ($pay->pay_status == 0) selected @endif value="0"> Chưa duyệt</option>
                            <option @if ($pay->pay_status == 1) selected @endif value="1"> Đã duyệt </option>
                        </select>
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('total_price')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button type="submit" tabindex="15" class="btn btn-primary ">Submit</button>
                    </div>

                </div>
            </form>

        </div>
        <!-- END Dynamic Table Full -->

        <!-- Dynamic Table with Export Buttons -->

        <!-- END Dynamic Table with Export Buttons -->
    </div>
    <!-- END Page Content -->
@endsection
