
<?php
ob_start();

$products = $products ?? [];
$isEditing = isset($aproduct) && is_array($aproduct);

$brands = ['VoltX', 'AirMoto', 'TurboPress', 'DrivePulse', 'RoadGuard'];
$conditions = ['New', 'Used', 'Refurbished'];

$selectedBrand = $aproduct['fld_product_brand'] ?? '';
$selectedCondition = $aproduct['fld_product_condition'] ?? '';
?>

<!-- Page Heading -->
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">
            Manage and track all your portable tire inflators
        </p>
    </div>
</div>

<!-- Product Form -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?= $isEditing ? 'Edit Product' : 'Product Form' ?>
                </h5>

                <small class="text-muted">
                    <?= $isEditing
                        ? 'Update the details of the selected portable tire inflator'
                        : 'Fill in the details of a portable tire inflator' ?>
                </small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>

            <?php if (isset($aproduct)): ?>
                <input type="hidden" name="original_product_num"
                    value="<?= htmlspecialchars($aproduct['fld_product_num']) ?>">
            <?php endif; ?>

            <div class="row g-3">

                <!-- Product ID -->
                <div class="col-md-3">
                    <label for="product_num" class="form-label">
                        Product ID <span class="text-danger">*</span>
                    </label>

                    <input name="product_num" id="product_num"
                        type="text" class="form-control"
                        placeholder="Enter Product ID"
                        value="<?= htmlspecialchars($aproduct['fld_product_num'] ?? '') ?>"
                        required>
                </div>

                <!-- Product Name -->
                <div class="col-md-3">
                    <label for="product_name" class="form-label">
                        Product Name <span class="text-danger">*</span>
                    </label>

                    <input name="product_name" id="product_name"
                        type="text" class="form-control"
                        placeholder="Enter Product Name"
                        value="<?= htmlspecialchars($aproduct['fld_product_name'] ?? '') ?>"
                        required>
                </div>

                <!-- Price -->
                <div class="col-md-3">
                    <label for="product_price" class="form-label">
                        Price (RM) <span class="text-danger">*</span>
                    </label>

                    <input name="product_price" id="product_price"
                        type="number" class="form-control"
                        placeholder="Enter Price"
                        value="<?= htmlspecialchars($aproduct['fld_product_price'] ?? '') ?>"
                        required min="0" step="0.01">
                </div>

                <!-- Brand -->
                <div class="col-md-3">
                    <label for="product_brand" class="form-label">
                        Brand <span class="text-danger">*</span>
                    </label>

                    <select name="product_brand" id="product_brand"
                        class="form-select" required>

                        <option value="">Select Brand</option>

                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= htmlspecialchars($brand) ?>"
                                <?= $selectedBrand === $brand ? 'selected' : '' ?>>
                                <?= htmlspecialchars($brand) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- Condition -->
                <div class="col-md-3">
                    <label for="product_condition" class="form-label">
                        Condition <span class="text-danger">*</span>
                    </label>

                    <select name="product_condition" id="product_condition"
                        class="form-select" required>

                        <option value="">Select Condition</option>

                        <?php foreach ($conditions as $condition): ?>
                            <option value="<?= htmlspecialchars($condition) ?>"
                                <?= $selectedCondition === $condition ? 'selected' : '' ?>>
                                <?= htmlspecialchars($condition) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- Manufacturing Year -->
                <div class="col-md-3">
                    <label for="product_year" class="form-label">
                        Manufacturing Year <span class="text-danger">*</span>
                    </label>

                    <input name="product_year" id="product_year"
                        type="number" class="form-control"
                        placeholder="Enter Year"
                        value="<?= htmlspecialchars($aproduct['fld_product_year'] ?? '') ?>"
                        required min="2000" max="2099">
                </div>

                <!-- Quantity -->
                <div class="col-md-3">
                    <label for="product_quantity" class="form-label">
                        Quantity <span class="text-danger">*</span>
                    </label>

                    <input name="product_quantity" id="product_quantity"
                        type="number" class="form-control"
                        placeholder="Enter Quantity"
                        value="<?= htmlspecialchars($aproduct['fld_product_quantity'] ?? '') ?>"
                        required min="0">
                </div>

                <!-- Product Image -->
                <div class="col-md-3">
                    <label for="product_image" class="form-label">
                        Image
                    </label>

                    <input name="product_image" id="product_image"
                        type="text" class="form-control"
                        placeholder="Enter image filename"
                        value="<?= htmlspecialchars($aproduct['fld_product_image'] ?? '') ?>">
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" name="<?= isset($aproduct) ? 'update' : 'create' ?>"
                    class="btn btn-primary">

                    <i class="bi bi-save me-1"></i>
                    <?= isset($aproduct) ? 'Update' : 'Create' ?>

                </button>

                <?php if (isset($aproduct)): ?>

                    <a href="<?= BASE_URL ?>productcontroller/index"
                        class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>
                        Cancel
                    </a>

                <?php else: ?>

                    <button type="reset" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Clear
                    </button>

                <?php endif; ?>
            </div>

        </form>
    </div>
</div>

<!-- Product List -->
<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>

                <small class="text-muted">
                    View and manage all portable tire inflators in inventory
                </small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">
                    Total: <?= count($products) ?> items
                </span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price (RM)</th>
                        <th>Brand</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($products)): ?>

                        <?php foreach ($products as $product): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($product['fld_product_num']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['fld_product_name']) ?>
                                </td>

                                <td>
                                    RM <?= number_format((float)$product['fld_product_price'], 2) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['fld_product_brand']) ?>
                                </td>

                                <td>

                                    <!-- Edit Button -->
                                    <a href="<?= BASE_URL ?>productcontroller/edit/<?= urlencode($product['fld_product_num']) ?>"
                                        class="btn btn-sm btn-warning"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <!-- Image Button -->
                                    <a href="<?= BASE_URL ?>images/<?= htmlspecialchars($product['fld_product_image'] ?? '') ?>"
                                        target="_blank"
                                        class="btn btn-sm btn-info text-white"
                                        title="View Image">
                                        <i class="bi bi-image"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="<?= BASE_URL ?>productcontroller/delete/<?= urlencode($product['fld_product_num']) ?>"
                                        class="btn btn-sm btn-danger"
                                        title="Delete"
                                        onclick="return confirm('Are you sure to delete?');">
                                        <i class="bi bi-trash"></i>
                                    </a>

                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                No products found in the database.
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
