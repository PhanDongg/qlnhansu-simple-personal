@extends('layouts.backend')

@section('js_after')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{'/assets/js/functions/searchAjax.js'}}"></script>
    <script type="text/javascript">
        window.onload = function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        }
    </script>
    <script type="text/javascript">
        $(document).ready(function () {

            function configureDatePicker(selector) {
                $(selector).datepicker({
                    dateFormat: "dd/mm/yy",
                    autoclose: true,
                    keyboardNavigation: false,
                    todayHighlight: true,
                    changeMonth: true,
                    changeYear: true
                });
                $(selector).keydown(false);
            }

            configureDatePicker('#start_date');
            configureDatePicker('#end_date');

            $('#submit').click(function () {
                let startDate = $('#start_date').val();
                let endDate = $('#end_date').val();

                $('#start_date').val(startDate.split("/").reverse().join("-"));
                $('#end_date').val(endDate.split("/").reverse().join("-"));

            })

            var cleave = new Cleave('#count_money', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            })

            var cleaveRecurringPayments = new Cleave('#recurring_payments', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });

            $('#select_name').select2();
            $(document).on('keyup', '.select2-search__field', function () {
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

            $('.pay_type').change(function () {
                if ($(this).val() > 0) {
                    $('.recurring_payments-form').removeClass('d-none');
                    $('.recurring_payment_date-form').removeClass('d-none');
                } else {
                    $('.recurring_payments-form').addClass('d-none');
                    $('.recurring_payment_date-form').addClass('d-none');
                    $('#recurring_payments').val('');
                    $('#recurring_payment_date').val('');
                }
            })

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
                   href="{{ route('debt.index') }}" title="Trở về trang chủ">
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
                    updateSuccess();
                </script>
            @endif
            @if (Session::has('error'))
                <script>
                    updateError();
                </script>
            @endif

            <form style="width: 100%" action="{{ route('debt.update', $debt->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('put')
                <div class="row">
                    <div class="mb-3 col-lg-6">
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
                        <input type="text" tabindex="9" name="total_price" required
                               value="{{ str_replace('.00','',$debt->total_price) }}"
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
                        <select name="pay_type" tabindex="5" class="form-control pay_type">
                            <option @if ($debt->pay_type == 0) selected @endif value="0">Trọn gói</option>
                            <option @if ($debt->pay_type == 1) selected @endif value="1">Theo tháng</option>
                            <option @if ($debt->pay_type == 2) selected @endif value="2">Theo quý</option>
                            <option @if ($debt->pay_type == 3) selected @endif value="3">Theo năm</option>
                        </select>
                    </div>

                    <div class="mb-3 col-lg-6 recurring_payments-form @if ($debt->pay_type < 1) d-none @endif">
                        <label for="recurring_payments">Tiền thanh toán định kỳ</label>
                        <input type="text" class="form-control @error('recurring_payments') is-invalid @enderror"
                               id="recurring_payments" name="recurring_payments"
                               value="{{ str_replace('.00','',$debt->recurring_payments) }}"
                               placeholder="Tiền thanh toán định kỳ">
                    </div>

                    <div class="mb-3 col-lg-6 recurring_payment_date-form @if ($debt->pay_type < 1) d-none @endif">
                        <label for="recurring_payment_date">Ngày thanh toán</label>
                        <input type="text" class="form-control @error('recurring_payment_date') is-invalid @enderror"
                               id="recurring_payment_date" name="recurring_payment_date" placeholder="Ngày thanh toán"
                               value="{{ $debt->recurring_payment_date }}">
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
                        <input autocomplete="off" type="text"
                               class="form-control @error('start_date') is-invalid @enderror"
                               id="start_date" name="start_date" placeholder="dd/mm/yyyy"
                               value="{{ date('d/m/Y',strtotime($debt->start_date)) }}">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('start_date')
                                {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="example-text-input">Ngày kết thúc </label>
                        <input autocomplete="off" type="text"
                               class="form-control @error('end_date') is-invalid @enderror"
                               id="end_date" name="end_date" placeholder=""
                               value="{{ !empty($debt->end_date)?date('d/m/Y',strtotime($debt->end_date)):'' }}">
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
                        <input type="text" class="form-control @error('note') is-invalid @enderror"
                               id="example-email-input"
                               name="note" value="{{ $debt->note }}">
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label for="upload-image">Upload hình ảnh build</label>
                        <input type="file" class="form-control"
                               id="upload-image" name="build_image">
                        <div id="image-preview" @if (empty($debt->build_image)) style="display: none" @endif>
                            <img id="uploaded-image" class="img-fluid" src="{{ $debt->build_image  }}" alt="Uploaded Image">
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
