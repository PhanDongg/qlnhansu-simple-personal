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
    <script src="{{ asset('js/pages/tables_datatables.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{'/assets/js/functions/searchAjax.js'}}"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('#pay_date').datepicker({
                dateFormat: "dd/mm/yy",
                autoclose: true,
                keyboardNavigation: false,
                todayHighlight: true,
                changeMonth: true,
                changeYear: true
            });
            $('#pay_date').keydown(false);

            $('#submit').click(function (){
                let val =  $('#pay_date').val();
                $('#pay_date').val(val.split("/").reverse().join("-"));
            })

            var cleave = new Cleave('#money', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
             $('#select_name').select2();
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

            $('#upload-image').change(function() {
                readURL(this);
            });

            function readURL(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('#uploaded-image').attr('src', e.target.result);
                        $('#image-preview').show();
                        $('#check_uploaded').val('has-data');
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }

            $('#remove-image').click(function() {
                $('#uploaded-image').attr('src', '');
                $('#image-preview').hide();
                $('#upload-image').val('');
                $('#check_uploaded').val('null');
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
                href="{{ route('debt-pay.index') }}" title="Trở về trang chủ">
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
                updateSuccess()
            </script>
            @endif
            @if (Session::has('error'))
            <script>
                updateError()
            </script>
            @endif
            <form style="width: 100%" action="{{ route('debt-pay.update', $pay->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <div class="form-group">
                            <label>Tên khách hàng <span class="text-danger">*</span></label>
                            <div class="custom-control custom-switch custom-control-lg mb-2">
                                <select name="customer_id" id="select_name"tabindex="5" class="form-control" id="">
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
                        <input type="text" tabindex="2" class="form-control" id="money" name="money" required min="1000"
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
                            <option @if ($pay->pay_type == 0) selected @endif value="0">Thanh toán trực tiếp</option>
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
                        <input autocomplete="off" type="text" tabindex="2" class="form-control" name="pay_date" required
                               id="pay_date"
                            value="{{ date('d/m/Y', strtotime($pay->pay_date)) }}" aria-describedby="emailHelp">
                    </div>


                    <div class="mb-3 col-lg-6">
                        <label for="example-text-input">Ghi chú <span class="text-danger">*</span> </label>
                        <input type="text" class="form-control @error('end_date') is-invalid @enderror"
                            id="example-text-input" name="note" placeholder="Ghi chú" value="{{ $pay->note }}">
                    </div>


                    <div class="mb-3 col-lg-6">
                        <label for="exampleInputEmail1" class="form-label"> Trạng thái <span
                                class="text-danger">*</span></label>
                        <select name="status" tabindex="5" class="form-control">
                            <option @if ($pay->status == 0) selected @endif value="0"> Chưa duyệt</option>
                            <option @if ($pay->status == 1) selected @endif value="1"> Đã duyệt </option>
                        </select>
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('total_price')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label for="upload-image">Upload hình ảnh build</label>
                        <input type="file" class="form-control"
                               id="upload-image" name="build_image">
                        <div id="image-preview" @if (empty($pay->build_image)) style="display: none" @endif>
                            <img id="uploaded-image" class="img-fluid" src="{{ $pay->build_image  }}" alt="Uploaded Image">
                            <input class="d-none" id="check_uploaded" type="hide" name="check_uploaded">
                            <button id="remove-image" class="btn btn-alt-primary" type="button">Xóa ảnh</button>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button id="submit" type="submit" tabindex="15" class="btn btn-primary " title="Lưu lại">Lưu lại</button>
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
