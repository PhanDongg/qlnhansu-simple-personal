@extends('layouts.backend')

@section('css_before')
@endsection

@section('js_after')
    <script src="{{'/assets/js/functions/confirmDelete.js'}}"></script>
    <script src="{{'/assets/js/functions/searchAjax.js'}}"></script>

    <script type="text/javascript">
        function onLoad(id, url) {
            console.log(123)
            const payments = JSON.parse( document.getElementById('debt_payment_money'+id).value)
            console.log(payments)
            let row = ""
            let total = 0
            payments.map(element => {
                let money = element.money.toLocaleString('it-IT', {style : 'currency', currency : 'VND'});
                row += "<tr> <td>" + element.date_log + "</td> <td>" + money +  "</td> </tr>"
                total += element.money
            });
            // console.log(result)\
            total = total.toLocaleString('it-IT', {style : 'currency', currency : 'VND'});
            document.getElementById('modal_content').innerHTML = row + "<tr><td>Tổng tiền: </td> <td> "+total + "</td></tr>"
            document.getElementById('modal-view-details').innerHTML = '<a class="dt-button buttons-copy btn btn-html5 btn-primary table-btn"href="'+url+'">Xem chi tiết</a>'
        }


    </script>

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
                    console.log(checkboxItem)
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

                        console.log(itemsCheck)
                        let _token = $('input[name="_token"]').val();
                        $.ajax({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                type: "POST",
                                url: "{{ route('debtDropAjax') }}",
                                data: {
                                    _token: _token,
                                    itemsCheck: itemsCheck
                                },
                                success: function(response) {
                                    // alert(response);
                                    // location.reload(alert(response));
                                    if (response == 1) {
                                        location.reload(
                                            Swal.fire({
                                                position: 'center',
                                                icon: 'success',
                                                title: 'Xóa bản ghi thành công',
                                                showConfirmButton: false,
                                                timer: 1500
                                            })
                                        );

                                }
                                else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Oops...',
                                        text: 'Xóa bản ghi thất bại!',
                                        footer: '<a href="">Đi đến trang trợ giúp.</a>'
                                    })
                                }
                            }
                        })
                });

                let timeout = null;
                let url = "{{ route('debtSearchAjax') }}";

                $('#search_name').keyup(function (e) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        let query = $(this).val();
                        let _token = $('input[name="_token"]').val();
                        searchAjax(url, _token, query);
                        // this function in /assets/js/functions/searchAjax.js
                    }, 100);
                })

                $('.submit_delete').click(function (e) {
                    e.preventDefault();
                    var form = $(this).closest("form");
                    submitDelete(form)
                    // this function in /assets/js/functions/confirmDelete.js
                });

                $(document).on('click', '#send_mail', function(e) {
                    e.preventDefault();
                    let response = [];
                    let formData = new FormData($('#form-debt')[0]);
                    formData.append('_method', 'post');
                    console.log(formData)
                       $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            type: "POST",
                            url: "{{ route('sendDebtMail') }}",
                            contentType: false,
                            processData: false,
                            data: formData,

                        }).done(function (response) {
                            alert('ok');
                        }).fail(function (response) {
                            alert('error');
                            return;
                        });
                })

                $(document).on('click', '#delete_item', function (e) {
                    e.preventDefault()
                    id = $(this).data('id');
                    console.log(id)

                    url = $(this).data('url')
                    Swal.fire({
                        title: 'Bạn có chắc chắn muốn xóa bản ghi này?',
                        text: "Bạn không thể hoàn tác hành động của mình!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Có! Hãy xóa nó.'
                    })
                    .then((result) => {
                        if (result.isConfirmed) {
                       $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            type: "DELETE",
                            url: url,
                            contentType: false,
                            processData: false,
                            data: id,

                        }).done(function (response) {
                            location.reload(
                                            Swal.fire({
                                                position: 'center',
                                                icon: 'success',
                                                title: 'Xóa bản ghi thành công',
                                                showConfirmButton: false,
                                                timer: 1500
                                            })
                                        );
                        }).fail(function (response) {
                            if(response == 0) {

                                alert('error');
                            }

                        });
                        }
                    })
                })

            });

    </script>

