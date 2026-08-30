@php
$user = auth()->user();
$roleId = (int) ($user->role_id ?? 0);
@endphp

{{-- ================= SIDEBAR ================= --}}
<aside class="sidebar" id="sidebar">

    {{-- HEADER --}}
    <div class="sidebar-header">
        <div class="brand-box">
            <div class="brand-icon">
                <i class="fas fa-book-open-reader"></i>
            </div>
            <div class="brand-text">
                <h4>Library ERP</h4>
                <small>
                    @if($roleId === 1)
                    Super Admin Panel
                    @elseif($roleId === 2)
                    Admin Panel
                    @elseif($roleId === 3)
                    Student Panel
                    @else
                    User Panel
                    @endif
                </small>
            </div>
        </div>
    </div>

    {{-- MENU --}}
    <div class="sidebar-menu">

        {{-- ================= SUPER ADMIN ROLE (ID: 1) ================= --}}
        @if($roleId === 1)

        @if(view()->exists('partials.sidebar.superadmin'))
        @include('partials.sidebar.superadmin')
        @else
        <a href="{{ route('superadmin.dashboard') }}"
            class="side-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home me-2"></i>
            <span>Dashboard</span>
        </a>
        <a href="#" class="side-link">
            <i class="fas fa-building-columns me-2"></i>
            <span>Libraries</span>
        </a>
        <a href="#" class="side-link">
            <i class="fas fa-id-card me-2"></i>
            <span>Subscriptions</span>
        </a>
        @endif

        {{-- ================= LIBRARY ADMIN ROLE (ID: 2) ================= --}}
        @elseif($roleId === 2)

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
            class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie me-2"></i>
            <span>Dashboard</span>
        </a>


        {{-- ===================== FLOOR, ROOM & SEAT TYPE MANAGEMENT ===================== --}}
        <details class="menu-dropdown"
            {{ request()->routeIs('admin.floors.*') || request()->routeIs('admin.rooms.*') || request()->routeIs('admin.seat-types.*') ? 'open' : '' }}>

            <summary>
                <i class="fas fa-layer-group me-2"></i>
                <span>Floor & Rooms</span>
            </summary>

            {{-- Floors Link --}}
            <a href="{{ route('admin.floors.index') }}"
                class="menu-item {{ request()->routeIs('admin.floors.*') ? 'active' : '' }}">
                <i class="fas fa-building me-2"></i>
                <span>Floors</span>
            </a>

            {{-- Rooms Link (RoomController) --}}
            <a href="{{ route('admin.rooms.index') }}"
                class="menu-item {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}">
                <i class="fas fa-door-open me-2"></i>
                <span>Rooms</span>
            </a>

            {{-- Seat Types Link (SeatTypeController) --}}
            <a href="{{ route('admin.seat-types.index') }}"
                class="menu-item {{ request()->routeIs('admin.seat-types.*') ? 'active' : '' }}">
                <i class="fas fa-chair me-2"></i>
                <span>Seat Types</span>
            </a>

        </details>



        <a href="{{ route('admin.seats.index') }}"
            class="side-link {{ request()->routeIs('admin.seats.*') ? 'active' : '' }}">
            <i class="fas fa-chair me-2"></i>
            <span>Seats Management</span>
        </a>


        {{-- Students --}}
        <details class="menu-dropdown" {{ request()->routeIs('admin.students.*') ? 'open' : '' }}>
            <summary>
                <i class="fas fa-user-graduate me-2"></i>
                <span>Students</span>
            </summary>

            <a href="{{ route('admin.students.index') }}" class="menu-item">
                <i class="fas fa-user-graduate me-2 text-warning"></i>
                <span>All Students</span>
            </a>
<div class="list-group list-group-flush">
    <!-- Dashboard Link -->
    <a href="#" 
       class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
    </a>

    <!-- Students Links (Sub-menu / Group Match) -->
    <a href="#" 
       class="list-group-item list-group-item-action {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
        <i class="fas fa-user-graduate me-2"></i> Students
    </a>

    <!-- Seat Assignment Link -->
    <a href="#" 
       class="list-group-item list-group-item-action {{ request()->routeIs('admin.students.seat.*') ? 'active' : '' }}">
        <i class="fas fa-chair me-2"></i> Seat Assignments
    </a>

    <!-- Notifications Link -->
    <a href="#" 
       class="list-group-item list-group-item-action {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
        <i class="fas fa-bell me-2"></i> Notifications
    </a>
