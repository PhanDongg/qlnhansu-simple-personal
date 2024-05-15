@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.4.0/cleave.min.js"></script>
{{--    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>--}}
    <script src="{{ asset('/assets/ckeditor/build/ckeditor.js') }}"></script>
    <script type="text/javascript">

        ClassicEditor
            .create(document.querySelector('#editor'), {
                ckfinder: {
                    uploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}",
                }, image: {
                    // toolbar: ['imageTextAlternative']
                },
                toolbar: {
                    items: [
                        'heading',
                        '|',
                        'fontfamily',
                        'fontsize',
                        'fontColor',
                        'bold',
                        'italic',
                        'link',
                        'bulletedList',
                        'numberedList',
                        'blockQuote',
                        'insertTable',
                        'undo',
                        'redo',
                        'uploadImage',
                        'sourceEditing'
                    ]
                }
            })
            .then(editor => {
                console.log(editor);
            })
            .catch(error => {
                console.error(error);
            });

        window.onload = function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            function configureDatePicker(selector) {
                $(selector).datepicker({
                    dateFormat: "dd/mm",
                    autoclose: true,
                    keyboardNavigation: false,
                    todayHighlight: true,
                    changeMonth: true,
                    changeYear: true
                });
                $(selector).keydown(false);
            }
            configureDatePicker('#date');

            $('#submit').click(function (){
                $('#congratulations').val($('.ck-content').html());
            });

            $('#type').change(function() {
                if($(this).val() === '3'){
                    $('.form-date').removeClass('invisible');
                }else {
                    if (!$(this).hasClass('invisible')) {
                        $('.form-date').addClass('invisible');
                        $('#date').val('');
                    }
                }
            });
        }
    </script>
    <script type="text/javascript">
    </script>
@endsection

@section('content')
    @include('sweetalert::alert')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Thêm mới ngày đặc biệt
                </h1>
            </div>
            <a href="{{ route('special-days.index') }}" style="text-decoration: revert">
                <i class="fas fa-caret-left"></i> Trở về
            </a>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Info -->

        <!-- END Info -->

        <!-- Dynamic Table Full -->
        <div class="container">
            <form style="width: 100%" action="{{ route('special-days.store') }}" method="post">
                @csrf
                <div class="row">

                    <div class="mb-3 col-lg-6">
                        <label for="title" class="form-label">Tiêu đề</label>
                        <input type="text" class="form-control" tabindex="9" id="title" name="title"
                               required aria-describedby="emailHelp">
                    </div>

                    <div class="mb-3 col-lg-12">
                        <label for="editor" class="form-label">Nội dung lời chúc</label>
                        <div id="editor"></div>
                        <input type="hidden" name="congratulations" value="" id="congratulations" required>
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="type" class="form-label">Dành cho sự kiện</label>
                        <select name="type" id="type" class="form-control">
                            <option value="1">Sinh Nhật Nhân Viên (Nam)</option>
                            <option value="2">Sinh Nhật Nhân Viên (Nữ)</option>
                            <option value="3">Ngày Đặc Biệt</option>
                        </select>
                    </div>

                    <div class="mb-3 col-lg-6 form-date invisible">
                        <label for="date" class="form-label">Ngày</label>
                        <input type="text" class="form-control" tabindex="9" id="date" name="date"
                               placeholder="dd/mm" aria-describedby="emailHelp" >
                    </div>

                    <div class="mb-3 col-lg-6">
                        <label for="sex" class="form-label">Đối tượng nhận lời chúc</label>
                        <select name="sex" id="sex" class="form-control">
                            <option value="0">Toàn công ty</option>
                            <option value="1">Nam</option>
                            <option value="2">Nữ</option>
                        </select>
                    </div>

                    <div class="col-lg-12">
                        <button id="submit" type="submit" tabindex="10" class="btn btn-primary ">Lưu</button>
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
