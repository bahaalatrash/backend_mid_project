<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <!-- تضمين مكتبة Bootstrap CSS للتأكد من عمل الستايلات إذا لم تكن موجودة بالـ Layout الرئيسي -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="py-5 container">

           <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{ __("You're logged in!") }}

                </div>

            </div>

        </div>

    </div>
        <!-- شبكة الكاردات (Cards Grid) -->
        <div class="row g-4">

            <!-- 1. Centers Card -->
            <div class="col-md-3 col-sm-6">
                <a href="{{ route('centers.index') }}" class="text-decoration-none">
                    <div class="card text-white bg-primary shadow-sm h-100 border-0 rounded-4 transition-card">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title text-uppercase fs-6 fw-bold mb-0">Centers</h5>
                                <i class="bi bi-building fs-3"></i>
                            </div>
                            <div class="my-3 text-center">
                                <span class="display-5 fw-bold">{{ $counts['centers'] }}</span>
                            </div>
                            <small class="text-white-50 text-end">إدارة المراكز &larr;</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- 2. Spaces Card -->
            <div class="col-md-3 col-sm-6">
                <a href="{{ route('spaces.index') }}" class="text-decoration-none">
                    <div class="card text-white bg-success shadow-sm h-100 border-0 rounded-4 transition-card">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title text-uppercase fs-6 fw-bold mb-0">Spaces</h5>
                                <i class="bi bi-grid fs-3"></i>
                            </div>
                            <div class="my-3 text-center">
                                <span class="display-5 fw-bold">{{ $counts['spaces'] }}</span>
                            </div>
                            <small class="text-white-50 text-end">إدارة المساحات &larr;</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- 3. Employees Card -->
            <div class="col-md-3 col-sm-6">
                <a href="{{ route('employees.index') }}" class="text-decoration-none">
                    <div class="card text-white bg-info shadow-sm h-100 border-0 rounded-4 transition-card">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title text-uppercase fs-6 fw-bold mb-0">Employees</h5>
                                <i class="bi bi-people fs-3"></i>
                            </div>
                            <div class="my-3 text-center">
                                <span class="display-5 fw-bold">{{ $counts['employees'] }}</span>
                            </div>
                            <small class="text-white-50 text-end">إدارة الموظفين &larr;</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- 4. Customers Card -->
            <div class="col-md-3 col-sm-6">
                <a href="{{ route('customers.index') }}" class="text-decoration-none">
                    <div class="card text-white bg-secondary shadow-sm h-100 border-0 rounded-4 transition-card">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title text-uppercase fs-6 fw-bold mb-0">Customers</h5>
                                <i class="bi bi-person-badge fs-3"></i>
                            </div>
                            <div class="my-3 text-center">
                                <span class="display-5 fw-bold">{{ $counts['customers'] }}</span>
                            </div>
                            <small class="text-white-50 text-end">إدارة العملاء &larr;</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- 5. Pending Bookings Card -->
            <div class="col-md-3 col-sm-6">
                <a href="{{ route('bookings.index') }}" class="text-decoration-none">
                    <div class="card text-dark bg-warning shadow-sm h-100 border-0 rounded-4 transition-card">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title text-uppercase fs-6 fw-bold mb-0">Pending Bookings</h5>
                                <i class="bi bi-hourglass-split fs-3"></i>
                            </div>
                            <div class="my-3 text-center">
                                <span class="display-5 fw-bold">{{ $counts['pending_bookings'] }}</span>
                            </div>
                            <small class="text-dark-50 text-end">طلبات قيد الانتظار &larr;</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- 6. Confirmed Bookings Card -->
            <div class="col-md-3 col-sm-6">
                <a href="{{ route('bookings.index') }}" class="text-decoration-none">
                    <div class="card text-white bg-primary shadow-sm h-100 border-0 rounded-4 transition-card" style="background-color: #0d6efd !important;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title text-uppercase fs-6 fw-bold mb-0">Confirmed Bookings</h5>
                                <i class="bi bi-check-circle fs-3"></i>
                            </div>
                            <div class="my-3 text-center">
                                <span class="display-5 fw-bold">{{ $counts['confirmed_bookings'] }}</span>
                            </div>
                            <small class="text-white-50 text-end">الحجوزات المؤكدة &larr;</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- 7. Rejected Bookings Card -->
            <div class="col-md-3 col-sm-6">
                <a href="{{ route('bookings.index') }}" class="text-decoration-none">
                    <div class="card text-white bg-danger shadow-sm h-100 border-0 rounded-4 transition-card">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title text-uppercase fs-6 fw-bold mb-0">Rejected Bookings</h5>
                                <i class="bi bi-x-circle fs-3"></i>
                            </div>
                            <div class="my-3 text-center">
                                <span class="display-5 fw-bold">{{ $counts['rejected_bookings'] }}</span>
                            </div>
                            <small class="text-white-50 text-end">الحجوزات المرفوضة &larr;</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- 8. Canceled Bookings Card -->
            <div class="col-md-3 col-sm-6">
                <a href="{{ route('bookings.index') }}" class="text-decoration-none">
                    <div class="card text-white bg-secondary shadow-sm h-100 border-0 rounded-4 transition-card" style="background-color: #495057 !important;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title text-uppercase fs-6 fw-bold mb-0">Canceled Bookings</h5>
                                <i class="bi bi-slash-circle fs-3"></i>
                            </div>
                            <div class="my-3 text-center">
                                <span class="display-5 fw-bold">{{ $counts['canceled_bookings'] }}</span>
                            </div>
                            <small class="text-white-50 text-end">الحجوزات الملغاة &larr;</small>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <!-- تأثير إضافي خفيف عند تمرير الفأرة فوق الكارد -->
    <style>
        .transition-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .transition-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.3) !important;
        }
    </style>
</x-app-layout>