</div>
        </details>

        {{-- Attendance --}}
        <details class="menu-dropdown" {{ request()->routeIs('admin.attendance.*') ? 'open' : '' }}>
            <summary>
                <i class="fas fa-calendar-check me-2"></i>
                <span>Attendance</span>
            </summary>

            <a href="#" class="menu-item">
                <i class="fas fa-clipboard-user me-2"></i>
                <span>Take Attendance</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fas fa-file-alt me-2"></i>
                <span>Attendance Reports</span>
            </a>
        </details>

        {{-- Fees & Payments --}}
        {{-- Fees & Payments --}}
        <details class="menu-dropdown"
            {{ request()->routeIs('admin.fee-plans.*') || request()->routeIs('admin.fees.*') || request()->routeIs('admin.payments.*') ? 'open' : '' }}>
            <summary>
                <i class="fas fa-indian-rupee-sign me-2"></i>
                <span>Fee Collection</span>
            </summary>

            <!-- NEW: Fee Plans Link Added Here -->
            <a href="{{ route('admin.fee-plans.index') }}"
                class="menu-item {{ request()->routeIs('admin.fee-plans.*') ? 'active' : '' }}">
                <i class="fas fa-list-check me-2"></i>
                <span>Fee Plans</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fas fa-receipt me-2"></i>
                <span>Fee Summary</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fas fa-tags me-2"></i>
                <span>Fee Types</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fas fa-credit-card me-2"></i>
                <span>Transactions</span>
            </a>

        </details>

        {{-- Notification Center --}}
        <details class="menu-dropdown" {{ request()->routeIs('admin.notifications.*') ? 'open' : '' }}>
            <summary>
                <i class="fas fa-bell me-2 text-warning"></i>
                <span>Notifications</span>
            </summary>

            <a href="#" class="menu-item">
                <i class="fas fa-list me-2"></i>
                <span>All Notifications</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fas fa-paper-plane me-2"></i>
                <span>Send SMS/Notice</span>
            </a>
        </details>

        {{-- ================= STUDENT ROLE (ID: 3) ================= --}}
        @elseif($roleId === 3)

        @if(view()->exists('partials.sidebar.student'))
        @include('partials.sidebar.student')
        @else
        <a href="{{ route('student.dashboard') }}"
            class="side-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home me-2"></i>
            <span>My Dashboard</span>
        </a>
        @endif

        @endif

        <hr style="border-color: rgba(255,255,255,0.08); margin: 15px 0;">

        {{-- LOGOUT --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="side-link logout-btn w-100 border-0 bg-transparent text-start">
                <i class="fas fa-sign-out-alt text-danger me-2"></i>
                <span class="text-danger">Logout</span>
            </button>
        </form>

    </div>

</aside>

{{-- ================= OVERLAY ================= --}}
<div class="sidebar-overlay" id="overlay"></div>

{{-- ================= STYLES ================= --}}
<style>
body {
    overflow-x: hidden;
    background: #f8fafc;
}

.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 2000;
    overflow-y: auto;
    overflow-x: hidden;
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
    transition: all .3s ease;
}

.sidebar-header {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, .08);
}

.brand-box {
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.brand-text h4 {
    margin: 0;
    color: #fff;
    font-size: 16px;
    font-weight: 700;
}

.brand-text small {
    color: #94a3b8;
    font-size: 11px;
}

.sidebar-menu {
    padding: 14px;
    padding-bottom: 100px;
}

.side-link {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    margin-bottom: 4px;
    border-radius: 10px;
    text-decoration: none;
    color: #cbd5e1;
    font-size: 14px;
    font-weight: 500;
    transition: all .2s ease;
}

.side-link:hover {
    background: rgba(255, 255, 255, .08);
    color: #fff;
}

.side-link.active {
    background: #2563eb;
    color: #fff;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
}

.menu-dropdown {
    margin-bottom: 6px;
    border-radius: 10px;
}

.menu-dropdown summary {
    list-style: none;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    color: #cbd5e1;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    transition: .2s;
    position: relative;
    border-radius: 10px;
}

.menu-dropdown summary::-webkit-details-marker {
    display: none;
}

.menu-dropdown summary:hover {
    background: rgba(255, 255, 255, .08);
    color: #fff;
}

.menu-dropdown summary::after {
    content: "\f107";
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
    position: absolute;
    right: 14px;
    transition: .3s ease;
}

.menu-dropdown[open] summary::after {
    transform: rotate(180deg);
}

.menu-dropdown .menu-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 4px 0 4px 12px;
    padding: 10px 14px;
    border-radius: 8px;
    color: #94a3b8;
    text-decoration: none;
    font-size: 13px;
    transition: .2s;
}

.menu-dropdown .menu-item:hover {
    background: rgba(255, 255, 255, .06);
    color: #fff;
}

.menu-dropdown .menu-item.active {
    background: rgba(37, 99, 235, .2);
    color: #60a5fa;
    border-left: 3px solid #2563eb;
}

.sidebar-overlay {
    position: fixed;
    inset: 0;
    z-index: 1990;
    background: rgba(0, 0, 0, .5);
    opacity: 0;
    visibility: hidden;
    transition: .3s;
}

.sidebar-overlay.active {
    opacity: 1;
    visibility: visible;
}

@media(max-width:768px) {
    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.active {
        transform: translateX(0);
    }
}
</style>

{{-- ================= SCRIPT ================= --}}
<script>
document.addEventListener("DOMContentLoaded", function() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");
    const toggleBtn = document.getElementById("menuToggle");

    if (toggleBtn) {
        toggleBtn.addEventListener("click", function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle("active");
                overlay.classList.toggle("active");
            } else {
                sidebar.classList.toggle("collapsed");
            }
        });
    }

    overlay?.addEventListener("click", function() {
        sidebar.classList.remove("active");
        overlay.classList.remove("active");
    });

    document.querySelectorAll(".menu-dropdown").forEach(drop => {
        if (drop.querySelector(".menu-item.active")) {
            drop.setAttribute("open", true);
        }
    });
});
</script>