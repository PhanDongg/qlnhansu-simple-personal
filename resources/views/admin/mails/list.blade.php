@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
    <script src="{{'/assets/js/functions/confirmDelete.js'}}"></script>
    <script src="{{'/assets/js/functions/searchAjax.js'}}"></script>

    <script type="text/javascript">
    $(document).ready(function() {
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

                                <div class="col-xs-3 col-sm-4 col-md-3 col-lg-3 ">
                                    <div class="form-group">
                                        @include('admin.components.inputTitle')
                                    </div>
                                </div>

                                <div class="col-xs-3 col-sm-4 col-md-3 col-lg-3 ">
                                    <div class="form-group">
                                        <label for="">Đối tượng nhận mail</label><br>
                                        <select name="search_recipients" class="orderby form-control" style="height: auto">
                                            <option @if( old('search_recipients',request()->search_recipients) == null) selected @endif value="">Tất cả</option>
                                            <option @if( old('search_recipients',request()->search_recipients) != null && old('search_recipients',request()->search_recipients) == 0) selected @endif value="0">Trong nước</option>
                                            <option @if(old('search_recipients',request()->search_recipients) == 1) selected @endif value="1">Quốc tế</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xs-3 col-sm-4 col-md-3 col-lg-3 ">
                                    <div class="orderby-wrapper__item">
                                        <button class=" btn-primary button mr-2" id="submit"><i class="fas fa-search"></i> <span>Tìm kiếm</span></button>
                                        <a href="{{route('mail.index')}}" class="button btn-secondary mr-2" style="display: inline-block; padding: 3px 8px" id="reset"><i
                                                class="fas fa-sync-alt"></i> <span>Reset</span></a>
                                        <a class="dt-button buttons-copy btn-sm btn-primary button mr-2" href="{{ route('mail.create') }}">
                                            <i class="fas fa-plus"></i> <span>Thêm</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            {{-- SEARCH FORM END --}}

             <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="padding: 0px 20px">
                @if (Session::has('success'))
                    <script>
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Xóa bản ghi thành công',
                            showConfirmButton: false,
                            timer: 1500
                            })
                    </script>
                @endif
                @if (Session::has('sent'))
                    <script>
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: 'Gửi E-mail thành công',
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

            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-vcenter ">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Tiêu đề</th>
                                <th>Nhóm khách hàng</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mails as $index => $mail)
                                <tr>
                                    <td class="text-center">{{ number_format($index + 1) }}</td>
                                    <td class="">
                                        {{ $mail->title }}
                                    </td>
                                    <td>
                                        {{ $mail->recipients == 0 ? 'Trong nước' : "Quốc tế" }}
                                    </td>
                                    <td class="table__button">
                                        <a class="dt-button mr-2 buttons-copy btn btn-html5 btn-sm btn-primary"
                                            href="{{ route('mail.edit', $mail->id) }}">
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
                                            <button
                                                class="dt-button buttons-copy btn btn-html5 btn-sm btn-danger submit_delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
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
