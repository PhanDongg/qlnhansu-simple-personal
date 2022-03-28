@extends('layouts.backend')

@section('content')
    <div class="hero">
        <div class="hero-inner text-center">
            <div class="bg-white">
                <div class="content content-full overflow-hidden">
                    <div class="py-4">
                        <!-- Error Header -->
                        <h1 class="display-1 font-w600 text-flat">403</h1>
                        <h2 class="h4 font-w400 text-muted mb-5">Bạn không có quyền truy cập vào trang này...</h2>
                        <!-- END Error Header -->
                    </div>
                </div>
            </div>
            <div class="content content-full text-muted">
                <!-- Error Footer -->
                <a class="link-fx" href="{{route('employee.index')}}">Go Back to Dashboard</a>
                <!-- END Error Footer -->
            </div>
        </div>
    </div>
@endsection
