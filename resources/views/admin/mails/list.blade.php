@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
    <script src="{{'/assets/js/functions/searchAjax.js'}}"></script>
    <script src="{{ '/assets/js/functions/deleteResponse.js' }}"></script>

    <script type="text/javascript">
    $(document).ready(function() {

        var checkboxAll = $('#selectAll');
        var checkboxItem = $('input[name="options[]"]')
        var checkboxSubmit = $('.btn-check-submit');
        // console.log(checkboxItem)

        // checkbox all checked
        checkboxAll.change(function() {
            var isCheckedAll = $(this).prop('checked');
            // console.log(isCheckedAll)
            checkboxItem.prop('checked', isCheckedAll);
            // thay đổi thuộc tính checked của các checkbox item thành đang check
            renderCheckAllSubmitBtn();
        });

        // checkbox item checked
        checkboxItem.change(function() {
            var isCheckedAll = checkboxItem.length === $('input[name="options[]"]:checked').length
            // so sánh số lượng item đang được check và số lượng item (bản ghi)
            // nếu số lượng bằng nhau thì isCheckAll = true || false
            checkboxAll.prop('checked', isCheckedAll);
            renderCheckAllSubmitBtn();
        })

        // render check all submit changed
        function renderCheckAllSubmitBtn() {
            var checkedCount = $('input[name="options[]"]:checked').length;
            // lấy số lượng item đang được check
            // nếu có ít nhất 1 item đang được check thì nút xóa sẽ được gỡ phong ấn
            // còn không thì phong ấn nó lại
            if (checkedCount > 0) {
                checkboxSubmit.removeClass('disabled');
            } else {
                checkboxSubmit.addClass('disabled');
            }
        }

        $('#checkboxArticles').click(function(e) {
            e.preventDefault();
            let itemsCheck = [];

            $('input[name="options[]"]:checked').each(function() {
                itemsCheck.push($(this).val());
            })

            let _token = $('input[name="_token"]').val();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: "{{ route('mailDropAjax') }}",
                data: {
                    _token: _token,
                    itemsCheck: itemsCheck
                },
                success: function(response) {
                    const success_id = '#response-success'
                    const error_id = '#response-error'
                    const ids_id = '#response-ids'
                    const notification_id = '#response-noty'
                    const modal_id = '#myModal'
                    const reason = "Nguyên nhân có thể do bản ghi không tồn tại hoặc do đường truyền không tốt.";
                    const record = "title"
                    responseDelete(success_id, error_id , notification_id , response, modal_id , reason, record, ids_id)
                }
            })
        });

        $('#myModal').on('hide.bs.modal', function (e) {
            location.reload();
        });

        let timeout = null;
        let url = "{{ route('mailSearchAjax') }}";

        $('#search_title').keyup(function (e) {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                let query = $(this).val();
                let _token = $('input[name="_token"]').val();
                let selector = 'title';
                searchAjax(url, _token, query, selector)
                // this function in /assets/js/functions/searchAjax.js
            }, 100);
        })
        $('.submit_delete').click(function (e) {
            e.preventDefault();
            var form = $(this).closest("form");
            submitDelete(form)
            // this function in /assets/js/functions/confirmDelete.js
        });
    });
</script>
@endsection

@section('content')

    @include('admin.components.modalResponseDelete')

    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách thư điện tử
                </h1>
            </div>
        </div>
    </div>
    <!-- END Hero -->
    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            {{-- SEARCH FORM START --}}
            <div class="block-header">
                <div class="" style="width: 100%">
                    <form action="{{ route('mail.index') }}" class="tree-most" method="GET" ">
                        <div class="orderby-wrapper">
                            <div class="row row__full-width" >

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        @include('admin.components.inputTitle')
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        <label for="">Đối tượng nhận mail</label><br>
                                        <select name="search_recipients" class="orderby form-control" style="height: auto">
                                            <option @if( old('search_recipients',request()->search_recipients) == null) selected @endif value="">Tất cả</option>
                                            <option @if( old('search_recipients',request()->search_recipients) != null && old('search_recipients',request()->search_recipients) == 0) selected @endif value="0">Trong nước</option>
                                            <option @if(old('search_recipients',request()->search_recipients) == 1) selected @endif value="1">Quốc tế</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="orderby-wrapper__item">
                                        <button class=" btn-primary btn-search button mr-2" id="submit" title="Tìm kiếm"><i class="fas fa-search"></i> <span>Tìm kiếm</span></button>
                                        <a href="{{route('mail.index')}}" title="Trở lại" class="button btn-reset btn-secondary" style="display: inline-block; padding: 3px 8px" id="reset">
                                            <i class="fas fa-sync-alt"></i>
                                            <span>Trở lại</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
            {{-- SEARCH FORM END --}}

                @if (Session::has('success'))
                    <script>
                        sendSuccess()
                    </script>
                @endif
                @if (Session::has('sent'))
                    <script>
                        sendSuccess()
                    </script>
                @endif
                @if (Session::has('drop_success'))
                    <script>
                        dropSuccess()
                    </script>
                @endif
                @if (Session::has('error'))
                    <script>
                        dropError()
                    </script>
                @endif
                @if (Session::has('notFound'))
                    <script>
                        notFound()
                    </script>
                @endif

            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter ">
                        <thead>
                            <tr>
                                <th style="text-align: center; align-items: center;">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" id="selectAll">
                                        <label for="selectAll"></label>
                                    </span>
                                </th>
                                <th class="text-center">#</th>
                                <th>Tiêu đề</th>
                                <th>Nhóm khách hàng</th>
                                <th>
                                    <div class="display-center">
                                        <a class="dt-button-left buttons-copy btn btn-html5 btn-sm btn-danger disabled btn-check-submit" title="Xóa"
                                            id="checkboxArticles" title="Xóa">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                        <a class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary" href="{{ route('mail.create') }}" title="Thêm">
                                            <i class="fas fa-plus"></i>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mails as $index => $mail)
                                <tr>
                                    <td style="text-align: center">
                                        <span class="custom-checkbox">
                                            <input type="checkbox" name="options[]" value="{{ $mail->id }}">
                                            <label for="checkbox1"></label>
                                        </span>
                                    </td>
                                    <td class="text-center">{{ number_format($index + 1) }}</td>
                                    <td class="">
                                        {{ $mail->title }}
                                    </td>
                                    <td>

                                            @if($mail->recipients == 0) Trong nước @endif
                                            @if($mail->recipients == 1) Quốc tế @endif
                                            @if($mail->recipients == 2) Tất cả @endif

                                    </td>
                                    <td>
                                        <div class="display-center">
                                            <a class="dt-button mr-2 buttons-copy btn btn-html5 btn-sm btn-primary" title="Sửa" href="{{ route('mail.edit', $mail->id) }}">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <form action="{{ route('sendOldMail', $mail->id)}}" method="post">
                                                @csrf
                                                <button class="dt-button mr-2 buttons-copy btn btn-html5 btn-sm btn-primary" title="Gửi mail">
                                                    <i class="fas fa-paper-plane"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('mail.destroy', $mail->id) }}" method="post">
                                                @csrf
                                                @method("DELETE")
                                                <button class="dt-button buttons-copy btn btn-html5 btn-sm btn-danger submit_delete" title="Xóa">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <nav aria-label="Page navigation">
                  <ul class="pagination modal-1">
                    {!!$mails->render('vendor.pagination.bootstrap-4',['elements' => $mails])!!}
                </ul>
                </nav>
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
