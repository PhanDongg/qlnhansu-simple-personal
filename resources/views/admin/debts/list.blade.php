@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
@endsection

@section('js_after')
    <script src="{{'/assets/js/functions/searchAjax.js'}}"></script>
    <script src="{{ '/assets/js/functions/deleteResponse.js' }}"></script>
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>

    <script type="text/javascript">
        function dropAjax(id) {
             $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: "{{ route('debtPaymentDropAjax') }}",
                data: {
                    id: id
                },
                success: function(response) {
                   if(response == 0){
                        dropError();
                        location.reload();
                   }
                   if(response == 1){
                        dropSuccess();
                        location.reload();
                   }
                   if(response == 2){
                        notFound();
                        location.reload();
                   }
                }
            })
        }
        function onLoad(id, url) {
            const payments = JSON.parse( document.getElementById('debt_payment_money'+id).value)
            let row = ""
            let total = 0
            let customerName = document.getElementById('debt_payment_money'+id).dataset.customerName;
            payments.map(element => {
                const [year, month, day] = element.date_log.split('-');
                const formattedDate = `${day}/${month}/${year}`;
                let money = element.money.toLocaleString('en-US', { style: 'decimal' });

                const [year1, month1, day1] = element.debt_pay.pay_date.split('-');
                const formattedDate1 = `${day1}/${month1}/${year1}`;

                let pay_type = element.debt_pay.pay_type == 1 ? 'Chuyển khoản' : 'Tiền mặt';
                debtPayMon =  element.debt_pay.money.toLocaleString('en-US', { style: 'decimal' })

                row += "<tr><td>" + customerName +" - "+ pay_type + " - " + formattedDate1 + " -["+debtPayMon +" VNĐ]"+
                    "</td> <td>" + formattedDate + "</td> <td class='text-right'>" + money +  "</td> <td class='text-right'><button onclick='dropAjax("+element.id +")' class='btn btn-danger' title='Xóa'>Xóa </button></td> </tr> "
                total += element.money
            });
            total = total.toLocaleString('en-US', { style: 'decimal' });
            row += `
      <tr>
        <td colspan="2" style="border-right: none">Tổng tiền:</td>
        <td class="text-right" style="border-right: none;border-left: none;">${total}</td>
        <td style="border-left: none;"></td>
      </tr>`;

            document.getElementById('modal_content').innerHTML = row;
            document.getElementById('modal-view-details').innerHTML = '<a class="dt-button buttons-copy btn btn-html5 btn-primary table-btn" title="Xem chi tiết" href="'+url+'">Xem chi tiết</a>'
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
                                url: "{{ route('debtDropAjax') }}",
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
                                const reason = "Nguyên nhân do tồn tại dữ liệu liên quan bên nhật kí phân bổ";
                                const record = 'name'
                                responseDelete(success_id, error_id , notification_id , response, modal_id , reason, record,  ids_id)
                            }
                        })
                });

                let timeout = null;
                let url = "{{ route('debtSearchAjax') }}";

                $('#customer_ids').select2();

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

                $(document).on('click', '#send_mail', function(e) {
                    e.preventDefault();
                    var id = $('input[name="input_customer_id"]').val()
                    const url = $(this).data('link')
                    activeMailSuccess()
                       $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            type: "POST",
                            url: url,
                            data: {id},
                        }).done(function (response) {
                            sendSuccess()
                        }).fail(function (response) {
                           sendError()
                        });
                })

                $(document).on('click', '#delete_item', function (e) {
                    e.preventDefault()
                    id = $(this).data('id');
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
                            switch(response.status) {
                                case 'success':
                                    dropSuccess();
                                    location.reload()
                                    break;
                                case 'error' :
                                    dropError();
                                    break;
                                case 'exits':
                                    recordUsed();
                                    break;
                            }
                        }).fail(function (response) {
                            dropError();
                        });
                        }
                    })
                })

                $('#myModal').on('hide.bs.modal', function (e) {
                    location.reload();
                });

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
                };

                $('#export').click(function (e) {
                    var allids = [];
                    $('input[name="options[]"]').each(function() {
                        allids.push($(this).val());
                    })
                    e.preventDefault();
                    let _url = "{{ url('/admin/debt/export') }}" + '/' + allids;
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
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Lịch sử thanh toán</h4>
                    <button type="button" class="close" data-dismiss="modal" title="Đóng">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-vcenter ">
                            <thead>
                                <tr>
                                    <th>
                                        Nguồn phân bổ
                                    </th>
                                    <th>
                                        Ngày phân bổ
                                    </th>
                                    <th class="text-right">
                                        Số tiền (VNĐ)
                                    </th>
                                    <th>
                                        Hành động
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


        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">

            <div class="block-header">
                <div class="" style="width: 100%">
                    <form action="{{route('debt.index')}}" class="tree-most" method="GET" >
                        <div class="orderby-wrapper">
                            <div class="row">

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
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

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="">Hình thức thanh toán:</label> <br>
                                        <?php echo \App\Helpers\Helper::renderSelectPackage('pay_type',app('request')->pay_type,'','orderby form-control',0);?>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="form-group">
                                        <label for="from">Ngày mua</label>
                                        <div class="form-group__custom">
                                            <input type="text" placeholder="Từ ngày" onfocus="(this.type='date')" id="from" name="from" class="orderby form-control" value="{{ old('from', request()->from) ? date('d/m/Y', old('from', strtotime(request()->from))) : '' }}">
                                                <span>~</span>
                                            <input type="text" placeholder="Đến ngày" onfocus="(this.type='date')" id="to" name="to" class="orderby form-control" value="{{ old('to',strtotime(request()->to)) ? date('d/m/Y', old('to',strtotime(request()->to))) : '' }}">
                                        </div>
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
                                        <button class="btn-primary btn-search button mr-2" id="submit" type="submit" title="Tìm kiếm"><i class="fas fa-search"></i> <span>Tìm kiếm</span></button>
                                        <a href="{{route('debt.index')}}" title="Trở lại" class=" button btn-reset btn-secondary mr-2" style="display: inline-block; padding: 3px 8px" id="reset">
                                            <i class="fas fa-sync-alt"></i> <span>Trở lại</span>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 mb-2">
                                    <div class="orderby-wrapper__item" >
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
                  dropError();
                </script>
            @endif
            @if (Session::has('exist'))
                <script>
                  recordUsed();
                </script>
            @endif
            @if (Session::has('not_exist'))
                <script>
                   infoEmpty();
                </script>
            @endif
            @if (Session::has('send_error'))
                <script>
                   sendError();
                </script>
            @endif
            @if (Session::has('notFound'))
                <script>
                   notFound();
                </script>
            @endif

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
                                <th>Tổng số tiền nợ (VNĐ) </th>
                                <th>Số tiền đã trả (VNĐ) </th>
                                <th>Trạng thái trả</th>
                                <th>Hình thức thanh toán</th>
                                <th>Tiền thanh toán định kì</th>
                                <th>Ngày thanh toán</th>
                                <th>Ngày mua</th>
                                <th>Ngày kết thúc</th>
                                <th>Trạng thái</th>
                                <th>
                                    <div class="display-center">
                                        <a class="dt-button-left buttons-copy btn btn-html5 btn-sm btn-danger btn-options disabled btn-check-submit" id="checkboxArticles" title="Xóa">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                        <a class="dt-button buttons-copy btn-options btn btn-html5 btn-sm btn-primary" title="Thêm" href="{{route('debt.create')}}" title="Thêm">
                                        <i class="fas fa-plus"></i>
                                        </a>
                                        @if($send_mail == true)
                                            <a  data-toggle="modal" data-target="#debt_modal" title="Gửi mail" data-link= "{{ route('sendDebtMail') }}" id="send_mail" class="btn-options dt-button buttons-copy btn btn-html5 btn-sm btn-primary " href="{{route('debt.create')}}">
                                                <i class="fab fa-telegram-plane"></i>
                                            </a>
                                        @endif
                                    </div>
                                </th>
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
                                <td class="text-center">
                                    {{ number_format($index + 1) }}
                                    <input type="hidden" name="input_customer_id" value="{{$debt->customer->id}}">
                                </td>
                                <td class="">
                                    {{ $debt->customer->name }}
                                </td>
                                <td class="d-none d-sm-table-cell">
                                    {{ $debt->product_name }}
                                </td>
                                <td>
                                    {{ number_format(str_replace('.00','',$debt->total_price)) }}
                                </td>
                                <td>
                                    {{  number_format($debt->debtPaymentLogProduct->sum('money')) }}
                                    <input type="hidden" id="debt_payment_money{{$debt->id}}" value="{{$debt->debtPaymentLogProduct}}" data-customer-name="{{ $debt->customer->name }}"/>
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
                                    {{ str_replace('.00','',$debt->recurring_payments)}}
                                </td>
                                <td>
                                    {{ $debt->recurring_payment_date }}
                                </td>
                                <td>
                                    {{ date('d/m/Y', strtotime($debt->start_date)) }}
                                </td>
                                <td>
                                    {{ !empty($debt->end_date)?date('d/m/Y', strtotime($debt->end_date)):'' }}
                                </td>
                                <td>
                                    {{ $debt->status == "0" ? "Đóng" : "Mở" }}
                                </td>
                                <td>
                                    <div class="display-center">
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary table-btn btn-options " title="Sửa"
                                            href="{{ route('debt.edit', $debt->id) }}">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a class="dt-button buttons-copy btn btn-html5 btn-sm btn-warning table-btn details btn-options " title="Xem nhanh"
                                        data-target="#details_modal" data-toggle="modal"
                                            onclick="onLoad({{$debt->id}}, '{{ route('payment.show',$debt->id) }}')" title="details">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                        <a id="delete_item" data-id="{{$debt->customer->id}}" data-url="{{ route('debt.destroy', $debt->id) }}" title="Xóa"
                                            class="dt-button buttons-copy btn btn-html5 btn-sm btn-danger table-btn btn-options">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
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
