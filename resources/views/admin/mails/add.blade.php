@extends('layouts.backend')

@section('js_after')
    <!-- Page JS Plugins -->
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.print.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/buttons/buttons.colVis.min.js') }}"></script>
    <script src="{{'/assets/js/functions/searchAjax.js'}}"></script>
    <script src="{{ asset('js/pages/tables_datatables.js') }}"></script>
    <link href="/js/plugins/summernote/summernote.css" rel="stylesheet">
    <script src="/js/plugins/summernote/summernote.js"></script>
    <script type="text/javascript">
        $(function() {
            $('#summernote').summernote({
                height: 450
            });
            //On.helper('summernote');
            $('#send').click(function(e) {
                e.preventDefault();
                let title = $('#title').val();
                let recipients = $('#recipients').val()
                let content = $("#summernote").val()
                let customer_ids = $('#customer_ids').val()
                let url = $(this).data('url')
                if (title == "") {
                    lostOfTitle()
                } else {
                    activeMailSuccess()
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: url,
                        type: 'POST',
                        dataType: 'text',
                        data: {
                            title: title,
                            content: content,
                            recipients: recipients,
                            customer_ids: customer_ids
                        },
                        success: function(response) {
                            location.reload(
                                sendSuccess()
                            )
                        }
                    });
                }
            });
            $('#customer_ids').select2();

            $(document).on('change', '#recipients', function(e) {
                e.preventDefault()
                let timeout = null;
                let url = $(this).data('url')
                let recipients = $(this).val()
                let _token = $('input[name="_token"]').val();
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                searchAjax(url, _token, recipients, 'select', '#customer_ids');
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
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Tạo E-mail
                </h1>
                <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{ route('mail.index') }}" title="Trở về trang chủ">
                    Trở về trang chủ
                    <i class="fas fa-undo"></i>
                </a>
            </div>
            @if (Session::has('success'))
                <script>
                    addSuccess()
                </script>
            @endif
            @if (Session::has('fail'))
                <script>
                    addError()
                </script>
            @endif
        </div>

    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content block-content-full">
                <form action="{{ route('mail.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="row push">
                        <div class="col-lg-2"></div>
                        <div class="col-lg-8 col-xl-8">

                            <div class="form-group">
                                <label for="example-text-input">Tiêu đề </label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title"
                                    id="title" required placeholder="Nhập tiêu đề mail">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1" class="form-label">Nội dung </label>
                                <textarea id="summernote" name="editordata"></textarea>

                            </div>

                            <div class="form-group">
                                <label>Đối tượng nhận mail <span class="text-danger">*</span></label>
                                <select id="recipients" data-url="{{ route('getCustomerIds') }}" name="recipients"
                                tabindex="5" class="form-control" required id="recipients">
                                    <option value="2">Tất cả</option>
                                    <option value="0">Trong nước</option>
                                    <option value="1">Quốc tế</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label> Khách hàng cụ thể </label>
                                <select id="customer_ids" class="form-control" name="customer_ids[]" multiple="multiple">
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row items-push">
                        <div class="col-lg-7 offset-lg-4">
                            <div id="send" data-url="{{route('sendAndSave')}}" class="btn btn-alt-primary" title="Gửi">Gửi</div>
                            <button type="submit" class="btn btn-alt-success" title="Lưu lại">Lưu lại</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
