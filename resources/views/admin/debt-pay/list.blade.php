@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
@endsection
@section('js_after')

    <script src="{{'/assets/js/functions/searchAjax.js'}}"></script>
    <script src="{{ '/assets/js/functions/deleteResponse.js' }}"></script>
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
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
                            url: "{{ route('debtPayDropAjax') }}",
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
                                const reason = "Nguyên nhân do tồn tại dữ liệu liên quan nhật kí phân bổ";
                                const record = 'name'

                                responseDelete(success_id, error_id , notification_id , response, modal_id , reason, record, ids_id)
                        }
                    })
            });

            let timeout = null;
            let url = "{{ route('debtPaySearchAjax') }}";

            $('#search_name').keyup(function (e) {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    let query = $(this).val();
                    let _token = $('input[name="_token"]').val();
                    searchAjax(url, _token, query);
                    // this function in /assets/js/functions/searchAjax.js
                }, 100);
            })

            $('#customer_ids').select2();

            $('.submit_delete').click(function (e) {
                e.preventDefault();
                var form = $(this).closest("form");
                submitDelete(form)
                // this function in /assets/js/functions/confirmDelete.js
            });

            $(document).on('keyup', '.select2-search__field', function(e) {
                // console.log(123)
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
            var dateFormat = "yy-mm-dd",
            from = $("#from")
                .datepicker({
                defaultDate: "+1w",
                changeMonth: true,
                numberOfMonths: 1,
                dateFormat: "yy-mm-dd",
                changeYear: true
                })
                .on( "change", function() {
                to.datepicker( "option", "minDate", getDate( this ) );
                }),
            to = $("#to").datepicker({
                defaultDate: "+1w",
                changeMonth: true,
                numberOfMonths: 1,
                dateFormat: "yy-mm-dd",
                changeYear: true
            })
            .on( "change", function() {
                from.datepicker( "option", "maxDate", getDate( this ) );

            });

            function getDate( element ) {
            var date;
            try {
                date = $.datepicker.parseDate( dateFormat, element.value );
            } catch( error ) {
                date = null;
            }

            return date;
            }

            $('#export').click(function (e) {
                var allids = [];
                $('input[name="options[]"]').each(function() {
                    allids.push($(this).val());
                })
                e.preventDefault();
                let _url = "{{ url('/admin/debt-pay/export') }}" + '/' + allids;
                window.open(_url, '_blank');
            })

            var leftover = 0;
            $('.btPaymentStore').click(function (e) {
                const rawValue = $(this).data('totalMoney');
                const payId = parseFloat($(this).data('payId'));
                $('#payId').val(payId);
                $('#total-money').text(rawValue);
                const id = $(this).data('customerId');
                const url = "{{ url('admin/payment/getListDebtPayByCustomerId') }}/" + id;

                $.ajax({
                    type: 'GET',
                    url: url,
                    dataType: 'json',
                    success(res) {
                        let html = '';
                        if (res.length === 0) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Thông Báo',
                                text: 'Bạn không có khoản nợ nào',
                            })
                        } else {
                            res.forEach((item, index) => {
                                const type = 1;

                                html += `
                            <tr>
                                <td class="text-center">
                                    <span class="custom-checkbox">
                                        <input
                                          type="checkbox"
                                          class="debt-checkbox"
                                          data-price="${item.total_price}"
                                          id="checkbox${item.id}"
                                          name="debt[${index}][id]"
                                          data-type="1"
                                          value="${item.id}"
                                        >
                                        <label for="checkbox${item.id}"></label>

                                        <input
                                          class="debt-type"
                                          type="hidden"
                                          name="debt[${index}][type]"
                                          value="${type}"
                                        >
                                    </span>
                                    </td>
                                    <td>${item.product_name}</td>
                                    <td>${
                                        item.total_price
                                            .toString()
                                            .replace(/\B(?=(\d{3})+(?!\d))/g, ',')
                                    }</td>
                                </tr>`;
                            });
                            $('#debt-table-body').html(html);
                            leftover = 0;
                            $('#paymentStore').modal('show');
                        }

                    },
                    error(err) {
                        console.error(err);
                    }
                });
            });

            $(document).on('change', '.debt-checkbox', function () {
                const $moneyEl   = $('#total-money');
                const rawText    = $moneyEl.text().replace(/,/g, '');
                let currentMoney = parseInt(rawText, 10);

                const selected   = parseInt($(this).data('price'), 10);

                if(currentMoney === 0 && $(this).is(':checked')){
                    Swal.fire({
                        icon: 'error',
                        title: 'Thông Báo',
                        text: 'Bạn không thể phân bố',
                    });
                    $(this).prop('checked', false);
                    return;
                }

                if ($(this).is(':checked')) {
                    if (selected > currentMoney) {
                        leftover       = currentMoney;
                        currentMoney   = 0;
                        $(this).attr('data-type', '2');
                        Swal.fire({
                            icon: 'warning',
                            title: 'Thông Báo',
                            text: 'Bạn chỉ phân bổ được phần còn lại!',
                        });
                    } else {
                        currentMoney -= selected;
                        $(this).attr('data-type', '1');
                        $(this).removeData('leftover');
                    }
                } else {
                    if ($(this).attr('data-type') === '2') {
                        currentMoney += leftover;
                        leftover = 0;
                    } else {
                        currentMoney += selected;
                    }
                    $(this).attr('data-type', '1');
                }
                const newType = $(this).attr('data-type');
                $(this).closest('span.custom-checkbox')
                    .find('input.debt-type')
                    .val(newType);

                $moneyEl.text(currentMoney.toLocaleString('en-US'));
            });

        });
        function onLoad(id) {
            const payments = JSON.parse( document.getElementById('debt_payment_money'+id).value)
            let row = ""
            let total = 0

            payments.map((element, index) => {
                const [year, month, day] = element.date_log.split('-');
                const formattedDate = `${day}/${month}/${year}`;
                let money = element.money.toLocaleString('en-US', { style: 'decimal' });
                row += "<tr><td>" + (index + 1) + "</td> <td>" + element.debt.product_name + "</td> <td>" + formattedDate + "</td> <td class='text-right'>" + money +  "</td> </tr> "
                total += element.money
            });
            total = total.toLocaleString('en-US', { style: 'decimal' });
            document.getElementById('modal_content').innerHTML = row + "<tr><td >Tổng tiền: </td>  <td colspan='3' class='text-right'> "+total + "</td></tr>"
        }
    </script>


