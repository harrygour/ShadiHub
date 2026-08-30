<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'ShaadiHub')
    </title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Auth CSS -->

    <link rel="stylesheet"
          href="{{ asset('assets/css/auth.css') }}">

    @stack('styles')

</head>

<body>

<div class="auth-wrapper">

    <div class="container-fluid">

        <div class="row g-0 min-vh-100">

            {{-- LEFT PANEL --}}

            <div class="col-lg-6 d-none d-lg-flex">

                <div class="left-panel">

                    <div class="overlay"></div>

                    <div class="content">

                        <img
                            src="{{ asset('assets/images/logo/logo.png') }}"
                            class="logo"
                            alt="ShaadiHub">

                        <h1>

                            ShaadiHub

                        </h1>

                        <h4>

                            AI Powered Wedding & Event Booking Platform

                        </h4>

                        <p>

                            Find trusted vendors, compare prices,
                            plan your event and manage bookings
                            from one place.

                        </p>

                        <div class="feature-list">

                            <div>

                                <i class="fa-solid fa-circle-check"></i>

                                Verified Vendors

                            </div>

                            <div>

                                <i class="fa-solid fa-circle-check"></i>

                                Secure Booking

                            </div>

                            <div>

                                <i class="fa-solid fa-circle-check"></i>

                                AI Recommendation

                            </div>

                            <div>

                                <i class="fa-solid fa-circle-check"></i>

                                Budget Planner

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- RIGHT PANEL --}}

            <div class="col-lg-6">

                <div class="right-panel">

                    @yield('content')

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('assets/js/auth.js') }}"></script>

@stack('scripts')

</body>

</html>