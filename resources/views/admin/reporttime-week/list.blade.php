@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
    <style>
        table.table-reporttime td label{font-weight:normal}
        table.table-reporttime tfoot td{font-weight:bold}
        table.table-reporttime thead th{    vertical-align: middle;}
    </style>
@endsection
@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script> <!-- SỬ DỤNG SWEETALERT ĐỂ LÀM HỘP THOẠI ALERT CỦA JAVASCRIPT : https://viblo.asia/p/su-dung-sweetalert-de-lam-hop-thoai-alert-cua-javascript-lA7GKwEyGKZQ-->
    <script type="text/javascript">
        // Define these functions globally so they can be accessed from inline event handlers
        function Showinput(label) {
            var input = label.nextElementSibling;
            if (input && input.type === "text") {
                input.style.display = "inline";
                input.focus();
                label.style.display = "none";
            }
        }

        function Hideinput(input) {
            var label = input.previousElementSibling;
            if (label && label.tagName === "LABEL") {
                // Update the label with the new value
                var newValue = parseFloat(input.value) || 0;
                label.textContent = newValue.toFixed(2);

                // Update the footer total
                updateAdjustmentTotal();

                // Hide the input
                label.style.display = "inline";
                input.style.display = "none";
            }
        }

        function updateAdjustmentTotal() {
            var total = 0;
            $('input[name="adjus"]').each(function() {
                var value = parseFloat($(this).val()) || 0;
                total += value;
            });
            $(".footer_adjus").text(total.toFixed(2));
        }

        $(window).on('load',function() {
            var checkboxAll = $('#selectAll');
            var checkboxItem = $('input[name="options[]"]')
            var checkboxSubmit = $('.btn-check-submit');

            // Load data from API
          //  loadReporttimeData();
           loadReporttimeWeekData();
          

            // Add change event handler to the dropdown
            $('.form-search-select').on('change', function() {
                var reportId = $(this).val();
                loadReporttimeData(reportId);
                // Display totals in footer
                $(".footer_total_time,.footer_total_user_time,.footer_spend_time,.footer_total_rate,.footer_adjus").text(0);
                $('input[name="week_text"]').val($('.form-search-select').find('option:selected').text());
                console.log('on change');
            });

            function loadReporttimeData(reportId) {
                // Show loading indicator
                $('#reporttime-table-body').html('<tr><td colspan="12" class="text-center">Loading data...</td></tr>');

                // Prepare the URL with the report_id parameter if provided
                var url = '{{ route("fetch.reporttime.data") }}';
                if (reportId) {
                    url += '?report_id=' + reportId;
                }

                // Fetch data from our backend proxy endpoint
                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        console.log('API Response data new:', response);
                        // Check if response has tasks property or is an array directly
                        var data = Array.isArray(response) ? response :
                                  (response.tasks ? response.tasks : []);

                        if (data && data.length > 0) {
                            displayReporttimeData(data);
                        } else {
                            // If no data from API, show error message
                            $('#reporttime-table-body').html('<tr><td colspan="12" class="text-center">No data available</td></tr>');
                         //   alert('No reporttime data available. Please try again later.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching data:', error);
                        console.error('Status:', status);
                        console.error('Response:', xhr.responseText);

                        // If API call fails, show error message
                        $('#reporttime-table-body').html('<tr><td colspan="12" class="text-center">Error loading data</td></tr>');
                        alert('Failed to load reporttime data: ' + (xhr.responseJSON || 'Server error'));
                    }
                });
            }
            //load data week
            function loadReporttimeWeekData() {
                $('.form-search-select').html('<option>Loading data...</option>');
                // Fetch data from our backend proxy endpoint
                $.ajax({
                    url: '{{ route("fetch.reporttimeweek.data") }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        console.log('API Response week:', response);
                        // Check if response is an array directly or has a reports property
                        var data = Array.isArray(response) ? response :
                                  (response.reports ? response.reports : []);

                        if (data && data.length > 0) {
                            displayReporttimeWeekData(data);

                            // Automatically load data for the first report in the list
                            if (data[0] && data[0].id) {
                                loadReporttimeData(data[0].id);
                            }
                            $('input[name="week_text"]').val($('.form-search-select').find('option:selected').text());
                        } else {
                            // If no data from API, show error message
                            $('.form-search-select').html('<option>No data available</option>');
                           // alert('No week data available. Please try again later.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Failed to load week options from API:', error);
                        console.error('Status:', status);
                        console.error('Response:', xhr.responseText);

                        // If API call fails, show error message
                        $('.form-search-select').html('<option>Error loading data</option>');
                        alert('Failed to load week data: ' + (xhr.responseJSON || 'Server error'));
                    }
                });
            }

              //data for select week
              function displayReporttimeWeekData(data) {
                var tableBody1 = $('.form-search-select');
                tableBody1.empty();

                $.each(data, function(index, item) {
                    var selected = (item.id == 218) ? ' selected' : '';
                    var row = '<option value="' + (item.id || '') + '"' + selected + '>' + item.name + '</option>';
                    tableBody1.append(row);
                });

            }

            // Function to display sample data if API fails

            function displayReporttimeData(data) {
                var tableBody = $('#reporttime-table-body');
                tableBody.empty();

                var footer_total_time = 0;
                var footer_total_user_time = 0;
                var footer_spend_time =0;
                var footer_total_rate = 0;
                var footer_adjus =0;
                var total_arr_user = [];

                $.each(data, function(index, item) {
                    var row = '<tr>' +
                        '<td class="text-center">' +
                        '<span class="custom-checkbox">' +
                        '<input type="checkbox" name="options[]" value="' + (item.id || '') + '">' +
                        '<label for="checkbox1"></label>' +
                        '</span>' +
                        '</td>' +
                        '<td >' + (index + 1) + '</td>' +
                        '<td>' + (item.task_id || '') + '</td>' +
                        '<td>' + (item.name || '') + '</td>' +
                        '<td>' + (item.status || '') + '</td>' +
                        '<td>' + (item.username || '') + '</td>' +
                        '<td>' + (item.total_time || '') + '</td>' +
                        '<td>' + (item.user_time || '') + '</td>' +
                        '<td>' + (item.total_time_level || '') + '</td>' +
                        '<td>' + (item.time_rate || '') + '</td>' +
                        '<td><label onclick="Showinput(this)">' + (parseFloat(item.adjus) || 0).toFixed(2) + '</label><input style="display:none" class="col-lg-8" type="text" name="adjus" value="' + (parseFloat(item.adjus) || 0).toFixed(2) + '" onblur="Hideinput(this)" /></td>' +
                        '</tr>';
                    tableBody.append(row);
                    // Parse values and handle NaN
                    var totalTime = parseFloat(item.total_time) || 0;
                    var userTime = parseFloat(item.user_time) || 0;
                    var spentTime = parseFloat(item.total_time_level) || 0;
                    var rateTime = parseFloat(item.time_rate) || 0;
                    var adjusTime = parseFloat(item.adjus) || 0;

                    // Add to totals
                    footer_total_time += totalTime;
                    footer_total_user_time += userTime;
                    footer_spend_time += spentTime;
                    footer_total_rate += rateTime;
                    footer_adjus += adjusTime;
                    total_arr_user.push(userTime);

                });
                console.log(total_arr_user);
                // Display totals in footer
                $(".footer_total_time").text(footer_total_time.toFixed(2));
                $(".footer_total_user_time").text(footer_total_user_time.toFixed(2));
                $(".footer_spend_time").text(footer_spend_time.toFixed(2));
                $(".footer_total_rate").text(footer_total_rate.toFixed(2));
                $(".footer_adjus").text(footer_adjus.toFixed(2));

                // Calculate adjustment total from input values
                updateAdjustmentTotal();

                // Reinitialize checkbox events
                checkboxItem = $('input[name="options[]"]');
                initCheckboxEvents();
            }

            function initCheckboxEvents() {
                // checkbox all checked
                checkboxAll.change(function() {
                    var isCheckedAll = $(this).prop('checked');
                    checkboxItem.prop('checked', isCheckedAll);
                    renderCheckAllSubmitBtn();
                });

                // checkbox item checked
                checkboxItem.change(function() {
                    var isCheckedAll = checkboxItem.length === $('input[name="options[]"]:checked').length
                    checkboxAll.prop('checked', isCheckedAll);
                    renderCheckAllSubmitBtn();
                });
            }

            // render check all submit changed
            function renderCheckAllSubmitBtn() {
                var checkedCount = $('input[name="options[]"]:checked').length;

                if (checkedCount > 0) {
                    checkboxSubmit.removeClass('disabled');
                } else {
                    checkboxSubmit.addClass('disabled');
                }
            }

            // checkbox all delete
            $('#checkboxDelete').click(function(event) {
                event.preventDefault();
                swal({
                        title: `Bạn có chắc chắn muốn xóa bản ghi?`,
                        text: "Nếu bạn xóa, nó sẽ biến mất.",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    })
                    .then((willDelete) => {
                        if (willDelete) {
                            var allids = [];
                            $('input[name="options[]"]:checked').each(function() {
                                allids.push($(this).val());
                            })

                            $.ajax({
                                type: "GET",
                                url: "{{ route('delete.reporttime') }}",
                                data: {
                                    options: allids,
                                },
                                success: function(response) {
                                    location.reload(alert(response));
                                }
                            })
                        }
                    });
            });

            // confirm delete
            $('.submit_delete').click(function(event) {
                var form = $(this).closest("form");
                event.preventDefault();
                swal({
                        title: `Bạn có chắc chắn muốn xóa bản ghi?`,
                        text: "Nếu bạn xóa, nó sẽ biến mất.",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    })
                    .then((willDelete) => {
                        if (willDelete) {
                            form.submit();
                        }
                    });
            });

            
       

            // $('#submit').click(function (event){
            //     event.preventDefault();
            //     var reportId = $('.form-search-select').val();
            //     loadReporttimeData(reportId);
            // });
