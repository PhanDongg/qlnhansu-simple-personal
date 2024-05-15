@extends('layouts.backend')

@section('js_after')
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

        var cleave = new Cleave('#total-money', {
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
                    Khách hàng trả nợ
                </h1>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                href="{{ route('debt-pay.index') }}" title="Trở về trang chủ">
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
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content block-content-full">
                <form action="{{ route('debt-pay.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="row push">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8 col-xl-5">
                            <div class="form-group">
                                <label>Tên khách hàng<span class="text-danger">*</span></label>
                                <div class="custom-control custom-switch custom-control-lg mb-2">
                                    <select name="customer_id" id="select_name" tabindex="5" class="form-control" required>
                                        <option> --- </option>
                                    @foreach ($customers as $customer )
                                    <option value="{{$customer->id}}">
                                        {{$customer-> name}}
                                    </option>
                                    @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Số tiền<span class="text-danger">*</span></label>
                                <input type="text" required min="1000" class="form-control @error('money') is-invalid @enderror"
                                    id="total-money" name="money" placeholder="Nhập số tiền"
                                    value="">
                                @error('money')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="example-text-input">Hình thức thanh toán<span class="text-danger">*</span></label>
                                 <select name="pay_type" tabindex="5" class="form-control" required>
                                    <option value="0">
                                       Thanh toán trực tiếp
                                    </option>
                                    <option value="1">
                                       Thanh toán trực tuyến
                                    </option>
                                    </select>
                            </div>

                            <div class="form-group">
                                <label>Ngày thanh toán<span class="text-danger">*</span></label>
                                <input autocomplete="off" type="text" required class="form-control @error('pay_date') is-invalid @enderror"
                                name="pay_date" placeholder="dd/mm/yyyy"
                                       id="pay_date"
                                    value="{{ old('') }}">
                                    @error('pay_date')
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
                                    <select name="status" tabindex="5" class="form-control" required"
                                    id="">
                                        <option value="0">Chưa duyệt</option>
                                        <option value="1">Đã duyệt</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="upload-image">Upload hình ảnh build</label>
                                <input type="file" class="form-control"
                                       id="upload-image" name="build_image">
                                <div id="image-preview" style="display: none">
                                    <img id="uploaded-image" class="img-fluid" src="" alt="Uploaded Image">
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
