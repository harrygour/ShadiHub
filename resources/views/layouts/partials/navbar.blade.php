<nav class="navbar navbar-light bg-white shadow-sm px-3 fixed-top">

    <!-- ================= LEFT ================= -->
    <div class="d-flex align-items-center gap-2">

        <!-- MENU TOGGLE -->
        <button id="menuToggle"
                class="btn btn-outline-secondary btn-sm">

            ☰

        </button>

        <!-- LOGO -->
        <h6 class="mb-0 text-primary fw-bold">

            SmartSchoolERP

        </h6>

    </div>

    <!-- ================= RIGHT ================= -->
    <div class="d-flex align-items-center gap-3">

        <!-- HELP -->
        <a href="#"
           class="text-decoration-none d-none d-sm-inline text-dark">

            🆘 Help

        </a>

        <!-- ================= NOTIFICATION ================= -->

        @php

            $role = auth()->user()->role;

            $notificationUrl = match($role){

                'teacher' => url('/teacher/notifications/latest'),

                'student' => url('/student/notifications/latest'),

                'parent'  => url('/parent/notifications/latest'),

                'admin'   => url('/admin/notifications/latest'),

                default   => url('/notifications/latest')

            };

            $viewAllUrl = match($role){

                'teacher' => url('/teacher/notifications'),

                'student' => url('/student/notifications'),

                'parent'  => url('/parent/notifications'),

                'admin'   => url('/admin/notifications'),

                default   => url('/notifications')

            };

        @endphp

        <div class="position-relative">

            <!-- BELL BUTTON -->
            <button id="notificationBtn"
                    class="btn btn-light btn-sm position-relative border rounded-circle">

                🔔

            </button>

            <!-- COUNT -->
            <span id="notificationCount"
                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                0

            </span>

            <!-- DROPDOWN -->
            <div id="notificationDropdown"
                 class="card border-0 shadow-lg position-absolute end-0 mt-2 notification-dropdown">

                <!-- HEADER -->
                <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">

                    <span>

                        Notifications

                    </span>

                    <small class="text-muted">

                        {{ ucfirst($role) }}

                    </small>

                </div>

                <!-- LIST -->
                <div id="notificationList"
                     class="notification-list">

                    <div class="text-center p-4 text-muted">

                        Loading...

                    </div>

                </div>

                <!-- FOOTER -->
                <div class="card-footer bg-white text-center">

                    <a href="{{ $viewAllUrl }}"
                       class="text-decoration-none fw-semibold">

                        View All

                    </a>

                </div>

            </div>

        </div>

        <!-- ================= PROFILE ================= -->

        <div class="d-flex align-items-center gap-2">

            <!-- AVATAR -->
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                 style="width:35px;height:35px;">

                {{ strtoupper(substr(auth()->user()->name,0,2)) }}

            </div>

            <!-- NAME -->
            <span class="d-none d-md-inline fw-semibold">

                {{ auth()->user()->name }}

            </span>

        </div>

        <!-- ================= LOGOUT ================= -->

        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                    class="btn btn-danger btn-sm rounded-circle">

                🚪

            </button>

        </form>

    </div>

</nav>


<!-- ================= SPACING FIX ================= -->

<style>

.main-content{

    margin-top:75px;
}

/* ================= NOTIFICATION DROPDOWN ================= */

.notification-dropdown{

    width:350px;

    display:none;

    z-index:9999;

    border-radius:18px;

    overflow:hidden;

    top:45px;
}

/* ================= LIST ================= */

.notification-list{

    max-height:420px;

    overflow-y:auto;

    background:#f8fafc;
}

/* ================= ITEM ================= */

.notification-item{

    padding:14px;

    border-bottom:1px solid #e5e7eb;

    transition:0.3s;

    background:#fff;
}

.notification-item:hover{

    background:#f1f5f9;
}

/* ================= TITLE ================= */

.notification-title{

    font-size:14px;

    font-weight:700;

    color:#111827;

    margin-bottom:4px;
}

/* ================= MESSAGE ================= */

.notification-message{

    font-size:13px;

    color:#6b7280;

    line-height:1.5;
}

/* ================= TIME ================= */

.notification-time{

    font-size:11px;

    color:#9ca3af;

    margin-top:5px;
}

/* ================= MOBILE ================= */

@media(max-width:768px){

    .notification-dropdown{

        width:300px;

        right:-80px !important;
    }
}

</style>


<!-- ================= SCRIPT ================= -->

<script>

document.addEventListener("DOMContentLoaded", function(){

    const btn =
        document.getElementById("notificationBtn");

    const dropdown =
        document.getElementById("notificationDropdown");

    const countEl =
        document.getElementById("notificationCount");

    const listEl =
        document.getElementById("notificationList");

    /* ================= TOGGLE ================= */

    if(btn){

        btn.addEventListener("click", function(e){

            e.stopPropagation();

            dropdown.style.display =
                dropdown.style.display === "block"
                ? "none"
                : "block";

        });

    }

    document.addEventListener("click", function(){

        dropdown.style.display = "none";

    });

    dropdown.addEventListener("click", function(e){

        e.stopPropagation();

    });

    /* ================= LOAD NOTIFICATIONS ================= */

    function loadNotifications(){

        fetch("{{ $notificationUrl }}", {

            method: 'GET',

            headers: {

                'Accept': 'application/json',

                'X-Requested-With': 'XMLHttpRequest'

            }

        })

        .then(response => {

            if(!response.ok){

                throw new Error(
                    'HTTP error ' + response.status
                );

            }

            return response.json();

        })

        .then(data => {

            countEl.innerText =
                data.count ?? 0;

            let html = '';

            if(
                !data.notifications ||
                data.notifications.length === 0
            ){

                html = `

                    <div class="text-center p-4 text-muted">

                        No notifications found

                    </div>

                `;

            } else {

                data.notifications.forEach(n => {

                    html += `

                        <div class="notification-item">

                            <div class="notification-title">

                                ${n.title ?? 'Notification'}

                            </div>

                            <div class="notification-message">

                                ${n.message ?? ''}

                            </div>

                            <div class="notification-time">

                                ${n.created_at ?? ''}

                            </div>

                        </div>

                    `;

                });

            }

            listEl.innerHTML = html;

        })

        .catch(error => {

            console.error(
                'Notification Error:',
                error
            );

            listEl.innerHTML = `

                <div class="text-center p-4 text-danger">

                    Failed to load notifications

                </div>

            `;

        });

    }

    /* ================= FIRST LOAD ================= */

    loadNotifications();

    /* ================= AUTO REFRESH ================= */

    setInterval(loadNotifications, 5000);

});

</script>