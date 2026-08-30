<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
    {{ config('app.name') }}
    @hasSection('title')
        | @yield('title')
    @endif
</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

{{-- ================= SELECT2 CSS ================= --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
      rel="stylesheet" />

{{-- ================= SELECT2 CSS ================= --}}
<style>

/* ================= SELECT2 DESIGN ================= */

.select2-container .select2-selection--single{
    height:45px !important;
    border-radius:10px !important;
    border:1px solid #d1d5db !important;
    padding-top:7px !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow{
    height:45px !important;
}

.select2-dropdown{
    border-radius:10px !important;
    overflow:hidden;
}

.select2-search__field{
    border-radius:8px !important;
    padding:8px !important;
}

</style>



    <style>
        body {
            margin: 0;
            background: #f5f7fb;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, #0f172a, #1e293b);
            z-index: 1000;
            transition: .3s;

            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar.collapsed {
            width: 70px;
        }

        /* ===== MAIN ===== */
        .main-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
            transition: .3s;
        }

        /* ===== NAVBAR ===== */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            height: 65px;
            background: #fff;
            z-index: 1100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            border-bottom: 1px solid #eee;
            transition: .3s;
        }

        /* ===== CONTENT ===== */
        .main-content {
            padding: 20px;
            margin-top: 65px;
        }

        /* ===== COLLAPSE ===== */
        .sidebar.collapsed~.main-wrapper {
            margin-left: 70px;
            width: calc(100% - 70px);
        }

        .sidebar.collapsed~.main-wrapper .top-navbar {
            left: 70px;
        }

        /* ===== OVERLAY ===== */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .4);
            display: none;
            z-index: 999;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* ===== MENU SPACE ===== */
        .sidebar-menu {
            padding-bottom: 80px;
        }

        /* ===== MOBILE ===== */
        @media(max-width:768px) {

            .sidebar {
                left: -260px;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }

            .sidebar.active {
                left: 0;
            }

            .main-wrapper {
                margin-left: 0 !important;
                width: 100%;
            }

            .top-navbar {
                left: 0 !important;
            }
        }

        /* ===== FULL HEIGHT FIX ===== */
        html,
        body {
            height: 100%;
            margin: 0;
        }

        /* ===== MAIN LAYOUT ===== */
        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* ===== MAIN WRAPPER ===== */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            margin-left: 260px;
        }

        /* ===== CONTENT EXPAND ===== */
        .main-content {
            flex: 1;
            padding: 20px;
            margin-top: 65px;
        }

        /* ===== FOOTER STICKY ===== */
        .footer {
            margin-top: auto;
            /* 🔥 MAGIC LINE */
        }

        @media (max-width: 768px) {

            .sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                width: 85%;
                /* 🔥 FULL WIDTH MOBILE */
                max-width: 300px;
                height: 100vh;
                z-index: 2000;
                /* 🔥 ABOVE ALL */
                overflow-y: auto;
                transition: 0.3s ease;
            }

            .sidebar.active {
                left: 0;
            }

        }

        .main-content {
            margin-top: 70px;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #0f172a;
            transition: 0.3s;
            z-index: 1050;

            /* 🔥 MOBILE FIX */
            transform: translateX(0);
        }

        /* MOBILE */
        @media (max-width: 768px) {

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }
        }

        .sidebar-overlay{
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    display: none;
    z-index: 1040;
}

.sidebar-overlay.show{
    display: block;
}
    </style>



</head>

<body>

    <div class="layout">

        <div class="app-layout">

            <!-- SIDEBAR -->
            @include('layouts.partials.sidebar')

            <!-- MAIN -->
            <div class="main-wrapper">
                <div id="overlay" class="sidebar-overlay"></div>
                <!-- NAVBAR -->
                @include('layouts.partials.navbar')

                <!-- CONTENT -->
                <div class="main-content">
                    @yield('content')
                </div>

                <!-- FOOTER -->
                @include('layouts.partials.footer')

            </div>

        </div>

        <!-- JS -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- 🔥 MAIN FIX SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function(){

    const toggleBtn = document.getElementById("menuToggle");
    const sidebar   = document.getElementById("sidebar");
    const overlay   = document.getElementById("overlay");

    if(toggleBtn && sidebar){

        toggleBtn.addEventListener("click", function(){

            // MOBILE
            if(window.innerWidth <= 768){
                sidebar.classList.toggle("show");

                if(overlay){
                    overlay.classList.toggle("show");
                }

                // body scroll lock
                document.body.style.overflow =
                    sidebar.classList.contains("show") ? "hidden" : "auto";
            }
            else{
                // DESKTOP collapse
                sidebar.classList.toggle("collapsed");
            }

        });
    }

    if(overlay){
        overlay.addEventListener("click", function(){
            sidebar.classList.remove("show");
            overlay.classList.remove("show");
            document.body.style.overflow = "auto";
        });
    }

});
</script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {

                const toggleBtn = document.getElementById("menuToggle");
                const sidebar = document.getElementById("sidebar");
                const overlay = document.getElementById("overlay");

                if (toggleBtn) {

                    toggleBtn.addEventListener("click", function() {

                        if (window.innerWidth <= 768) {

                            // MOBILE MODE
                            sidebar.classList.toggle("active");
                            overlay.classList.toggle("active");

                            // BODY LOCK
                            document.body.style.overflow =
                                sidebar.classList.contains("active") ? "hidden" : "auto";

                        } else {

                            // DESKTOP MODE
                            sidebar.classList.toggle("collapsed");

                        }

                    });

                }

                // OVERLAY CLICK CLOSE
                if (overlay) {
                    overlay.addEventListener("click", function() {
                        sidebar.classList.remove("active");
                        overlay.classList.remove("active");
                        document.body.style.overflow = "auto";
                    });
                }

            });
        </script>

        @stack('scripts')

</body>

</html>