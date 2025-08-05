<!doctype html>
<html lang="{{ config('app.locale') }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

        <title>Quản lý nhân sự</title>

        <meta name="description" content="OneUI - Bootstrap 4 Admin Template &amp; UI Framework created by pixelcave and published on Themeforest">
        <meta name="author" content="pixelcave">
        <meta name="robots" content="noindex, nofollow">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Icons -->
        <link rel="shortcut icon" href="{{ asset('media/favicons/favicon.png') }}">
        <link rel="icon" sizes="192x192" type="image/png" href="{{ asset('media/favicons/favicon-192x192.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('media/favicons/apple-touch-icon-180x180.png') }}">

        <!-- Fonts and Styles -->
        @yield('css_before')
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
        <link rel="stylesheet" id="css-main" href="{{ asset('/css/oneui.css') }}">
        <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
        <!-- You can include a specific file from public/css/themes/ folder to alter the default color theme of the template. eg: -->
        <link rel="stylesheet" id="css-theme" href="{{'/css/themes/custom.css'}}">
        @yield('css_after')
        <!-- END Page Container -->
        <!-- OneUI Core JS -->
        <script src="{{ mix('js/manifest.js') }}"></script>
        <script src="{{ mix('js/vendor.js') }}"></script>
        <script src="{{ mix('js/oneui.app.js') }}"></script>
        <!-- Laravel Scaffolding JS -->
        <script src="{{ mix('/js/laravel.app.js') }}"></script>

        <!-- Scripts -->
        <script>window.Laravel = {!! json_encode(['csrfToken' => csrf_token(), ]) !!};</script>
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="{{ '/assets/js/functions/notification.js'}}"></script>

    </head>
    <body>
        @php $user = \Illuminate\Support\Facades\Auth::user() @endphp
        <div id="page-container" class="sidebar-o enable-page-overlay sidebar-dark side-scroll page-header-fixed main-content-narrow">
            <!-- Side Overlay-->
            <aside id="side-overlay" class="font-size-sm">
                <!-- Side Header -->
                <div class="content-header border-bottom">
                    <!-- User Avatar -->
                    <a class="img-link mr-1" href="javascript:void(0)">
                        <img class="img-avatar img-avatar32" src="{{ asset('media/avatars/avatar10.jpg') }}" alt="">
                    </a>
                    <!-- END User Avatar -->

                    <!-- User Info -->
                    <div class="ml-2">
                        <a class="text-dark font-w600 font-size-sm" href="javascript:void(0)">Adam McCoy</a>
                    </div>
                    <!-- END User Info -->

                    <!-- Close Side Overlay -->
                    <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                    <a class="ml-auto btn btn-sm btn-alt-danger" href="javascript:void(0)" data-toggle="layout" data-action="side_overlay_close">
                        <i class="fa fa-fw fa-times"></i>
                    </a>
                    <!-- END Close Side Overlay -->
                </div>
                <!-- END Side Header -->

                <!-- Side Content -->
                <div class="content-side">
                    <p>
                        Content..
                    </p>
                </div>
                <!-- END Side Content -->
            </aside>
            <!-- END Side Overlay -->

            <nav id="sidebar" aria-label="Main Navigation">
                <!-- Side Header -->
                <div class="content-header bg-white-5">
                    <!-- Logo -->
                    <a class="font-w600 text-dual" href="/">
                        <span class="smini-visible">
                            <i class="fa fa-circle-notch text-primary"></i>
                        </span>
                        <span class="smini-hide font-size-h5 tracking-wider">
                            <span class="font-w400">QLNV</span>
                        </span>
                    </a>
                    <!-- END Logo -->

                    <!-- Extra -->
                    <div>
                        <!-- Options -->
                        <div class="dropdown d-inline-block ml-2">
                            <a class="btn btn-sm btn-dual" id="sidebar-themes-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
                                <i class="si si-drop"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right font-size-sm smini-hide border-0" aria-labelledby="sidebar-themes-dropdown">
                                <!-- Color Themes -->
                                <!-- Layout API, functionality initialized in Template._uiHandleTheme() -->
                                <a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="default" href="#">
                                    <span>Default</span>
                                    <i class="fa fa-circle text-default"></i>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="{{ asset('css/themes/amethyst.css') }}" href="#">
                                    <span>Amethyst</span>
                                    <i class="fa fa-circle text-amethyst"></i>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="{{ asset('css/themes/city.css') }}" href="#">
                                    <span>City</span>
                                    <i class="fa fa-circle text-city"></i>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="{{ asset('css/themes/flat.css') }}" href="#">
                                    <span>Flat</span>
                                    <i class="fa fa-circle text-flat"></i>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="{{ asset('css/themes/modern.css') }}" href="#">
                                    <span>Modern</span>
                                    <i class="fa fa-circle text-modern"></i>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="{{ asset('css/themes/smooth.css') }}" href="#">
                                    <span>Smooth</span>
                                    <i class="fa fa-circle text-smooth"></i>
                                </a>
                                <!-- END Color Themes -->

                                <div class="dropdown-divider"></div>

                                <!-- Sidebar Styles -->
                                <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                                <a class="dropdown-item font-w500" data-toggle="layout" data-action="sidebar_style_light" href="#">
                                    <span>Sidebar Light</span>
                                </a>
                                <a class="dropdown-item font-w500" data-toggle="layout" data-action="sidebar_style_dark" href="#">
                                    <span>Sidebar Dark</span>
                                </a>
                                <!-- Sidebar Styles -->

                                <div class="dropdown-divider"></div>

                                <!-- Header Styles -->
                                <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                                <a class="dropdown-item font-w500" data-toggle="layout" data-action="header_style_light" href="#">
                                    <span>Header Light</span>
                                </a>
                                <a class="dropdown-item font-w500" data-toggle="layout" data-action="header_style_dark" href="#">
                                    <span>Header Dark</span>
                                </a>
                                <!-- Header Styles -->
                            </div>
                        </div>
                        <!-- END Options -->

                        <!-- Close Sidebar, Visible only on mobile screens -->
                        <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                        <a class="d-lg-none btn btn-sm btn-dual ml-1" data-toggle="layout" data-action="sidebar_close" href="javascript:void(0)">
                            <i class="fa fa-fw fa-times"></i>
                        </a>
                        <!-- END Close Sidebar -->
                    </div>
                    <!-- END Extra -->
                </div>
                <!-- END Side Header -->
                <?php
                $req = \Request::route()->getName();
                ?>
                <!-- Sidebar Scrolling -->
                <div class="js-sidebar-scroll">
                    <!-- Side Navigation -->
                    <div class="content-side">
                        <ul class="nav-main">
                            <!-- EMPLOYEE START -->

                            @if($user->isAdmin() || $user->isAccountant())
                                <li class="nav-main-item {{  ($req == 'employee.index') || ($req == 'employee.create') ? ' open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon fas fa-user-friends"></i>
                                        <span class="nav-main-link-name">Quản lý nhân viên</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'employee.index' ? 'active' : ''}}" href="{{route('employee.index')}}">
                                                <span class="nav-main-link-name">Danh sách nhân</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'employee.create' ? 'active' : ''}}" href="{{route('employee.create')}}">
                                                <span class="nav-main-link-name">Thêm nhân viên</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            @if($user->isAdmin() || $user->isAccountant())
                                <li class="nav-main-item {{ ($req == 'salary.index') || ($req == 'salary.create') ? ' open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon  fas fa-calculator"></i>
                                        <span class="nav-main-link-name">Lương tháng</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'salary.index' ? 'active' : ''}}" href="{{route('salary.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách </span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{$req == 'salary.create' ? 'active' : ''}}" href="{{route('salary.create')}}">
                                                <span class="nav-main-link-name">Thêm mới</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            @if($user->isAdmin() )
                                <li class="nav-main-item {{  ($req  == 'manage-review.index') || ($req == 'manage-review.create') ? ' open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon fas fa-chart-line"></i>
                                        <span class="nav-main-link-name">Quản lý review lương</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{$req == 'manage-review.index' ? 'active' : ''}}" href="{{route('manage-review.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách review lương </span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{$req == 'manage-review.create' ? 'active' : ''}}" href="{{route('manage-review.create')}}">
                                                <span class="nav-main-link-name">Thêm mới</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            @if($user->isAdmin() || $user->isAccountant())
                                <li class="nav-main-item {{ ($req == 'diary.index') || ($req =='diary.create') ? ' open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-bulb"></i>
                                        <span class="nav-main-link-name">Nhật ký lương</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'diary.index' ? 'active' : ''}}" href="{{route('diary.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách nhật ký lương</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'diary.create' ? 'active' : ''}}" href="{{route('diary.create')}}">
                                                <span class="nav-main-link-name">Thêm nhật ký lương</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            @if($user->isAdmin() || $user->isAccountant())
                                <li class="nav-main-item {{ ($req == 'advance-salary.index') || ($req =='advance-salary.create') ? ' open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-bulb"></i>
                                        <span class="nav-main-link-name">Nhật ký ứng lương</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'advance-salary.index' ? 'active' : ''}}" href="{{route('advance-salary.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách </span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'advance-salary.create' ? 'active' : ''}}" href="{{route('advance-salary.create')}}">
                                                <span class="nav-main-link-name">Thêm mới</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            @if($user->isAdmin() || $user->isAccountant())
                                <li class="nav-main-item {{ ($req == 'diary-work-at-home.index') || ($req =='diary-work-at-home.create') ? ' open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-bulb"></i>
                                        <span class="nav-main-link-name">Nhật ký làm ở nhà</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'diary-work-at-home.index' ? 'active' : ''}}" href="{{route('diary-work-at-home.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách nhật ký làm ở nhà</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'diary-work-at-home.create' ? 'active' : ''}}" href="{{route('diary-work-at-home.create')}}">
                                                <span class="nav-main-link-name">Thêm nhật ký làm ở nhà</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            <!-- EMPLOYEE START -->
                            @if($user->isAdmin() || $user->isAccountant())
                            <li class="nav-main-item {{ ($req == 'timekeep.index') || ( $req == 'timekeep.create') ? ' open' : '' }}">
                                <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                    <i class="nav-main-link-icon fas fa-pen"></i>
                                    <span class="nav-main-link-name">Danh sách nghỉ</span>
                                </a>
                                <ul class="nav-main-submenu">
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ $req == 'timekeep.index' ? 'active' : ''}}" href="{{route('timekeep.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách </span>
                                        </a>
                                    </li>
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ $req == 'timekeep.create' ? 'active' : ''}}" href="{{route('timekeep.create')}}">
                                            <span class="nav-main-link-name">Thêm mới</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif

                            @if($user->isAdmin() || $user->isAccountant())
                            <li class="nav-main-item  {{($req == 'workday.index') || ($req == 'workday.create') ? ' open' : '' }}">
                                <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                    <i class="nav-main-link-icon fas fa-calendar-alt"></i>
                                    <span class="nav-main-link-name">Ngày công trong tháng</span>
                                </a>
                                <ul class="nav-main-submenu">
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ $req == 'workday.index' ? 'active' : ''}}" href="{{route('workday.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách </span>
                                        </a>
                                    </li>
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ $req == 'workday.create' ? 'active' : ''}}" href="{{route('workday.create')}}">
                                            <span class="nav-main-link-name">Thêm mới</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif

                            @if($user->isAdmin() || $user->isAccountant())
                            <li class="nav-main-item  {{($req == 'reporttime.index') || ($req == 'reporttime.create') ? ' open' : '' }}">
                                <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                    <i class="nav-main-link-icon fas fa-calendar-alt"></i>
                                    <span class="nav-main-link-name">Reporttime Weeks</span>
                                </a>
                                <ul class="nav-main-submenu">
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ $req == 'reporttime.index' ? 'active' : ''}}" href="{{route('reporttime.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách </span>
                                        </a>
                                    </li>
                                    <!-- <li class="nav-main-item">
                                        <a class="nav-main-link {{ $req == 'reporttime.create' ? 'active' : ''}}" href="{{route('reporttime.create')}}">
                                            <span class="nav-main-link-name">Thêm mới</span>
                                        </a>
                                    </li> -->
                                </ul>
                            </li>
                            @endif


                            @if($user->isAdmin() || $user->isAccountant())
                                <li class="nav-main-item  {{($req == 'employee-performance-weekly.index') || ($req == 'workday.create') ? ' open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon fas fa-calendar-alt"></i>
                                        <span class="nav-main-link-name">Hiệu quả theo tuần</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'employee-performance-weekly.index' ? 'active' : ''}}" href="{{route('employee-performance-weekly.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách </span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'workday.create' ? 'active' : ''}}" href="{{route('workday.create')}}">
                                                <span class="nav-main-link-name">Thêm mới</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            @if($user->isAdmin() || $user->isAccountant())
                            <li class="nav-main-item {{  ($req == 'holiday.index') || ($req == 'category.index') ? ' open' : '' }}">
                                <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                    <i class="nav-main-link-icon fas fa-holly-berry"></i>
                                    <span class="nav-main-link-name">Quản lý nghỉ lễ</span>
                                </a>
                                <ul class="nav-main-submenu">
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ $req == 'holiday.index' ? 'active' : ''}}" href="{{route('holiday.index')}}">
                                            <span class="nav-main-link-name">Danh sách ngày nghỉ</span>
                                        </a>
                                    </li>
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{ $req == 'category.index' ? 'active' : ''}}" href="{{route('category.index')}}">
                                            <span class="nav-main-link-name">Danh mục</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif

                            <!-- BACH START -->
                            @if($user->isAdmin() )
                            <li class="nav-main-item {{  ($req == 'customer.index') || ($req == 'customer.create') ? ' open' : '' }}">
                                <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                    <i class="nav-main-link-icon fas fa-people-carry"></i>
                                    <span class="nav-main-link-name">Khách hàng</span>
                                </a>
                                <ul class="nav-main-submenu">
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{$req == 'customer.index' ? 'active' : ''}}" href="{{route('customer.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách khách hàng </span>
                                        </a>
                                    </li>
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{$req == 'customer.create' ? 'active' : ''}}" href="{{route('customer.create')}}">
                                            <span class="nav-main-link-name">Thêm mới</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif

                            @if($user->isAdmin() )
                            <li class="nav-main-item {{  ($req == 'debt.index') || ($req == 'debt.create') ? ' open' : '' }}">
                                <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                    <i class="nav-main-link-icon fas fa-credit-card"></i>
                                    <span class="nav-main-link-name">Khoản phải trả </span>
                                </a>
                                <ul class="nav-main-submenu">
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{$req == 'debt.index' ? 'active' : ''}}" href="{{route('debt.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách công nợ </span>
                                        </a>
                                    </li>
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{$req == 'debt.create' ? 'active' : ''}}" href="{{route('debt.create')}}">
                                            <span class="nav-main-link-name">Thêm mới</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif

                            @if($user->isAdmin() )
                            <li class="nav-main-item {{  ($req  == 'debt-pay.index') || ($req == 'debt-pay.create') ? ' open' : '' }}">
                                <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                    <i class="nav-main-link-icon fab fa-paypal"></i>
                                    <span class="nav-main-link-name">Nhật ký thanh toán</span>
                                </a>
                                <ul class="nav-main-submenu">
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{$req == 'debt-pay.index' ? 'active' : ''}}" href="{{route('debt-pay.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách công nợ </span>
                                        </a>
                                    </li>
                                    <li class="nav-main-item">
                                        <a class="nav-main-link {{$req == 'debt-pay.create' ? 'active' : ''}}" href="{{route('debt-pay.create')}}">
                                            <span class="nav-main-link-name">Thêm mới</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif

                            @if($user->isAdmin() )
                                <li class="nav-main-item {{  ($req == 'mail.index') || ($req == 'mail.create') ? ' open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon fas fa-envelope"></i>
                                        <span class="nav-main-link-name">Email-Marketing</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{$req == 'mail.index' ? 'active' : ''}}" href="{{route('mail.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách e-mail </span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{$req == 'mail.create' ? 'active' : ''}}" href="{{route('mail.create')}}">
                                                <span class="nav-main-link-name">Thêm mới</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            @if($user->isAdmin() )
                                <li class="nav-main-item {{  ($req == 'user.index') || ($req == 'user.create') ? ' open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon fas fa-user"></i>
                                        <span class="nav-main-link-name">Người dùng</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'user.index' ? 'active' : ''}}" href="{{route('user.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách </span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'user.create' ? 'active' : ''}}" href="{{route('user.create')}}">
                                                <span class="nav-main-link-name">Thêm mới</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            @if($user->isAdmin() )
                                <li class="nav-main-item {{  ($req == 'special-days.index') || ($req == 'user.create') ? ' open' : '' }}">
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon fas fa-user"></i>
                                        <span class="nav-main-link-name">Ngày đặc biệt</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'special-days.index' ? 'active' : ''}}" href="{{route('special-days.index')}}">
                                            <span class="nav-main-link-name">
                                                Danh sách </span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link {{ $req == 'special-days.create' ? 'active' : ''}}" href="{{route('special-days.create')}}">
                                                <span class="nav-main-link-name">Thêm mới</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            @if($user->isAdmin() )
                                <li class="nav-main-item">
                                    <a class="nav-main-link" href="{{route('setting.index')}}">
                                        <i class="nav-main-link-icon fas fa-pen"></i>
                                        <span class="nav-main-link-name">Cài đặt hệ thống</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                    <!-- END Side Navigation -->
                </div>
                <!-- END Sidebar Scrolling -->
            </nav>
            <!-- END Sidebar -->

            <!-- Header -->
            <header id="page-header">
                <!-- Header Content -->
                <div class="content-header">
                    <!-- Left Section -->
                    <div class="d-flex align-items-center">
                        <!-- Toggle Sidebar -->
                        <!-- Layout API, functionality initialized in Template._uiApiLayout()-->
                        <button type="button" class="btn btn-sm btn-dual mr-2 d-lg-none" data-toggle="layout" data-action="sidebar_toggle">
                            <i class="fa fa-fw fa-bars"></i>
                        </button>
                        <!-- END Toggle Sidebar -->

                        <!-- Toggle Mini Sidebar -->
                        <!-- Layout API, functionality initialized in Template._uiApiLayout()-->
                        <button type="button" class="btn btn-sm btn-dual mr-2 d-none d-lg-inline-block" data-toggle="layout" data-action="sidebar_mini_toggle">
                            <i class="fa fa-fw fa-ellipsis-v"></i>
                        </button>
                        <!-- END Toggle Mini Sidebar -->

                    </div>
                    <!-- END Left Section -->

                    <!-- Right Section -->
                    <div class="d-flex align-items-center">
                        <!-- User Dropdown -->
                        <div class="dropdown d-inline-block ml-2">
                            <button type="button" class="btn btn-sm btn-dual d-flex align-items-center" id="page-header-user-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="rounded-circle" src="{{ asset('media/avatars/avatar10.jpg') }}" alt="Header Avatar" style="width: 21px;">
                                <span class="d-none d-sm-inline-block ml-2">{{$user->name}}</span>
                                <i class="fa fa-fw fa-angle-down d-none d-sm-inline-block ml-1 mt-1"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-md dropdown-menu-right p-0 border-0" aria-labelledby="page-header-user-dropdown">
                                <div class="p-3 text-center bg-primary-dark rounded-top">
                                    <img class="img-avatar img-avatar48 img-avatar-thumb" src="{{ asset('media/avatars/avatar10.jpg') }}" alt="">
                                    <p class="mt-2 mb-0 text-white font-w500">{{$user->email}}</p>
                                    <p class="mt-2 mb-0 text-white font-w500" >{{$user->group_name}}</p>
                                </div>
                                <div class="p-2">
                                    <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{route('logout.admin')}}">
                                        <span class="font-size-sm font-w500">Log Out</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- END User Dropdown -->



                        <!-- Toggle Side Overlay -->
                        <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                        <button type="button" class="btn btn-sm btn-dual ml-2" data-toggle="layout" data-action="side_overlay_toggle">
                            <i class="fa fa-fw fa-list-ul fa-flip-horizontal"></i>
                        </button>
                        <!-- END Toggle Side Overlay -->
                    </div>
                    <!-- END Right Section -->
                </div>
                <!-- END Header Content -->

                <!-- Header Search -->
                <div id="page-header-search" class="overlay-header bg-white">
                    <div class="content-header">
                        <form class="w-100" action="/dashboard" method="POST">
                            @csrf
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                                    <button type="button" class="btn btn-alt-danger" data-toggle="layout" data-action="header_search_off">
                                        <i class="fa fa-fw fa-times-circle"></i>
                                    </button>
                                </div>
                                <input type="text" class="form-control" placeholder="Search or hit ESC.." id="page-header-search-input" name="page-header-search-input">
                            </div>
                        </form>
                    </div>
                </div>
                <!-- END Header Search -->

                <!-- Header Loader -->
                <!-- Please check out the Loaders page under Components category to see examples of showing/hiding it -->
                <div id="page-header-loader" class="overlay-header bg-white">
                    <div class="content-header">
                        <div class="w-100 text-center">
                            <i class="fa fa-fw fa-circle-notch fa-spin"></i>
                        </div>
                    </div>
                </div>
                <!-- END Header Loader -->
            </header>
            <!-- END Header -->

            <!-- Main Container -->
            <main id="main-container">
                @yield('content')
            </main>
            <!-- END Main Container -->
        </div>
        <!-- Include Bootstrap Datepicker -->
{{--        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" />--}}
{{--        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>--}}
        <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
        @yield('js_after')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

    </body>
</html>
