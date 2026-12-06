
<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Orders</h2>
        <p class="text-muted mb-0">Manage and track customer orders for tire inflators</p>
    </div>
</div>

<!-- Order Form -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-cart-plus text-primary me-2"></i>
                    Order Form
                </h5>
                <small class="text-muted">Fill in the order details</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>ordercontroller/<?= isset($aorder) ? 'update' : 'save' ?>"
              method="post" class="needs-validation" novalidate>

            <?php if (isset($aorder)): ?>
                <input type="hidden" name="order_num"
                    value="<?= htmlspecialchars($aorder['fld_order_num']) ?>">
            <?php endif; ?>

            <div class="row g-3">

                <!-- Order Date -->
                <div class="col-md-4">
                    <label for="order_date" class="form-label">
                        Order Date <span class="text-danger">*</span>
                    </label>

                    <input name="order_date" id="order_date" type="date"
                        class="form-control"
                        value="<?= isset($aorder) ? htmlspecialchars($aorder['fld_order_date']) : date('Y-m-d') ?>"
                        required>
                </div>

                <!-- Staff Dropdown -->
                <div class="col-md-4">
                    <label for="staff_num" class="form-label">
                        Staff <span class="text-danger">*</span>
                    </label>

                    <select name="staff_num" id="staff_num"
                        class="form-control" required>

                        <option value="">Select Staff</option>

                        <?php foreach ($staffs as $staff): ?>
                            <option value="<?= htmlspecialchars($staff['fld_staff_num']) ?>"
                                <?= (isset($aorder) && $aorder['fld_staff_num'] == $staff['fld_staff_num']) ? 'selected' : '' ?>>

                                <?= htmlspecialchars($staff['fld_staff_num'] . ' - ' . $staff['fld_staff_name']) ?>

                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- Customer Dropdown -->
                <div class="col-md-4">
                    <label for="customer_num" class="form-label">
                        Customer <span class="text-danger">*</span>
                    </label>

                    <select name="customer_num" id="customer_num"
                        class="form-control" required>

                        <option value="">Select Customer</option>

                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= htmlspecialchars($customer['fld_customer_num']) ?>"
                                <?= (isset($aorder) && $aorder['fld_customer_num'] == $customer['fld_customer_num']) ? 'selected' : '' ?>>

                                <?= htmlspecialchars($customer['fld_customer_num'] . ' - ' . $customer['fld_customer_name']) ?>

                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" name="create" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    <?= isset($aorder) ? 'Update Order' : 'Create Order' ?>
                </button>

                <a href="<?= BASE_URL ?>ordercontroller/index"
                    class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Clear
                </a>
            </div>

        </form>
    </div>
</div>

<!-- Order List -->
<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Order List
                </h5>
                <small class="text-muted">View and manage orders</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">
                    Total: <?= isset($orders) ? count($orders) : 0 ?> items
                </span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Order Date</th>
                        <th>Staff</th>
                        <th>Customer</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($orders)): ?>

                        <?php foreach ($orders as $order): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($order['fld_order_num']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($order['fld_order_date']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($order['fld_staff_num'] . ' - ' . ($order['fld_staff_name'] ?? '')) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($order['fld_customer_num'] . ' - ' . ($order['fld_customer_name'] ?? '')) ?>
                                </td>

                                <td>
                                    <!-- Order Details Button -->
                                    <a href="<?= BASE_URL ?>orderdetailcontroller/index/<?= urlencode($order['fld_order_num']) ?>"
                                        class="btn btn-sm btn-info"
                                        title="View Order Details">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- Invoice Button -->
                                    <a href="<?= BASE_URL ?>ordercontroller/invoice/<?= urlencode($order['fld_order_num']) ?>"
                                        class="btn btn-sm btn-success"
                                        title="View Invoice">
                                        <i class="bi bi-receipt"></i>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="<?= BASE_URL ?>ordercontroller/edit/<?= urlencode($order['fld_order_num']) ?>"
                                        class="btn btn-sm btn-warning"
                                        title="Edit order">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="<?= BASE_URL ?>ordercontroller/delete/<?= urlencode($order['fld_order_num']) ?>"
                                        class="btn btn-sm btn-danger"
                                        title="Delete order"
                                        onclick="return confirm('Are you sure you want to delete this order and its details?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No orders found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