@endsection

@section('content')

    @include('admin.components.modalResponseDelete')

    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Danh sách trả nợ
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
                     <form action="{{ route('debt-pay.index') }}" class="tree-most" method="GET" autocomplete="on">
                        {{-- @csrf --}}
                        <div class="orderby-wrapper">
                            <div class="row">
                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        <label for="">Tên khách hàng</label><br>
                                        <select id="customer_ids" class="form-control"  name="search_name">
                                            <option></option>
                                            @foreach ($customers as $customer)
                                                <option @if($search_name != null && $search_name == $customer->id) selected @endif  value="{{ $customer->id }}">{{ $customer->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="form-group">
                                        <label for="">Hình thức thanh toán</label><br>
                                        <select name="search_pay_type" id="potential" class="orderby form-control" ">
                                            <option @if( old('search_pay_type',request()->search_pay_type) == null) selected @endif value="">---Lựa chọn hình thức thanh toán ---</option>
                                            <option @if( old('search_pay_type',request()->search_pay_type) != null && old('search_pay_type',request()->search_pay_type) == 0) selected @endif value="0">Tiền mặt</option>
                                            <option @if(old('search_pay_type',request()->search_pay_type) == 1) selected @endif value="1">Chuyển khoản</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                      <div class="form-group">
                                        <label for="from">Ngày thanh toán</label>
                                        <div class="form-group__custom">
                                            <input type="text" placeholder="Từ ngày" onfocus="(this.type='date')" id="from" name="from" class="orderby form-control" value="{{ old('from', request()->from) ? date('d/m/Y', old('from', strtotime(request()->from))) : '' }}">
                                                <span>~</span>
                                            <input type="text" placeholder="Đến ngày" onfocus="(this.type='date')" id="to" name="to" class="orderby form-control" value="{{ old('to',strtotime(request()->to)) ? date('d/m/Y', old('to',strtotime(request()->to))) : '' }}">
                                        </div>
                                      </div>
                                </div>


                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
                                    <div class="orderby-wrapper__item">

                                        <button class="btn-primary btn-search button mr-2" id="submit" title="Tìm kiếm">
                                            <i class="fas fa-search"></i>
                                            <span>Tìm kiếm</span>
                                        </button>
                                        <a href="{{route('debt-pay.index')}}" class="button btn-reset btn-secondary mr-2" style="display: inline-block; padding: 3px 8px" id="reset">
                                            <i class="fas fa-sync-alt" title="Trở lại"></i> <span>Trở lại</span>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 ">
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
            @if (Session::has('Not enough money to pay off debt'))
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi...',
                        text: 'Không đủ tiền để chia nợ',
                    })
                </script>
            @endif
            @if (Session::has('process_success'))
                <script>
                    acceptSuccess()
                </script>
            @endif
            @if (Session::has('process_error'))
                <script>
                    acceptError()
                </script>
            @endif
            @if (Session::has('shared'))
                <script>
                    distributionSuccess()
                </script>
            @endif
            @if (Session::has('shared_not'))
                <script>
                    distributionError()
                </script>
            @endif
            @if (Session::has('paid'))
                <script>
                    paySuccess()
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
                                <th>Tên khách hàng</th>
                                <th>Số tiền (VNĐ) </th>
                                <th>Đã phân bổ (VNĐ) </th>
                                <th>Hình thức</th>
                                <th>Ngày trả</th>
                                <th>Ghi chú</th>
                                <th>Trạng thái</th>
                                <th>
                                    <div class="display-center">
                                        <a class="dt-button-left buttons-copy btn btn-html5 btn-sm btn-options btn-danger disabled btn-check-submit" id="checkboxArticles" title="Xóa">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>

                                        <a class="dt-button buttons-copy btn btn-html5 btn-options btn-sm btn-primary" href="{{ route('debt-pay.create') }}" title="Thêm">
                                            <i class="fas fa-plus"></i>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($list_pay as $index => $pay)
                                <tr>
                                    <td style="text-align: center">
                                        <span class="custom-checkbox">
                                            <input type="checkbox" name="options[]" value="{{ $pay->id }}">
                                            <label for="checkbox1"></label>
                                        </span>
                                    </td>
                                    <td class="text-center">{{ number_format($index + 1) }}</td>

                                    <td class="">
                                        {{ $pay->customer->name }}
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                      {{ number_format($pay->money) }}
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                        {{ number_format($pay->total_share) }}
                                        @if(number_format($pay->total_share)>0)
                                            <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-warning table-btn details btn-options " title="Xem nhanh"
                                               data-target="#details_modal" data-toggle="modal"
                                               onclick="onLoad({{$pay->id}})" title="details">
                                                <i class="fas fa-info-circle"></i>
                                            </a>

                                            <input type="hidden" id="debt_payment_money{{$pay->id}}"
                                                   value="{{ $pay->debtPaymentLogProduct }}"
                                            />
                                        @endif
                                    </td>
                                    <td>
                                        {{ $pay->pay_type == 1 ? 'Chuyển khoản' : 'Tiền mặt' }}
                                    </td>
                                    <td>
                                        {{ date('d/m/Y', strtotime($pay->pay_date)) }}
                                    </td>
                                    <td>
                                        {{ $pay->note }}
                                    </td>
                                    <td>
                                        {{ $pay->status == 0 ? "Chưa duyệt" : "Đã duyệt" }}
                                    </td>

                                    <td>
                                        <div class="display-center">
                                            <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-success btn-options" href="{{ route('quickUpdate', $pay->id) }}" title="Duyệt">
                                                <i class="fas fa-check"></i>
                                            </a>

                                            <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary btn-options" href="{{ route('debt-pay.edit', $pay->id) }}"  title="Sửa">
                                                <i class="fas fa-pen"></i>
                                            </a>

                                            <form action="{{ route('debt-pay.destroy', $pay->id)}}" method="POST">
                                                @csrf
                                                <input name="_method" type="hidden" value="DELETE">
                                                <button type="submit" class="dt-button buttons-copy btn btn-html5 btn-sm btn-danger submit_delete btn-options" data-toggle="tooltip" title="Xóa">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

