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
    <script>
          ClassicEditor
            .create( document.querySelector( '#editor' ) )
            .then (editor => {
                console.log( 'Editor was initialized', editor );
                contentEditor = editor;
            } )
            .catch( error => {
                console.error( error );
            } );

                $(document).ready(function () {
                    const content =  contentEditor.getData()
                    console.log(content)
                });

                $('#send').click(function (e) {
                var _token =  document.querySelector('input[name="_token"]').value
                console.log(_token)
                var title =  document.querySelector('#title').value
                console.log(title)
                var recipients =  document.querySelector('#recipients').value
                console.log(recipients)
                const content =  contentEditor.getData()
                console.log(content)
                console.log(_token)

                if(title == "") {
                    alert('Hãy nhập tiêu đề')
                }
                else {
                    $.ajax({
                        headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url : '{{ route('mail_send') }}',
                        type : 'POST',

                        dataType:'text',
                        data : {
                            _token: _token,
                            title : title,
                            content: content,
                            recipients : recipients
                        },
                        success : function (response){
                            console.log(response)
                        }
                    });
                }
            })


    </script>
@endsection
@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Tạo E-mail
                </h1>
            </div>
            @if (Session::has('success'))
                <h3 style="color: blue; font-size: 15px !important;">{{ Session::get('success') }}</h3>
            @endif
            @if (Session::has('fail'))
                <h3 style="color: red; font-size: 15px !important;">{{ Session::get('fail') }}</h3>
            @endif
        </div>

    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content block-content-full">
                <form action="{{ route('mail.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="row push">
                        <div class="col-lg-4"></div>
                        <div class="col-lg-8 col-xl-5">

                            <div class="form-group">
                                <label for="example-text-input">Tiêu đề </label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    name="title" id="title" required placeholder="Nhập tiêu đề mail">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1" class="form-label">Nội dung </label>
                                <textarea name="content" id="editor">
                                    &lt;p&gt;This is some sample content.&lt;/p&gt;
                                </textarea>
                            </div>

                            <div class="form-group">
                                <label>Đối tượng nhận mail <span class="text-danger">*</span></label>
                                  <select name="recipients" tabindex="5" class="form-control" required value="{{ old('') }}"
                                id="recipients">
                                    <option value="0">Tất cả</option>
                                    <option value="1">Trong nước</option>
                                    <option value="2">Quốc tê</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row items-push">
                        <div class="col-lg-7 offset-lg-4">
                            <a id="send" class="btn btn-alt-primary">Gửi</a>
                            <button type="submit" class="btn btn-alt-success">Lưu lại</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
