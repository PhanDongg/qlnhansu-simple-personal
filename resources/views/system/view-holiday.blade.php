@extends('system.backend')
@section('css_before')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">;
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">;
@endsection
@section('js_after')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.4.0/cleave.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        window.onload = function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        }
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            // show holiday
            $('.show-holiday').click(function() {
                var url = $(this).attr('data-url');
                $.ajax({
                    type: 'get',
                    url: url,
                    success: function(response) {
                        var applicable = new Date(response.data.applicable_date)
                            .toLocaleDateString();
                        var end = new Date(response.data.end_date).toLocaleDateString();

                        $('.detail-applicable-date').text(applicable);
                        $('.detail-end-date').text(end);
                        $('.detail-system-note').text(response.data.note);
                        $('.detail-dayoff').text(response.data.day_of_week);
                        $('.detail-category').text(response.data.category_id);
                        $('.detail-number-day').text(response.data.number_day);
                        console.log($('.detail-system-note').text(response.data.note));
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        //xử lý lỗi tại đây
                    }
                })
            })
        });
    </script>
@endsection

@section('content')
    <?php

    use Carbon\Carbon;
    use App\Helpers\Helper;
    ?>
    @include('sweetalert::alert')
    <!-- Hero -->
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-sm-fill h3 my-2">
                    Quản lý lịch nghỉ lễ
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
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <div class="form-search">
                            <form action="{{ route('view.holiday') }}" class="tree-most" method="get">
                                <div class="orderby-wrapper row">
                                    <div class="col-lg-6">
                                        <label for="">Năm</label>
                                        <select name="year" id="year" class="form-search-select">
                                            <option value="">--Chọn năm-- </option>
                                            @for ($i = -2; $i <= 2; $i++)
                                            @if (app('request')->year)
                                            <option value="{{ Carbon::now()->year + $i }}"
                                                @if (Carbon::now()->year + $i == app('request')->year) selected="selected" @endif>
                                                {{ Carbon::now()->year + $i }}
                                            </option>
                                            @else
                                            <option value="{{ Carbon::now()->year + $i }}"
                                                @if (Carbon::now()->year + $i == Carbon::now()->year) selected="selected" @endif>
                                                {{ Carbon::now()->year + $i }}
                                            </option>
                                        @endif
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-lg-6 form-search-btn">
                                        <button class="btn-primary btn-search ml-2" id="submit"><i
                                                class="fas fa-search"></i>
                                            Tìm kiếm
                                        </button>
                                        <a class="btn-secondary btn-reset ml-2" href="{{ route('view.holiday') }}"
                                            id="reset">
                                            <i class="fas fa-sync-alt"></i>
                                            Reset
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <div class="block-content block-content-full">
                <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
                <table class="table table-bordered table-striped table-vcenter ">
                    <thead>
                        <tr>
                            {{-- <th class="text-center">Id</th> --}}
                            <th class="d-none d-sm-table-cell" style="text-align: center">Tên danh mục</th>
                            <th style="text-align: center">Số ngày</th>
                            <th style="text-align: center">Ngày áp dụng</th>
                            <th style="text-align: center">Ngày kết thúc</th>
                            <th style="text-align: center">Thứ</th>
                            <th style="text-align: center">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($holidays as $hol)
                            <tr key="{{ $hol->id }}">
                                <td class="" style="text-align: center">
                                    {{ $hol->category->name }}
                                </td>
                                <td style="text-align: center">
                                    <em class="bg-success" style="padding: 2px 16px; border-radius: 4px">
                                        {{ $hol->number_day }}
                                    </em>
                                </td>
                                <td style="text-align: center">
                                    {{ date('d/m/Y', strtotime($hol->applicable_date)) }}

                                </td>
                                <td style="text-align: center">
                                    {{ date('d/m/Y', strtotime($hol->end_date)) }}
                                </td>
                                <td style="text-align: center">
                                    {{ $hol->day_of_week }}
                                </td>
                                <td style="text-align: center">
                                    <button
                                        class="dt-button buttons-copy btn btn-html5 btn-sm btn-primary bg-secondary show-holiday btn-show"
                                        id="show-holiday" data-url="{{ route('show.holiday', $hol->id) }}"
                                        data-bs-toggle="modal" data-bs-target="#detail-holiday" title="Chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{-- {{ $diary->links() }} --}}
            </div>
        </div>
    </div>
    <!-- END Page Content -->

    <!-- Modal detail holiday -->
    @include('system.detail-holiday')
@endsection