@endsection


@section('content')
    <!-- Hero -->
    {{-- @dd($debts); --}}
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách công nợ
                </h1>
            </div>
        </div>
    </div>
    <!-- END Hero -->
    <!-- Page Content -->
    <div class="content">

        <!-- The Modal -->
        <div class="modal" id="details_modal">
            <div class="modal-dialog">
                <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Lịch sử thanh toán</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-vcenter ">
                            <thead>
                                <tr>
                                <th>
                                    Ngày trả
                                </th>
                                <th>
                                    Số tiền (VNĐ)
                                </th>
                                </tr>
                            </thead>
                            <tbody id="modal_content">
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Modal footer -->
                <div class="modal-footer">
                    <div id="modal-view-details">

                    </div>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
                </div>
            </div>
        </div>


        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            <div class="block-header">
                <div class="" style="width: 100%">

                    <form action="{{route('debt.index')}}" class="tree-most" method="GET" >
                        <div class="orderby-wrapper">
                            <div class="row">

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        @include('admin.components/inputName')
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Hình thức thanh toán:</label> <br>
                                        <?php echo \App\Helpers\Helper::renderSelectPackage('pay_type',app('request')->pay_type,'','orderby form-control',0);?>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Ngày mua</label><br>
                                    <input type="date" class="orderby form-control" id="" value=" value="{{ old('end_date',request()->end_date) }}" name="start_date">
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Ngày kết thúc</label><br>
                                        <input type="date" class="orderby form-control" id=""  value="{{ old('search_name',request()->end_date) }}" name="end_date">
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Trạng thái</label> <br>
                                        <?php echo \App\Helpers\Helper::renderSelectStatus('status',app('request')->status,'','orderby form-control',0);?>
                                    </div>
                                </div>
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Tiến độ thanh toán</label> <br>
                                        <?php echo \App\Helpers\Helper::renderSelectPayment('paid',app('request')->paid,'','orderby form-control',0);?>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="orderby-wrapper__item" >
                                        <button class="btn btn-primary  mr-2" id="submit" type="submit"><i class="fas fa-search"></i> <span>Tìm kiếm</span></button>
                                        <a href="{{route('debt.index')}}" class=" btn btn-secondary mr-2" style="display: inline-block; padding: 3px 8px" id="reset"><i
                                                class="fas fa-sync-alt"></i> <span>Trở lại</span></a>
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary  btn-add mr-2" href="{{ route('debt.create') }}">
                                            <i class="fas fa-plus"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2 orderby-wrapper__none">
                                    <div class="orderby-wrapper__item">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary" href="{{route('debt.create')}}">
                                            Thêm
                                        </a>
                                        @if($send_mail == true)
                                        <a  data-toggle="modal" data-target="#debt_modal" id="send_mail" class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary ml-3" href="{{route('debt.create')}}">
                                            Gửi mail
                                        </a>
                                        @endif
                                    </div>

                                </div>

                            </div>
                        </div>
                    </form>
                    <a class="dt-button-left buttons-copy btn btn-html5 btn-sm btn-danger disabled btn-check-submit"
                    id="checkboxArticles" title="Xóa">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </div>
            </div>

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
                @if (Session::has('exist'))
                    <script>
                        Swal.fire({
                        icon: 'warning',
                        title: 'Used!',
                        text: 'Bản ghi này đang được sử dụng.',
                        })
                    </script>
                @endif
                @if (Session::has('not_exist'))
                    <script>
                        Swal.fire({
                        icon: 'warning',
                        title: 'Not exist!',
                        text: 'Thông tin không tồn tại.',
                        })
                    </script>
                @endif
            </div>

            <div class="block-content ">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <div class="table-responsive">
                    <form id="form-debt" method="post">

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
                                <th>Tên khách hàng</th>
                                <th>Tên mặt hàng</th>
                                <th>Tổng số tiền nợ</th>
                                <th>Số tiền đã trả</th>
                                <th>Trạng thái trả</th>
                                <th>Hình thức thanh toán</th>
                                <th>Ngày mua</th>
                                <th>Ngày kết thúc</th>
                                <th>Ghi chú</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                                @foreach ($debts as $index => $debt)
                                <tr>
                                    <td style="text-align: center">
                                        <span class="custom-checkbox">
                                            <input type="checkbox" name="options[]" value="{{ $debt->id }}">
                                            <label for="checkbox1"></label>
                                        </span>
                                    </td>
                                    <td class="text-center">{{ number_format($index + 1) }}</td>
                                    <td class="">
                                        {{ $debt->customer->name }}
                                        <input name="customers[]" hidden  value="{{ $debt->customer->name }}" >
                                        <input name="mails[]" hidden value="{{ $debt->customer->email }}" >
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                        {{ $debt->product_name }}
                                        <input name="products[]" hidden  value="{{ $debt->product_name}}" >

                                    </td>
                                    <td>
                                        {{ number_format($debt->total_price)." VNĐ" }}
                                        <!--<input type="hidden" name="debt_total_price{{'debt->id'}}" value="{{ number_format($debt->total_price)." VNĐ" }}" /> -->
                                        <input name="totals[]" hidden value="{{ $debt->total_price }}" >
                                    </td>
                                    <td>
                                        {{  number_format($debt->debtPaymentLogProduct->sum('money')). " VNĐ" }}
                                        {{-- {{$debt->debtPaymentLogProduct}} --}}
                                        <input type="hidden" id="debt_payment_money{{$debt->id}}" value="{{$debt->debtPaymentLogProduct}}" />
                                        <input name="paid[]" hidden  value="{{ $debt->debtPaymentLogProduct->sum('money') }}" >

                                    </td>
                                    <td>
                                        {!! $debt->paid == 0 ? '<span class="badge badge-warning"> Chưa hoàn thành</span>' : '<span class="badge badge-success"> Đã hoàn thành</span>' !!}
                                    </td>
                                    <td>
                                        {{-- {{$debt->pay_type}} --}}
                                        @if($debt->pay_type  == '0') Trọn gói @endif
                                        @if($debt->pay_type  == '1') Theo tháng @endif
                                        @if($debt->pay_type  == '2') Theo quý @endif
                                        @if($debt->pay_type  == '3') Theo năm @endif
                                    </td>
                                    <td>
                                        {{ $debt->start_date }}
                                    </td>
                                    <td>
                                        {{ $debt->end_date }}
                                    </td>
                                    <td>
                                        {{ $debt->note }}
                                    </td>
                                    <td>
                                        {{ $debt->status == "0" ? "Đóng" : "Mở" }}
                                    </td>
                                    <td>
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary table-btn"
                                            href="{{ route('debt.edit', $debt->id) }}">
                                            <i class="fas fa-pen"></i>
                                        </a>

                                        <button class="dt-button buttons-copy btn btn-html5 btn-sm btn-warning table-btn details "
                                        data-target="#details_modal" data-toggle="modal"
                                            onclick="onLoad({{$debt->id}}, '{{ route('payment.show',$debt->id) }}')" title="details">
                                            <i class="fas fa-info-circle"></i>
                                        </button>

                                        <a id="delete_item" data-id="{{$debt->customer->id}}" data-url="{{ route('debt.destroy', $debt->id) }}"  class="dt-button buttons-copy btn btn-html5 btn-sm btn-danger table-btn ">
                                            <i class="fas fa-trash"></i>
                                        </a>

                                    </td>
                                </tr>
                                @endforeach
                        </tbody>
                    </table>
                    </form>

                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination modal-1">
                    {!!$debts->render('vendor.pagination.bootstrap-4',['elements' => $debts])!!}
                </ul>
                </nav>
            </div>

        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
