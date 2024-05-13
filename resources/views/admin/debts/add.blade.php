@extends('layouts.backend')

@section('js_after')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{'/assets/js/functions/searchAjax.js'}}"></script>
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
        configureDatePicker('#recurring_payment_date');
        configureDatePicker('#end_date');

        $('#submit').click(function (){
            let startDate =  $('#start_date').val();
            let endDate =  $('#end_date').val();
            let recurringPaymentDate =  $('#recurring_payment_date').val();

            $('#start_date').val(startDate.split("/").reverse().join("-"));
            $('#end_date').val(endDate.split("/").reverse().join("-"));
            $('#recurring_payment_date').val(recurringPaymentDate.split("/")[0]);

        })

        var cleave = new Cleave('#total-price', {
            numeral: true,
            numeralThousandsGroupStyle: 'thousand'
        });

        var cleaveRecurringPayments = new Cleave('#recurring_payments', {
            numeral: true,
            numeralThousandsGroupStyle: 'thousand'
        });


        $('#select_customer').select2();
        $(document).on('keyup', '.select2-search__field', function(){
            let timeout = null;
            let url = "{{ route('debtSearchAjax') }}";

            clearTimeout(timeout);
            timeout = setTimeout(() => {
                let query = $(this).val();
                let _token = $('input[name="_token"]').val();
                searchAjax(url, _token, query, 'select', '#select_customer');
                // this function in /assets/js/functions/searchAjax.js
            }, 100);
        });

        $('.pay_type').change(function (){
            if($(this).val() > 0){
                $('.recurring_payments-form').removeClass('d-none');
                $('.recurring_payment_date-form').removeClass('d-none');
            }else {
                $('.recurring_payments-form').addClass('d-none');
                $('.recurring_payment_date-form').addClass('d-none');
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
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $('#remove-image').click(function() {
            $('#uploaded-image').attr('src', '');
            $('#image-preview').hide();
            $('#upload-image').val('');
        });
    });
</script>

@endsection
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Thêm công nợ
                </h1>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                href="{{ route('debt.index') }}"  title="Trở về trang chủ">
                Trở về trang chủ
                <i class="fas fa-undo"></i>
                </a>
            </div>
             @if (Session::has('success'))
                <script>
                    addSuccess()
                </script>
            @endif
            @if (Session::has('error'))
                <script>
                   addError()
                </script>
            @endif
            @if (Session::has('exist'))
                <script>
                   recordExits()
                </script>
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
                                    <select name="customer_id" id="select_customer"  tabindex="5" class="form-control" required value="{{ old('') }}">
                                        <option>---</option>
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
                                    id="example-text-input" required name="product_name" placeholder="Nhập tên mặt hàng"
                                    value="{{ old('product_name') }}">
                                @error('product_name')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Tổng tiền (VNĐ)<span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('total_price') is-invalid @enderror"
                                    id="total-price" required name="total_price" placeholder="Nhập tổng số tiền"
                                    value="{{ old('total_price') }}">
                                @error('total_price')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-email-input">Hình thức thanh toán<span class="text-danger">*</span></label>
                                <?php echo \App\Helpers\Helper::renderSelectPackage('pay_type',0,'required','form-control pay_type',5);?>
                            </div>

                            <div class="form-group recurring_payments-form d-none">
                                <label for="recurring_payments">Tiền thanh toán định kỳ</label>
                                <input type="text" class="form-control @error('recurring_payments') is-invalid @enderror"
                                       id="recurring_payments" name="recurring_payments" value="0" placeholder="Tiền thanh toán định kỳ">

                            </div>

                            <div class="form-group recurring_payment_date-form d-none">
                                <label for="recurring_payment_date">Ngày thanh toán</label>
                                <input autocomplete="off" type="text" class="form-control @error('recurring_payment_date') is-invalid @enderror"
                                       id="recurring_payment_date" name="recurring_payment_date" placeholder="dd/mm/yyyy">

                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Ngày mua<span class="text-danger">*</span></label>
                                <input autocomplete="off" type="text" class="form-control @error('start_date') is-invalid @enderror"
                                    id="start_date" name="start_date" placeholder="dd/mm/yyyy"
                                    value="{{ old('start_date') }}">
                                    @error('start_date')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Ngày kết thúc</label>
                                <input autocomplete="off" type="text" class="form-control @error('end_date') is-invalid @enderror"
                                    id="end_date" name="end_date" placeholder="dd/mm/yyyy"
                                    value="{{ old('end_date') }}">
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
                                <?php echo \App\Helpers\Helper::renderSelectStatus('status',1,'required','form-control',5);?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="upload-image">Upload hình ảnh build</label>
                                <input type="file" class="form-control"
                                       id="upload-image" name="build_image"
                                       value="">
                                <div id="image-preview" style="display: none;">
                                    <img id="uploaded-image" class="img-fluid" src="#" alt="Uploaded Image">
                                    <button id="remove-image" class="btn btn-alt-primary" type="button">Xóa ảnh</button>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row items-push">
                        <div class="col-lg-7 offset-lg-4">
                            <button id="submit" type="submit" class="btn btn-alt-primary" title="Thêm mới">Thêm mới</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
