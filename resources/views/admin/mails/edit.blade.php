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
    <link href="/js/plugins/summernote/summernote.css" rel="stylesheet">
    <script src="/js/plugins/summernote/summernote.js"></script>
    <script src="{{'/assets/js/functions/searchAjax.js'}}"></script>
    <script type="text/javascript">
        $(function () {
            $('#summernote').summernote({
                height: 450
            });
            $('#customer_ids').select2();

            $(document).on('change', '#recipients', function(e) {
                e.preventDefault()
                let timeout = null;
                let url = $(this).data('url')
                let recipients = $(this).val()
                let _token = $('input[name="_token"]').val();
                console.log( $(this).val())
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                searchAjax(url, _token, recipients, 'select', '#customer_ids' );
                }, 100);
            })

            $(document).on('keyup', '.select2-search__field', function(e) {
                let timeout = null;
                let url = "{{ route('getCustomerName') }}"
                let file = $('#recipients').val()
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    let query = $(this).val();
                    let _token = $('input[name="_token"]').val();
                    searchAjax(url, _token, query, 'select', '#customer_ids', file);
                    // this function in /assets/js/functions/searchAjax.js
                }, 100);
            })
        });

    </script>
@endsection

@section('content')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Chỉnh sửa thư điện tử
                </h1>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                href="{{ route('mail.index') }}" title="Trở về trang chủ">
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
            @if (Session::has('fail'))
                <script>
                    updateError()
                </script>
            @endif

            <form style="width: 100%" action="{{ route('mail.update', $mail->id) }}" method="POST">
                @csrf
                @method('put')
                <div class="row">

                    <div class="mb-3 col-lg-12">
                        <label for="exampleInputEmail1" class="form-label"> Tiêu đề </label>
                        <input type="text" tabindex="2" class="form-control" name="title" required
                            value="{{$mail->title}}" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('title')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-12">
                        <label for="exampleInputEmail1" class="form-label">Nội dung </label>
                       <textarea id="summernote" name="editordata">{{$mail->content}}</textarea>
                        <div id="emailHelp" class="form-text">
                            <span style="color: red">
                                @error('content')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>


                    {{-- đối tượng gửi --}}
                    <div class="mb-3 col-lg-12">
                        <div class="form-group">
                            <label> Đối tượng gửi </label>
                            <div class="custom-control custom-switch custom-control-lg mb-2">
                                <select id="recipients" data-url="{{ route('getCustomerIds') }}" name="recipients" tabindex="5" class="form-control" id="">
                                    <option @if($mail->recipients == 2) selected @endif value="2">Tất cả</option>
                                    <option @if($mail->recipients == 0) selected @endif value="0">Trong nước</option>
                                    <option @if($mail->recipients == 1) selected @endif value="1">Quốc tế</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-12">
                        <div class="form-group">
                            <label> Khách hàng cụ thể </label>
                            <div class="custom-control custom-switch custom-control-lg mb-2">
                                <select id="customer_ids" class="form-control" name="customer_ids[]" multiple="multiple">
                                    @if($customer_selected != null)
                                        @foreach ($customer_selected as $item)
                                            <option selected value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    @endif

                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}" >{{ $customer->name }}</option>
                                    @endforeach

                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button type="submit" tabindex="15" class="btn btn-primary ">Lưu lại</button>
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
