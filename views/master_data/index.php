<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success rounded-0"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger rounded-0"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<!-- Tabs for Master Data -->
<ul class="nav nav-tabs mb-4" id="masterDataTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active rounded-0 fw-bold" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">Products (Fuel)</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-0 fw-bold" id="nozzles-tab" data-bs-toggle="tab" data-bs-target="#nozzles" type="button" role="tab">Nozzles</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-0 fw-bold" id="customers-tab" data-bs-toggle="tab" data-bs-target="#customers" type="button" role="tab">Customers</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-0 fw-bold" id="vendors-tab" data-bs-toggle="tab" data-bs-target="#vendors" type="button" role="tab">Vendors</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-0 fw-bold" id="banks-tab" data-bs-toggle="tab" data-bs-target="#banks" type="button" role="tab">Banks</button>
    </li>
</ul>

<div class="tab-content" id="masterDataTabsContent">
    
    <!-- PRODUCTS TAB -->
    <div class="tab-pane fade show active" id="products" role="tabpanel">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">Add New Product</div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>/master_data/store" method="POST" class="row g-3">
                    <input type="hidden" name="type" value="product">
                    <div class="col-md-4">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="name" required placeholder="e.g. Super Petrol">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category" required>
                            <option value="Fuel">Fuel</option>
                            <option value="Lubricant">Lubricant</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Current Rate (Rs)</label>
                        <input type="number" step="0.01" class="form-control" name="rate" required>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Save</button>
                    </div>
                </form>
            </div>
        </div>
        
        <table class="table excel-table">
            <thead><tr><th>ID</th><th>Product Name</th><th>Category</th><th>Current Rate (Rs)</th><th class="text-center">Action</th></tr></thead>
            <tbody>
                <?php foreach($products as $p): ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td><?php echo htmlspecialchars($p['name']); ?></td>
                    <td><?php echo htmlspecialchars($p['category']); ?></td>
                    <td class="fw-bold"><?php echo number_format($p['current_rate'], 2); ?></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary" onclick="editProduct(<?php echo $p['id']; ?>, '<?php echo addslashes($p['name']); ?>', '<?php echo addslashes($p['category']); ?>', <?php echo $p['current_rate']; ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteData('product', <?php echo $p['id']; ?>)"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- NOZZLES TAB -->
    <div class="tab-pane fade" id="nozzles" role="tabpanel">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">Add New Nozzle</div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>/master_data/store" method="POST" class="row g-3">
                    <input type="hidden" name="type" value="nozzle">
                    <div class="col-md-4">
                        <label class="form-label">Nozzle Name</label>
                        <input type="text" class="form-control" name="name" required placeholder="e.g. PMG Nozzle 1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Linked Product</label>
                        <select class="form-select" name="product_id" required>
                            <?php foreach($products as $p): if($p['category'] == 'Fuel'): ?>
                                <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                            <?php endif; endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Current Meter Reading</label>
                        <input type="number" step="0.01" class="form-control" name="reading" required>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table excel-table">
            <thead><tr><th>ID</th><th>Nozzle Name</th><th>Product</th><th>Current Reading</th><th class="text-center">Action</th></tr></thead>
            <tbody>
                <?php foreach($nozzles as $n): ?>
                <tr>
                    <td><?php echo $n['id']; ?></td>
                    <td><?php echo htmlspecialchars($n['name']); ?></td>
                    <td><?php echo htmlspecialchars($n['product_name']); ?></td>
                    <td class="fw-bold"><?php echo number_format($n['current_reading'], 2); ?></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary" onclick="editNozzle(<?php echo $n['id']; ?>, '<?php echo addslashes($n['name']); ?>', <?php echo $n['product_id']; ?>, <?php echo $n['current_reading']; ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteData('nozzle', <?php echo $n['id']; ?>)"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- CUSTOMERS TAB -->
    <div class="tab-pane fade" id="customers" role="tabpanel">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">Add New Customer</div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>/master_data/store" method="POST" class="row g-3">
                    <input type="hidden" name="type" value="customer">
                    <div class="col-md-4">
                        <label class="form-label">Customer Name / Company</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact Info</label>
                        <input type="text" class="form-control" name="contact">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Opening Balance (Rs)</label>
                        <input type="number" step="0.01" class="form-control" name="balance" value="0.00" required>
                        <small class="text-muted">Positive if they owe you.</small>
                    </div>
                    <div class="col-md-1 d-flex align-items-center">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table excel-table">
            <thead><tr><th>ID</th><th>Customer Name</th><th>Contact</th><th>Current Balance</th><th class="text-center">Action</th></tr></thead>
            <tbody>
                <?php foreach($customers as $c): ?>
                <tr>
                    <td><?php echo $c['id']; ?></td>
                    <td><?php echo htmlspecialchars($c['name']); ?></td>
                    <td><?php echo htmlspecialchars($c['contact']); ?></td>
                    <td class="fw-bold text-danger"><?php echo number_format($c['current_balance'], 2); ?></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary" onclick="editCustomer(<?php echo $c['id']; ?>, '<?php echo addslashes($c['name']); ?>', '<?php echo addslashes($c['contact']); ?>', <?php echo $c['current_balance']; ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteData('customer', <?php echo $c['id']; ?>)"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- VENDORS TAB -->
    <div class="tab-pane fade" id="vendors" role="tabpanel">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">Add New Vendor / Supplier</div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>/master_data/store" method="POST" class="row g-3">
                    <input type="hidden" name="type" value="vendor">
                    <div class="col-md-4">
                        <label class="form-label">Vendor Name / Company</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact Info</label>
                        <input type="text" class="form-control" name="contact">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Opening Balance (Rs)</label>
                        <input type="number" step="0.01" class="form-control" name="balance" value="0.00" required>
                        <small class="text-muted">Positive if you owe them.</small>
                    </div>
                    <div class="col-md-1 d-flex align-items-center">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table excel-table">
            <thead><tr><th>ID</th><th>Vendor Name</th><th>Contact</th><th>Current Balance</th><th class="text-center">Action</th></tr></thead>
            <tbody>
                <?php foreach($vendors as $v): ?>
                <tr>
                    <td><?php echo $v['id']; ?></td>
                    <td><?php echo htmlspecialchars($v['name']); ?></td>
                    <td><?php echo htmlspecialchars($v['contact']); ?></td>
                    <td class="fw-bold text-danger"><?php echo number_format($v['current_balance'], 2); ?></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary" onclick="editVendor(<?php echo $v['id']; ?>, '<?php echo addslashes($v['name']); ?>', '<?php echo addslashes($v['contact']); ?>', <?php echo $v['current_balance']; ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteData('vendor', <?php echo $v['id']; ?>)"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- BANKS TAB -->
    <div class="tab-pane fade" id="banks" role="tabpanel">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">Add New Bank Account</div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>/master_data/store" method="POST" class="row g-3">
                    <input type="hidden" name="type" value="bank">
                    <div class="col-md-4">
                        <label class="form-label">Bank Name</label>
                        <input type="text" class="form-control" name="name" required placeholder="e.g. HBL, Meezan">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Account Number</label>
                        <input type="text" class="form-control" name="account_number" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Opening Balance (Rs)</label>
                        <input type="number" step="0.01" class="form-control" name="balance" value="0.00" required>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table excel-table">
            <thead><tr><th>ID</th><th>Bank Name</th><th>Account No.</th><th>Current Balance</th><th class="text-center">Action</th></tr></thead>
            <tbody>
                <?php foreach($banks as $b): ?>
                <tr>
                    <td><?php echo $b['id']; ?></td>
                    <td><?php echo htmlspecialchars($b['name']); ?></td>
                    <td><?php echo htmlspecialchars($b['account_number']); ?></td>
                    <td class="fw-bold text-success"><?php echo number_format($b['current_balance'], 2); ?></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary" onclick="editBank(<?php echo $b['id']; ?>, '<?php echo addslashes($b['name']); ?>', '<?php echo addslashes($b['account_number']); ?>', <?php echo $b['current_balance']; ?>)"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteData('bank', <?php echo $b['id']; ?>)"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-0">
            <div class="modal-header bg-dark text-white rounded-0">
                <h5 class="modal-title" id="editModalTitle">Edit Record</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="<?php echo BASE_URL; ?>/master_data/update" method="POST" id="editForm">
                    <input type="hidden" name="edit_type" id="edit_type">
                    <input type="hidden" name="edit_id" id="edit_id">
                    
                    <div id="dynamicEditFields"></div>
                    
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary w-100">Update Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" action="<?php echo BASE_URL; ?>/master_data/delete" method="POST" style="display:none;">
    <input type="hidden" name="type" id="del_type">
    <input type="hidden" name="id" id="del_id">
</form>

<script>
function deleteData(type, id) {
    if (confirm("Are you sure you want to delete this record? This action cannot be undone and may fail if it is linked to other transactions.")) {
        document.getElementById('del_type').value = type;
        document.getElementById('del_id').value = id;
        document.getElementById('deleteForm').submit();
    }
}

function openEditModal(title, htmlContent) {
    document.getElementById('editModalTitle').textContent = title;
    document.getElementById('dynamicEditFields').innerHTML = htmlContent;
    var myModal = new bootstrap.Modal(document.getElementById('editModal'));
    myModal.show();
}

function editProduct(id, name, category, rate) {
    document.getElementById('edit_type').value = 'product';
    document.getElementById('edit_id').value = id;
    
    let html = `
        <div class="mb-3">
            <label>Product Name</label>
            <input type="text" class="form-control" name="edit_name" value="${name}" required>
        </div>
        <div class="mb-3">
            <label>Category</label>
            <select class="form-select" name="edit_category" required>
                <option value="Fuel" ${category === 'Fuel' ? 'selected' : ''}>Fuel</option>
                <option value="Lubricant" ${category === 'Lubricant' ? 'selected' : ''}>Lubricant</option>
                <option value="Other" ${category === 'Other' ? 'selected' : ''}>Other</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Current Rate (Rs)</label>
            <input type="number" step="0.01" class="form-control" name="edit_rate" value="${rate}" required>
        </div>
    `;
    openEditModal('Edit Product', html);
}

function editNozzle(id, name, productId, reading) {
    document.getElementById('edit_type').value = 'nozzle';
    document.getElementById('edit_id').value = id;
    
    let productsHtml = `<?php foreach($products as $p): if($p['category'] == 'Fuel'): ?>
                            <option value="<?php echo $p['id']; ?>"><?php echo addslashes($p['name']); ?></option>
                        <?php endif; endforeach; ?>`;
                        
    let html = `
        <div class="mb-3">
            <label>Nozzle Name</label>
            <input type="text" class="form-control" name="edit_name" value="${name}" required>
        </div>
        <div class="mb-3">
            <label>Linked Product</label>
            <select class="form-select" name="edit_product_id" id="edit_product_id" required>
                ${productsHtml}
            </select>
        </div>
        <div class="mb-3">
            <label>Current Reading</label>
            <input type="number" step="0.01" class="form-control" name="edit_reading" value="${reading}" required>
        </div>
    `;
    openEditModal('Edit Nozzle', html);
    // Timeout to let HTML render then set value
    setTimeout(() => { document.getElementById('edit_product_id').value = productId; }, 100);
}

function editCustomer(id, name, contact, balance) {
    document.getElementById('edit_type').value = 'customer';
    document.getElementById('edit_id').value = id;
    
    let html = `
        <div class="mb-3">
            <label>Customer Name</label>
            <input type="text" class="form-control" name="edit_name" value="${name}" required>
        </div>
        <div class="mb-3">
            <label>Contact Info</label>
            <input type="text" class="form-control" name="edit_contact" value="${contact}">
        </div>
        <div class="mb-3">
            <label>Current Balance (Rs)</label>
            <input type="number" step="0.01" class="form-control" name="edit_balance" value="${balance}" required>
        </div>
    `;
    openEditModal('Edit Customer', html);
}

function editVendor(id, name, contact, balance) {
    document.getElementById('edit_type').value = 'vendor';
    document.getElementById('edit_id').value = id;
    
    let html = `
        <div class="mb-3">
            <label>Vendor Name</label>
            <input type="text" class="form-control" name="edit_name" value="${name}" required>
        </div>
        <div class="mb-3">
            <label>Contact Info</label>
            <input type="text" class="form-control" name="edit_contact" value="${contact}">
        </div>
        <div class="mb-3">
            <label>Current Balance (Rs)</label>
            <input type="number" step="0.01" class="form-control" name="edit_balance" value="${balance}" required>
        </div>
    `;
    openEditModal('Edit Vendor', html);
}

function editBank(id, name, acc, balance) {
    document.getElementById('edit_type').value = 'bank';
    document.getElementById('edit_id').value = id;
    
    let html = `
        <div class="mb-3">
            <label>Bank Name</label>
            <input type="text" class="form-control" name="edit_name" value="${name}" required>
        </div>
        <div class="mb-3">
            <label>Account Number</label>
            <input type="text" class="form-control" name="edit_account_number" value="${acc}" required>
        </div>
        <div class="mb-3">
            <label>Current Balance (Rs)</label>
            <input type="number" step="0.01" class="form-control" name="edit_balance" value="${balance}" required>
        </div>
    `;
    openEditModal('Edit Bank', html);
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