//save dât when click "Save Report Time"
$('#submit').click(function (event){
    event.preventDefault();
    // Get selected week ID
    var weekId = $('.form-search-select').val();
    //var weekId = 218;
    // Collect all selected rows' data
    var selectedRows = [];
    $('#reporttime-table-body input[name="options[]"]:checked').each(function() {
        var $row = $(this).closest('tr');
        selectedRows.push({
             //   id: $(this).val(),           
             report_week_id: weekId,
            task_id: $row.find('td').eq(2).text(),
          //  name: $row.find('td').eq(3).text(),
          //  status: $row.find('td').eq(4).text(),
            username: $row.find('td').eq(5).text(),
          //  total_time: $row.find('td').eq(6).text(),
          //  user_time: $row.find('td').eq(7).text(),
            spenttime: $row.find('td').eq(8).text(),
           // rate: $row.find('td').eq(9).text(),
           spenttime_adjustment: $row.find('td').eq(10).find('label').text()
        });
    });

    if (selectedRows.length === 0) {
        swal({
                        title: `Hãy chọn ít nhất 1 dòng để save`,
                         icon: "warning",
                       // buttons: true,
                       buttons: {
        confirm: {
            text: "OK",
            visible: true,
            className: "", // optional custom class
            closeModal: true
        }
    },
                        dangerMode: true,
                    })
        return;
    }
    console.log(selectedRows); 
    // Send data to backend via AJAX
    $.ajax({
         url: '{{ route("save.reporttime") }}',
        type: 'POST',
        contentType: 'application/json', // important!
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    //     contentType: 'application/json',
    // headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
    data: JSON.stringify({
      
        rows: selectedRows
    }),
    // data: {
    //     week_id: weekId,
    //    // rows: JSON.stringify(selectedRows), // <-- pass as raw array
    //    rows: selectedRows, // <-- pass as raw array
    //     _token: $('meta[name="csrf-token"]').attr('content')
    // },
        success: function(response) {
            swal({
                        text: `Dữ liệu đã được lưu`,
                        icon: "success",
                        buttons: {
        confirm: {
            text: "OK",
            visible: true,
            className: "", // optional custom class
            closeModal: true
        }
    },
                        dangerMode: true,
                    })
            // Optionally reload or update UI
        },
        error: function(xhr) {
            swal({
                        title: `Lỗi lưu dữ liệu`,
                         icon: "warning",
                         buttons: {
        confirm: {
            text: "OK",
            visible: true,
            className: "", // optional custom class
            closeModal: true
        }
    },
                        dangerMode: true,
                    })
                    console.log(xhr.responseJSON ? xhr.responseJSON.message : xhr);
        }
    });
});

        });
    </script>
