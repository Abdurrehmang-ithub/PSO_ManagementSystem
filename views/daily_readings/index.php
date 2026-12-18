<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-3">
    <div class="col-md-12">
        <div class="card rounded-0 border-0 shadow-sm">
            <div class="card-header bg-dark text-white rounded-0 fw-bold d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-gas-pump me-2"></i> Daily Nozzle Reading & Fuel Sales Register <br>
                    <small class="text-light fw-normal">PAF BASE RAFIQUI SHORKOT CANTT. | FY: <?php echo $_SESSION['company_name'] ?? '2024-2025'; ?> | <?php echo date('d-M-Y'); ?></small>
                </span>
                <div class="d-flex align-items-center">
                    <input type="month" id="monthFilter" class="form-control form-control-sm rounded-0 me-2" value="<?php echo date('Y-m'); ?>">
                    <button class="btn btn-sm btn-outline-light rounded-0 me-1" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
                    <button class="btn btn-sm btn-outline-danger rounded-0 me-1" onclick="alert('PDF Export')"><i class="fas fa-file-pdf"></i> PDF</button>
                    <button class="btn btn-sm btn-outline-success rounded-0" onclick="alert('Excel Export')"><i class="fas fa-file-excel"></i> Excel</button>
                </div>
            </div>
            <div class="card-body bg-light border-bottom p-2 d-flex flex-wrap justify-content-around" id="summaryPanel">
                <div class="text-center px-3 border-end">
                    <small class="text-muted fw-bold d-block">Total PMG Liters</small>
                    <h5 class="text-primary fw-bold mb-0" id="sumPmg">0.00</h5>
                </div>
                <div class="text-center px-3 border-end">
                    <small class="text-muted fw-bold d-block">Total HSD Liters</small>
                    <h5 class="text-danger fw-bold mb-0" id="sumHsd">0.00</h5>
                </div>
                <div class="text-center px-3 border-end">
                    <small class="text-muted fw-bold d-block">Overall Fuel Sold</small>
                    <h5 class="text-success fw-bold mb-0" id="sumFuel">0.00</h5>
                </div>
                <div class="text-center px-3 border-end">
                    <small class="text-muted fw-bold d-block">Total Revenue</small>
                    <h5 class="text-success fw-bold mb-0" id="sumRevenue">Rs 0.00</h5>
                </div>
                <div class="text-center px-3">
                    <small class="text-muted fw-bold d-block">Avg Sale / Nozzle</small>
                    <h5 class="text-dark fw-bold mb-0" id="sumAvg">0.00</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white rounded-0 fw-bold">
                <i class="fas fa-edit me-2"></i> Data Entry
            </div>
            <div class="card-body bg-light">
                <form id="dailyReadingForm">
                    <div class="row align-items-end mb-3">
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">Select Date</label>
                            <input type="date" id="reading_date" name="reading_date" class="form-control rounded-0" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="btnLoadPrev" class="btn btn-secondary w-100 rounded-0">Load Form</button>
                        </div>
                    </div>
                    
                    <div id="nozzleInputsContainer" class="d-none">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm mb-3">
                                <thead>
                                    <tr class="bg-dark text-white text-center" id="entryHeaderTop">
                                        <!-- Dynamically generated nozzle names -->
                                    </tr>
                                    <tr class="bg-light text-center" id="entryHeaderBottom">
                                        <!-- Prev | Today | Net -->
                                    </tr>
                                </thead>
                                <tbody id="entryTbody">
                                    <!-- Input fields -->
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary rounded-0 px-5 fw-bold" id="btn-save"><i class="fas fa-save"></i> Save Readings</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card rounded-0 border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white rounded-0 fw-bold">
                <i class="fas fa-table me-2"></i> Monthly Register
            </div>
            <div class="card-body p-0" style="overflow-x: auto;">
                <table class="table excel-table table-bordered mb-0" style="min-width: 1500px;" id="registerTable">
                    <thead>
                        <tr class="bg-dark text-white text-center" id="registerHeaderTop">
                            <th rowspan="2" style="vertical-align: middle; width: 100px;" class="sticky-col">Date</th>
                            <!-- Dynamic Nozzle Groups (colspan=3) -->
                        </tr>
                        <tr class="bg-dark text-white text-center" id="registerHeaderBottom">
                            <!-- Prev | Today | Net -->
                        </tr>
                    </thead>
                    <tbody id="registerTbody">
                        <!-- AJAX Content -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .sticky-col {
        position: sticky;
        left: 0;
        background-color: #212529 !important; /* Dark header */
        z-index: 2;
    }
    tbody .sticky-col {
        background-color: #f8f9fa !important; /* Light row */
        color: #000;
        border-right: 2px solid #dee2e6;
    }
    .excel-table td, .excel-table th {
        border-color: #a0a0a0;
        white-space: nowrap;
    }
    .col-group-divider {
        border-right: 2px solid #212529 !important;
    }
</style>

<script src="<?php echo BASE_URL; ?>/assets/js/daily_readings.js"></script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
