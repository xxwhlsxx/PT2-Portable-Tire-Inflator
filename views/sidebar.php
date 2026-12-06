
<div class="offcanvas-lg offcanvas-start text-white d-flex flex-column flex-shrink-0"
     tabindex="-1"
     id="mySidebar"
     aria-labelledby="sidebarLabel"
     data-bs-theme="dark"
     style="width:260px !important;
            background-color:#17191c !important;
            --bs-offcanvas-bg:#17191c;">

    <!-- Mobile Header -->
    <div class="offcanvas-header d-lg-none border-bottom border-secondary"
         style="background:#17191c;">

        <h5 class="offcanvas-title fw-bold" id="sidebarLabel">
            <i class="bi bi-tools me-2 text-warning"></i>
            Portable Tire Inflator
        </h5>

        <button type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas"
                aria-label="Close">
        </button>
    </div>

    <div class="offcanvas-body p-3 d-flex flex-column"
         style="background:#17191c !important; color:white;">

        <!-- Brand -->
        <a href="<?= BASE_URL ?>"
           class="d-flex align-items-center text-decoration-none text-white mb-4">

            <div class="rounded-3 p-2 me-3"
                 style="background:#f97316;">
                <i class="bi bi-tools fs-4 text-white"></i>
            </div>

            <div>
                <div class="fw-bold">TIRE INFLATOR</div>
                <small class="text-secondary">Management System</small>
            </div>
        </a>

        <hr class="border-secondary">

        <small class="text-secondary fw-bold mb-3">MAIN MENU</small>

        <!-- Navigation -->
        <ul class="nav nav-pills flex-column gap-2 mb-auto">

            <!-- Home -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>"
                   class="nav-link text-white">
                    <i class="bi bi-house-door me-3 text-warning"></i>
                    Home
                </a>
            </li>

            <!-- Dashboard -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>"
                   class="nav-link text-white">
                    <i class="bi bi-speedometer2 me-3 text-warning"></i>
                    Dashboard
                </a>
            </li>

            <!-- Products -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>productcontroller"
                   class="nav-link text-white">
                    <i class="bi bi-box-seam me-3 text-warning"></i>
                    Products
                </a>
            </li>

            <!-- Customers -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>customercontroller"
                   class="nav-link text-white">
                    <i class="bi bi-people me-3 text-warning"></i>
                    Customers
                </a>
            </li>

            <!-- Staffs -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>staffcontroller"
                   class="nav-link text-white">
                    <i class="bi bi-person-badge me-3 text-warning"></i>
                    Staffs
                </a>
            </li>

            <!-- Orders -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>ordercontroller"
                   class="nav-link text-white">
                    <i class="bi bi-cart-check me-3 text-warning"></i>
                    Orders
                </a>
            </li>

        </ul>

        <!-- Bottom Information -->
        <div class="rounded-3 p-3 mb-3"
             style="background:#25282d;">

            <div class="d-flex align-items-center mb-2">
                <i class="bi bi-speedometer2 text-warning me-2"></i>
                <small class="fw-bold text-white">
                    Drive with Confidence
                </small>
            </div>

            <small class="text-secondary">
                Your portable tire inflator business management platform.
            </small>
        </div>

        <hr class="border-secondary">

        <!-- User Profile -->
        <div class="d-flex align-items-center gap-3 py-2">

            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:42px;height:42px;background:#f97316;">
                <i class="bi bi-person-fill fs-4 text-white"></i>
            </div>

            <div class="flex-grow-1 overflow-hidden">
                

                <small class="text-secondary text-truncate d-block">
                    user@gmail.com
                </small>
            </div>

        </div>

        <hr class="border-secondary">

        <!-- Logout Button -->
        <a href="http://localhost/"
           class="btn btn-outline-warning w-100 text-start">
            <i class="bi bi-box-arrow-right me-2"></i>
            Logout
        </a>

    </div>
</div>
