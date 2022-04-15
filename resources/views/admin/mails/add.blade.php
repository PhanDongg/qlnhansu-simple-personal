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
    <!-- Page JS Code -->
    <script src="{{ asset('js/pages/tables_datatables.js') }}"></script>
    <link href="/js/plugins/summernote/summernote.css" rel="stylesheet">
    <script src="/js/plugins/summernote/summernote.js"></script>
    <script type="text/javascript">

        $(function () {
            $('#summernote').summernote({
                height: 450
            });
            //On.helper('summernote');
            $('#send').click(function (e) {

                e.preventDefault();
                //var token = $('input[name="_token"]').val()
                var title = $('#title').val();
                var recipients = $('#recipients').val();
                var content = $("#summernote").val();

                if(title == "") {
                            alert('Hãy nhập tiêu đề')
                        }
                        else {

                              Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Thêm bản ghi thành công',
                        showConfirmButton: false,
                        timer: 1500
                        })
                        Swal.fire({
                        title: 'Đã kích hoạt trạng thái gửi thư điện thử ',
                        icon: 'info',
                        html:
                             "Vui lòng chờ trong giây lát.",
                        showCloseButton: true,
                        showCancelButton: true,
                        focusConfirm: false,
                        })
                            $.ajax({
                                headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                url : '{{ route('sendAndSave') }}',
                                type : 'POST',

                                dataType:'text',
                                data : {
                                    //_token: token,
                                    title : title,
                                    content: content,
                                    recipients : recipients
                                },
                                success : function (response){
                                    location.reload(
                                        Swal.fire({
                                        position: 'center',
                                        icon: 'success',
                                        title: 'Gửi E-mail thành công',
                                        showConfirmButton: false,
                                        timer: 1500
                                        })
                                    )
                                }
                            });
                        }
            });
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
                  <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary"
                href="{{ route('mail.index') }}">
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
            @if (Session::has('fail'))
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Thêm bản ghi thất bại!',
                        footer: '<a href="">Đi đến trang trợ giúp.</a>'
                        })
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
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    name="title" id="title" required placeholder="Nhập tiêu đề mail">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1" class="form-label">Nội dung </label>
                                <textarea id="summernote" name="editordata"></textarea>

                            </div>

                            <div class="form-group">
                                <label>Đối tượng nhận mail <span class="text-danger">*</span></label>
                                  <select name="recipients" tabindex="5" class="form-control" required id="recipients">
                                    <option value="0">Trong nước</option>
                                    <option value="1">Quốc tê</option>
                                    <option value="2">Tất cả</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row items-push">
                        <div class="col-lg-7 offset-lg-4">
                            <div id="send" class="btn btn-alt-primary">Gửi</div>
                            <button type="submit" class="btn btn-alt-success">Lưu lại</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
