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
    <script src="{{'/assets/js/functions/searchAjax.js'}}"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            var cleave = new Cleave('#count_money', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });

            $('#select_name').select2();
            $(document).on('keyup', '.select2-search__field', function(){
            let timeout = null;
            let url = "{{ route('debtSearchAjax') }}";

            clearTimeout(timeout);
            timeout = setTimeout(() => {
                let query = $(this).val();
                let _token = $('input[name="_token"]').val();
                searchAjax(url, _token, query, 'select', '#select_name');
                // this function in /assets/js/functions/searchAjax.js
            }, 100);
            });
        });
    </script>
@endsection

@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Chỉnh sửa công nợ
                </h1>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                href="{{ route('debt.index') }}">
                Trở về trang chủ
                <i class="fas fa-undo"></i>
                </a>
            </div>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="container">
            @if (Session::has('success'))
            <script>
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Cập nhật bản ghi thành công',
                    showConfirmButton: false,
                    timer: 1500
                    })
            </script>
            @endif
            @if (Session::has('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Cập nhật bản ghi thất bại!',
                    footer: '<a href="">Đi đến trang trợ giúp.</a>'
                    })
            </script>
            @endif

            <form style="width: 100%" action="{{ route('debt.update', $debt->id) }}" method="post">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <div class="form-group">
                            <label>Tên khách hàng <span class="text-danger">*</span></label>
                            <div class="custom-control custom-switch custom-control-lg mb-2">
                                <select name="customer_id" id="select_name" tabindex="5" class="form-control" id="">
                                    <option value="{{$debt->customer->id}}">{{$debt->customer->name}}</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}">
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tên mặt hàng <span
                                class="text-danger">*</span></label>
                        <input type="text" tabindex="2" class="form-control" name="product_name" required
                            value="{{ $debt->product_name }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('product_name')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label">Tổng tiền <span
                                class="text-danger">*</span></label>
                        <input type="text" tabindex="9" name="total_price" required value="{{ $debt->total_price }}"
                            class="form-control" id="count_money" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('total_price')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="example-email-input">Hình thức thanh toán <span class="text-danger">*</span></label>
                        <select name="pay_type" tabindex="5" class="form-control">
                            <option @if ($debt->pay_type == 0) selected @endif value="0">Trọn gói</option>
                            <option @if ($debt->pay_type == 1) selected @endif value="1">Theo tháng</option>
                            <option @if ($debt->pay_type == 2) selected @endif value="2">Theo quý</option>
                            <option @if ($debt->pay_type == 3) selected @endif value="3">Theo năm</option>
                        </select>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="example-email-input">Trạng thái <span class="text-danger">*</span></label>
                        <select name="status" tabindex="5" class="form-control">
                            <option @if ($debt->status == 0) selected @endif value="0">Đóng</option>
                            <option @if ($debt->status == 1) selected @endif value="1">Mở</option>
                        </select>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="example-text-input">Ngày mua <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                            id="example-text-input" name="start_date" placeholder="Skype" value="{{ $debt->start_date }}">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('start_date')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="example-text-input">Ngày kết thúc <span class="text-danger">*</span> </label>
                        <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                            id="example-text-input" name="end_date" placeholder="Skype" value="{{ $debt->end_date }}">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('end_date')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>


                    <div class="mb-3 col-lg-6">
                        <label for="example-email-input">Ghi chú <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('note') is-invalid @enderror" id="example-email-input"
                            name="note" value="{{ $debt->note }}">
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
