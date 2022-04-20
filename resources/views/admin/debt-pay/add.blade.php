@extends('layouts.backend')

@section('js_after')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{'/assets/js/functions/searchAjax.js'}}"></script>

<script type="text/javascript">
    $(document).ready(function () {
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
                href="{{ route('debt-pay.index') }}">
                Trở về trang chủ
                <i class="fas fa-undo"></i>
                </a>
            </div>
            @if (Session::has('success'))
                <script>
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Thêm bản ghi thành công',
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
                        text: 'Xóa bản ghi thất bại!',
                        footer: '<a href="">Đi đến trang trợ giúp.</a>'
                        })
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
                                <input type="date" required class="form-control @error('pay_date') is-invalid @enderror"
                                name="pay_date" placeholder="Ngày thanh toán"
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