{{--                                            @if($pay->status == 1 && $pay->money- $pay->total_share != 0 )--}}
{{--                                            <form action="{{route('payment.store', ['debt_pay_id'=> $pay->id, 'customer_id'=> $pay->customer_id] )}}" method="POST">--}}
{{--                                                @csrf--}}
{{--                                                <button class="dt-button buttons-copy btn btn-html5 btn-sm btn-warning btn-options" title="Phân bổ">--}}
{{--                                                    <i class="fas fa-share-alt"></i>--}}
{{--                                                </button>--}}
{{--                                            </form>--}}
{{--                                            @endif--}}
                                            @if($pay->status == 1 && $pay->money- $pay->total_share != 0 )
                                                <button class="btPaymentStore dt-button buttons-copy btn btn-html5 btn-sm btn-warning btn-options" title="Phân bổ"
                                                        data-total-money="{{ number_format($pay->money- $pay->total_share) }}"
                                                        data-pay-id="{{ $pay->id }}"
                                                        data-customer-id="{{ ($pay->customer_id) }}">
                                                    <i class="fas fa-share-alt"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <nav aria-label="Page navigation">
                  <ul class="pagination modal-1">
                    {!!$list_pay->render('vendor.pagination.bootstrap-4',['elements' => $list_pay])!!}
                </ul>
                </nav>
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
    <div class="modal fade" id="paymentStore" tabindex="-1" aria-labelledby="paymentStoreModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentStoreModalLabel">Danh Sách Ghi Nợ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form method="POST" action="{{route('debtAllocation')}}">
                    @csrf
                    <div class="modal-body">

                        <h3>Số tiền cần phân bổ: <span id="total-money"></span></h3>
                        <input id="payId" type="hidden" name="pay_id" value="0">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th style="text-align: center; align-items: center;">
                                    Lựa chọn
                                </th>
                                <th>Sản phẩm</th>
                                <th>Tổng tiền (VNĐ)</th>
                            </tr>
                            </thead>
                            <tbody id="debt-table-body"></tbody>
                        </table>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary">Phân Bổ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="details_modal">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Lịch sử phân bổ</h4>
                    <button type="button" class="close" data-dismiss="modal" title="Đóng">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-vcenter ">
                            <thead>
                            <tr>
                                <th>
                                    STT
                                </th>
                                <th>
                                    Tên mặt hàng
                                </th>
                                <th>
                                    Ngày phân bổ
                                </th>
                                <th class="text-right">
                                    Số tiền phân bổ (VNĐ)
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
                    <button type="button" class="btn btn-danger" data-dismiss="modal" title="Đóng">Đóng</button>
                </div>
            </div>
        </div>
    </div>
@endsection

