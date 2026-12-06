
<?php
ob_start();

$grandTotal = 0;
?>

<div class="card shadow border-0 mb-4">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">INVOICE</h2>
                <p class="text-muted mb-0">Portable Tire Inflator Admin</p>
            </div>

            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer me-1"></i> Print Invoice
            </button>
        </div>

        <hr>

        <h5 class="fw-bold">Order Information</h5>

        <p><strong>Invoice Number:</strong>
            #<?= htmlspecialchars($order['fld_order_num']) ?>
        </p>

        <p><strong>Order Date:</strong>
            <?= htmlspecialchars($order['fld_order_date']) ?>
        </p>

        <p><strong>Staff:</strong>
            <?= htmlspecialchars($order['fld_staff_name'] ?? 'N/A') ?>
        </p>

        <p><strong>Customer:</strong>
            <?= htmlspecialchars($order['fld_customer_name'] ?? 'N/A') ?>
        </p>

        <hr>

        <h5 class="fw-bold mb-3">Purchased Products</h5>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Product</th>
                        <th>Unit Price (RM)</th>
                        <th>Quantity</th>
                        <th>Total (RM)</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($details)): ?>
                        <?php $count = 1; ?>

                        <?php foreach ($details as $detail): ?>
                            <?php
                            $unitPrice = (float)$detail['fld_product_price'];
                            $quantity = (int)$detail['fld_order_detail_quantity'];
                            $lineTotal = $unitPrice * $quantity;
                            $grandTotal += $lineTotal;
                            ?>

                            <tr>
                                <td><?= $count++ ?></td>

                                <td>
                                    <?= htmlspecialchars($detail['fld_product_name'] ?? 'Unknown Product') ?>
                                </td>

                                <td>
                                    RM <?= number_format($unitPrice, 2) ?>
                                </td>

                                <td><?= $quantity ?></td>

                                <td>
                                    RM <?= number_format($lineTotal, 2) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                No products found for this order.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Grand Total</th>
                        <th>RM <?= number_format($grandTotal, 2) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="text-center mt-4">
            <p class="text-muted mb-0">
                Thank you for your purchase!
            </p>
        </div>

        <div class="mt-4">
            <a href="<?= BASE_URL ?>orderdetailcontroller/index/<?= urlencode((string)$order['fld_order_num']) ?>"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Order Details
            </a>
        </div>

    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
