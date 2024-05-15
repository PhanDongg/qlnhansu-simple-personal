@extends('layouts.backend')

@section('css_before')
@endsection
@section('js_after')
    <script src="{{ '/assets/js/functions/searchAjax.js' }}"></script>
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
                            url: "{{ route('customerDropAjax') }}",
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
                                const reason = "Nguyên nhân do tồn tại dữ liệu liên quan bên nhật ký nợ và trả nợ";
                                const record = 'name'
                                responseDelete(success_id, error_id , notification_id , response, modal_id , reason, record, ids_id )
                            },
                    })
            });

            $('#myModal').on('hide.bs.modal', function (e) {
                location.reload();
            });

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

            $('#customer_ids').select2()

            let timeout = null;
            let url = "{{ route('customerSearchAjax') }}";

            $('#search_name').keyup(function(e) {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    let query = $(this).val();
                    let _token = $('input[name="_token"]').val();
                    searchAjax(url, _token, query)
                    // this function in /assets/js/functions/searchAjax.js
                }, 100);
            });
            $('.submit_delete').click(function(e) {
                e.preventDefault();
                var form = $(this).closest("form");
                submitDelete(form)
                // this function in /assets/js/functions/confirmDelete.js
            });

            $('#export').click(function (e) {
                var allids = [];
                $('input[name="options[]"]').each(function() {
                    allids.push($(this).val());
                })
                e.preventDefault();
                let _url = "{{ url('/admin/customer/export') }}" + '/' + allids;
                window.open(_url, '_blank');
            })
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
                    Danh sách khách hàng
                </h1>
            </div>
        </div>
    </div>
    <!-- END Hero -->
    <!-- Page Content -->
    <div class="content">
        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            <div class="block-header">
                <div class="" style="width: 100%">
                    <form action="{{ route('customer.index') }}" class="tree-most" method="GET" ">
                            {{-- @csrf --}}
                            <div class=" orderby-wrapper">
                        <div class="row">
                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                <div class="form-group">
                                    <label for="">Tên khách hàng</label><br>
                                    <select id="customer_ids" class="form-control" name="search_name">
                                        <option></option>
                                        @foreach ($customers as $customer)
                                            <option @if($search_name != null && $search_name == $customer->id) selected @endif  value="{{ $customer->id }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                <div class="form-group">
                                    <label for="">Số điện thoại</label><br>
                                    <input type="text" class="orderby form-control"
                                        value="{{ old('search_phone', request()->search_phone) }}" name="search_phone"
                                        placeholder="Nhập số điện thoại">
                                </div>
                            </div>

                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                <div class="form-group">
                                    <label for="">Khách hàng tiềm năng:</label><br>
                                    <select name="search_potential" class="orderby form-control" ">
                                        <option @if (old('search_potential', request()->search_potential) == null) selected @endif value="">--- Khách hàng tiềm năng ---</option>
                                        <option @if (old('search_potential', request()->search_potential) != null && old('search_potential', request()->search_potential) == 0) selected @endif value=" 0">
                                            Không có tiềm năng
                                        </option>
                                        <option @if (old('search_potential', request()->search_potential) == 1) selected @endif value="1">
                                            Có tiềm năng
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                <div class="form-group">
                                    <label for="">Tệp khách hàng:</label><br>
                                    <select name="search_file" class="orderby form-control" ">
                                        <option @if (old('search_file', request()->search_file) == null) selected @endif value="">--- Lựa chọn tệp khách hàng ---</option>
                                        <option @if (old('search_file', request()->search_file) != null && old('search_file', request()->search_file) == 0) selected @endif value=" 0">
                                            Trong nước
                                        </option>
                                        <option @if (old('search_file', request()->search_file) == 1) selected @endif value="1">Quốc tế</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                <div class="orderby-wrapper__item">
                                    <button class="btn-primary btn-search button mr-2 "  id="submit" title="Tìm kiếm">
                                        <i class="fas fa-search"></i>
                                        <span>Tìm kiếm</span>
                                    </button>
                                    <a href="{{ route('customer.index') }}" class="button btn-reset btn-secondary mr-2" title="Trở lại" style="display: inline-block; padding: 3px 8px" id="reset">
                                        <i class="fas fa-sync-alt"></i> <span>Trở lại</span>
                                    </a>
                                </div>
                            </div>

                            <div class="col-lg-4 form-search-btn">
                                <div class="orderby-wrapper__item">
                                    <a class="btn-primary btn-export ml-2 bg-success" id="export"><i
                                            class="fas fa-search"></i>
                                        Xuất excel
                                    </a>
                                </div>
                            </div>

                        </div>
                </div>
                </form>

            </div>
        </div>

        @if (Session::has('success'))
            <script>
                dropSuccess()
            </script>
        @endif
        @if (Session::has('error'))
            <script>
                dropError()
            </script>
        @endif
        @if (Session::has('exist'))
            <script>
                recordUsed()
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
                            <th>Họ tên</th>
                            <th>Số điện thoại</th>
                            <th>Zalo</th>
                            <th>Email</th>
                            <th>Skype</th>
                            <th>Địa chỉ</th>
                            <th>Khách hàng tiềm năng</th>
                            <th>Tệp khách hàng</th>
                            <th>
                                <div class="display-center">
                                    <a class="dt-button-left buttons-copy btn btn-html5 btn-options btn-sm btn-danger disabled btn-check-submit"
                                        id="checkboxArticles" title="Xóa">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                    <a class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary"
                                        href="{{ route('customer.create') }}" title="Thêm">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $index => $customer)
                            <tr>
                                <td style="text-align: center">
                                    <span class="custom-checkbox">
                                        <input type="checkbox" name="options[]" value="{{ $customer->id }}">
                                        <label for="checkbox1"></label>
                                    </span>
                                </td>
                                <td class="text-center">{{ number_format($index + 1) }}</td>
                                <td class="">
                                    {{ $customer->name }}
                                </td>
                                <td class="d-none d-sm-table-cell">
                                    {{ $customer->phone }}
                                </td>
                                <td>
                                    <a target="_blank" href="https://zalo.me/{{ $customer->zalo }}">{{ $customer->zalo }}</a>
                                </td>
                                <td>
                                    {{ $customer->email }}
                                </td>
                                <td>
                                    {{ $customer->skype }}
                                </td>
                                <td>
                                    {{ $customer->address }}
                                </td>
                                <td>
                                    {{ $customer->potential == 0 ? 'Không' : 'Có' }}
                                </td>
                                <td>
                                    {{ $customer->file == 0 ? 'Trong nước' : 'Quốc tế' }}
                                </td>
                                <td>
                                    <div class="display-center">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary btn-options" title="Sửa" href="{{ route('customer.edit', $customer->id) }}">
                                            <i class="fas fa-pen"></i>
                                        </a>

                                        <form action="{{ route('customer.destroy', $customer->id) }}" method="post">
                                            @csrf
                                            @method("DELETE")
                                            <button class="dt-button btn-options buttons-copy btn btn-html5 btn-sm btn-danger submit_delete" title="Xóa">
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
                    {!! $customers->render('vendor.pagination.bootstrap-4', ['elements' => $customers]) !!}
                </ul>
            </nav>
        </div>
    </div>
    <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