@endsection

@section('content')
    <?php
        use Carbon\Carbon;
    ?>
    @include('sweetalert::alert')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Reporttime Week
                </h1>
            </div>
        </div>
    </div>
    <!-- END Hero -->

    <!-- Page Content -->
    <div class="content">
        <!-- Info -->

        <!-- END Info -->

        <!-- Dynamic Table Full -->
        <div class="block block-rounded" style="overflow-x: auto">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-search">
                        
                            <form action="{{ route('export.reporttime') }}" class="tree-most" method="POST">

                            <div class="orderby-wrapper row 4446666">
                                    <div class="col-lg-3 ">
                                        <label for="">Week reporttime</label>
                                        <select name="week" class="orderby form-search-select">

                                          </select>
                                          <!-- name of file export -->
                                          <input  type="hidden" name="week_text"/>
                                     </div>
                                     <div class="col-lg-3 ">
                                         <label  style="visibility: hidden;display:block">Xuất file excel</label>
                                          <button class="btn-primary bg-success btn-reset col-lg-3" id="export_" style="width: 200px;max-width: 100%;margin-top: 6px !important;">
                                            <i class="fas si si-printer"></i>
                                            Xuất file excel
                                        </button>
                                     

                                    </div>
                                    <div class="col-lg-3 " >
                                    <label  style="visibility: hidden;display:block">Save Report Time</label>
                                        <button style="flex: 0 0 100%;width:100%;margin-top: 6px !important;" class="btn-primary btn-search col-lg-12"  id="submit">
                                            Save Report Time
                                        </button>
                                    </div>
                                 
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 list-add">

                    </div>
                </div>


            </div>

            <div class="block-content">
                <!-- <div class="mb-3 text-right">
                    <button id="refresh-data" class="btn btn-primary">
                        <i class="fas fa-sync-alt"></i> Refresh Data
                    </button>
                </div> -->
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table  class="table table-bordered table-striped table-vcenter table-reporttime">
                    <thead>
                        <tr>
                            <th>
                                <span class="custom-checkbox">
                                    <input type="checkbox" id="selectAll">
                                    <label for="selectAll"></label>
                                </span>
                            </th>
                            <th >Stt</th>
                             <th>Task_id</th>
                            <th>Task_name</th>
                            <th>Status</th>
                            <th>User</th>
                            <th>Total_time</th>
                            <th>User_time</th>
                            <th>Spenttime</th>
                            <th>Rate</th>
                            <th>FGC-Spent_time-Adjustment</th>
                        </tr>
                    </thead>
                    <tbody id="reporttime-table-body">

                    <!-- <tr>
                            <td>
                            <span class="custom-checkbox">
                                        <input type="checkbox" name="options[]" value="1">
                                        <label for="checkbox1"></label>
                                    </span>
                            </td>
                            <td >Stt</td>
                            <td>86cz79cyx</td>
                            <td>Task_name</td>
                            <td>Status</td>
                            <td>User</td>
                            <td>Total_time</td>
                            <td>Hieu Duong</td>
                            <td>6</td>
                            <td>Rate</td>
                            <td><label>2</label></td>
                        </tr> -->
                       
                        <!-- Data will be loaded here via AJAX -->
                        <tr>
                            <td colspan="11" class="text-center">Loading data...</td>
                        </tr>
                    </tbody>
                    <tfoot>
                     <tr>
                    <th colspan="6">Totals</th>
                    <td class="footer_total_time">0</td>
                    <td class="footer_total_user_time">0</td>
                    <td class="footer_spend_time">0</td>
                    <td class="footer_total_rate">0</td>
                    <td class="footer_adjus">0</td>
                    </tr>
                  </tfoot>
                </table>
            </div>
        </div>
        <!-- END Dynamic Table Full -->

    </div>
    <!-- END Page Content -->
@endsection
