
<?php
ob_start();
?>

<!-- Automotive Hero Section -->
<div class="card border-0 shadow-lg overflow-hidden mb-4"
     style="background: #17191c; border-radius: 16px;">

    <div class="row g-0 align-items-center">

        <div class="col-lg-7 p-4 p-lg-5 text-white">

            <span class="badge rounded-pill px-3 py-2 mb-3"
                  style="background:#f97316; color:white;">
                PORTABLE TIRE INFLATOR COLLECTION
            </span>

            <h1 class="fw-bold display-5 mb-3">
                Power Up Your
                <span style="color:#f97316;">Journey.</span>
            </h1>

            <p class="text-white-50 mb-4">
                Your central platform for managing portable tire
                inflators, product inventory, customers and sales
                transactions.
            </p>

            <a href="<?= BASE_URL ?>productcontroller/index"
               class="btn w-100 text-white mt-2"
               style="background:#f97316; border:0;">
                Explore Products
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>

        <div class="col-lg-5 text-center p-4">
            <img src="<?= BASE_URL ?>images/p1.jpg"
                 alt="Portable Tire Inflator"
                 class="img-fluid"
                 style="max-height:280px; object-fit:contain;"
                 onerror="this.style.display='none';">
        </div>

    </div>
</div>


<!-- Section Heading -->
<div class="d-flex justify-content-between align-items-center mb-3">

    <div>
        <h4 class="fw-bold mb-1">Business Operations</h4>
        <p class="text-muted mb-0">
            Manage your portable tire inflator business.
        </p>
    </div>

    <span class="badge rounded-pill text-dark px-3 py-2"
          style="background:#ffedd5;">
        <i class="bi bi-circle-fill me-1"
           style="color:#f97316; font-size:8px;"></i>
        Management Portal
    </span>

</div>


<!-- Management Cards -->
<div class="row g-3 mb-4">

    <!-- Products -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-3 d-inline-flex p-3 mb-3"
                     style="background:#fff1e6; color:#f97316;">
                    <i class="bi bi-box-seam fs-2"></i>
                </div>

                <h5 class="fw-bold">Product Inventory</h5>

                <p class="text-muted small">
                    Manage portable air compressors, tire inflators,
                    product brands, prices and stock quantities.
                </p>

                <a href="<?= BASE_URL ?>productcontroller/index"
                   class="btn btn-outline-warning w-100 mt-2">
                    Manage Inventory
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>


    <!-- Customers -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-3 d-inline-flex p-3 mb-3"
                     style="background:#e8f1ff; color:#2563eb;">
                    <i class="bi bi-people fs-2"></i>
                </div>

                <h5 class="fw-bold">Customer Records</h5>

                <p class="text-muted small">
                    Maintain customer profiles, contact details
                    and registration information.
                </p>

                <a href="<?= BASE_URL ?>customercontroller/index"
                   class="btn btn-outline-primary w-100 mt-2">
                    Manage Customers
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>


    <!-- Staff -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-3 d-inline-flex p-3 mb-3"
                     style="background:#e9f7ef; color:#198754;">
                    <i class="bi bi-person-badge fs-2"></i>
                </div>

                <h5 class="fw-bold">Staff Management</h5>

                <p class="text-muted small">
                    Organise employee information, phone numbers
                    and staff contact details.
                </p>

                <a href="<?= BASE_URL ?>staffcontroller/index"
                   class="btn btn-outline-success w-100 mt-2">
                    Manage Staffs
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>


    <!-- Orders -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-3 d-inline-flex p-3 mb-3"
                     style="background:#fff4df; color:#d97706;">
                    <i class="bi bi-cart-check fs-2"></i>
                </div>

                <h5 class="fw-bold">Customer Orders</h5>

                <p class="text-muted small">
                    Create and manage customer purchases,
                    order dates and assigned staff.
                </p>

                <a href="<?= BASE_URL ?>ordercontroller/index"
                   class="btn btn-outline-secondary w-100 mt-2">
                    Manage Orders
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>


    <!-- Invoices -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="rounded-3 d-inline-flex p-3 mb-3"
                     style="background:#e5f5f5; color:#0f766e;">
                    <i class="bi bi-file-earmark-text fs-2"></i>
                </div>

                <h5 class="fw-bold">Sales Invoices</h5>

                <p class="text-muted small">
                    Access order invoices, review purchase
                    information and print sales records.
                </p>

                <a href="<?= BASE_URL ?>ordercontroller/index"
                   class="btn btn-outline-dark w-100 mt-2">
                    View Invoices
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>

</div>


<!-- Automotive Information Section -->
<div class="card border-0 shadow-sm mb-3"
     style="background:#222529; border-radius:12px;">

    <div class="card-body p-4 text-white">

        <div class="row align-items-center">

            <div class="col-md-8">
                <h5 class="fw-bold mb-2">
                    <i class="bi bi-speedometer2 me-2"
                       style="color:#f97316;"></i>
                    Ready for Every Journey
                </h5>

                <p class="text-white-50 small mb-0">
                    Portable tire inflator products provide convenient
                    tyre inflation solutions for everyday driving,
                    road trips and emergency situations.
                </p>
            </div>

            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?= BASE_URL ?>productcontroller/index"
                   class="btn btn-sm text-white px-4"
                   style="background:#f97316;">
                    Browse Inventory
                </a>
            </div>

        </div>

    </div>
</div>


<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
