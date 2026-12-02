<?php
echo $this->extend('layout');
echo $this->section('content');
?>

<div class="container-fluid py-3">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="mb-1 fw-bold">
                <i class="fa fa-shopping-cart me-2"></i>
                Purchase Report
            </h4>

            <small class="text-muted">
                Purchase invoice and supplier-wise purchase summary
            </small>
        </div>

        <button type="button"
                class="btn btn-outline-secondary btn-sm"
                onclick="window.print()">
            <i class="fa fa-print me-1"></i>
            Print
        </button>

    </div>


    <!-- FILTER -->
    <div class="filter-card mb-4">

        <form method="get"
              action="<?= site_url('reports/purchase-report') ?>">

            <div class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        Date From
                    </label>

                    <input type="date"
                           name="startDate"
                           class="form-control"
                           value="<?= esc($startDate ?? '') ?>">
                </div>


                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        Date To
                    </label>

                    <input type="date"
                           name="endDate"
                           class="form-control"
                           value="<?= esc($endDate ?? '') ?>">
                </div>


                <div class="col-md-3">
                    <button type="submit"
                            class="btn btn-success w-100">

                        <i class="fa fa-search me-1"></i>
                        Search Report

                    </button>
                </div>


                <div class="col-md-3">
                    <a href="<?= site_url('reports/purchase-report') ?>"
                       class="btn btn-outline-secondary w-100">

                        <i class="fa fa-refresh me-1"></i>
                        Reset

                    </a>
                </div>

            </div>

        </form>

    </div>


    <?php

    /*
    |--------------------------------------------------------------------------
    | Summary Calculation
    |--------------------------------------------------------------------------
    */

    $totalInvoices = count($purchase_report ?? []);

    $totalMedicineLines = 0;
    $totalQuantity      = 0;
    $totalFreeQty       = 0;

    $totalGross         = 0;
    $totalDiscount      = 0;
    $totalVat           = 0;
    $totalNet           = 0;
    $totalPaid          = 0;
    $totalDue           = 0;


    foreach ($purchase_report ?? [] as $row) {

        $totalMedicineLines += (int) ($row['total_medicines'] ?? 0);

        $totalQuantity += (float) ($row['total_quantity'] ?? 0);

        $totalFreeQty += (float) ($row['total_free_qty'] ?? 0);

        $totalGross += (float) ($row['invoice_total'] ?? 0);

        $totalDiscount += (float) ($row['discount_amount_on_invoice_total'] ?? 0);

        $totalVat += (float) ($row['vat_amount_on_invoice_total'] ?? 0);

        $totalNet += (float) ($row['invoice_net_total'] ?? 0);

        $totalPaid += (float) ($row['paid_amount'] ?? 0);

        $totalDue += (float) ($row['due_amount'] ?? 0);
    }

    ?>


    <!-- SUMMARY CARDS -->
    <div class="row g-3 mb-4">

        <!-- Invoice -->
        <div class="col-xl-2 col-md-4 col-6">

            <div class="summary-card bg-primary">

                <div class="summary-title">
                    Total Invoices
                </div>

                <div class="summary-value">
                    <?= number_format($totalInvoices) ?>
                </div>

            </div>

        </div>


        <!-- Medicine -->
        <div class="col-xl-2 col-md-4 col-6">

            <div class="summary-card bg-success">

                <div class="summary-title">
                    Medicine Lines
                </div>

                <div class="summary-value">
                    <?= number_format($totalMedicineLines) ?>
                </div>

            </div>

        </div>


        <!-- Quantity -->
        <div class="col-xl-2 col-md-4 col-6">

            <div class="summary-card bg-info">

                <div class="summary-title">
                    Total Quantity
                </div>

                <div class="summary-value">
                    <?= number_format($totalQuantity, 2) ?>
                </div>

            </div>

        </div>


        <!-- Free -->
        <div class="col-xl-2 col-md-4 col-6">

            <div class="summary-card bg-warning text-dark">

                <div class="summary-title">
                    Free Quantity
                </div>

                <div class="summary-value">
                    <?= number_format($totalFreeQty, 2) ?>
                </div>

            </div>

        </div>


        <!-- Net -->
        <div class="col-xl-2 col-md-4 col-6">

            <div class="summary-card bg-dark">

                <div class="summary-title">
                    Net Purchase
                </div>

                <div class="summary-value">
                    ৳<?= number_format($totalNet, 2) ?>
                </div>

            </div>

        </div>


        <!-- Due -->
        <div class="col-xl-2 col-md-4 col-6">

            <div class="summary-card bg-danger">

                <div class="summary-title">
                    Supplier Due
                </div>

                <div class="summary-value">
                    ৳<?= number_format($totalDue, 2) ?>
                </div>

            </div>

        </div>

    </div>


    <!-- REPORT TABLE -->
    <div class="card report-card">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0 fw-bold">
                    Purchase Invoices
                </h5>

                <span class="badge bg-success">
                    <?= number_format($totalInvoices) ?> Invoice(s)
                </span>

            </div>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table id="purchaseTable"
                       class="table table-bordered table-hover align-middle w-100">

                    <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Date</th>

                            <th>Invoice No</th>

                            <th>Supplier</th>

                            <th>Payment</th>

                            <th>Items</th>

                            <th>Qty</th>

                            <th>Free</th>

                            <th>Gross</th>

                            <th>Discount</th>

                            <th>VAT</th>

                            <th>Net Total</th>

                            <th>Paid</th>

                            <th>Due</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php if (!empty($purchase_report)): ?>

                        <?php foreach ($purchase_report as $key => $row): ?>

                            <tr>

                                <!-- SL -->
                                <td>
                                    <?= $key + 1 ?>
                                </td>


                                <!-- DATE -->
                                <td data-order="<?= esc($row['purchase_date'] ?? '') ?>">

                                    <?php
                                    if (!empty($row['purchase_date'])) {
                                        echo date(
                                            'd-m-Y',
                                            strtotime($row['purchase_date'])
                                        );
                                    } else {
                                        echo '-';
                                    }
                                    ?>

                                </td>


                                <!-- INVOICE -->
                                <td>

                                    <span class="invoice-no">

                                        <?= esc($row['purchase_invoice'] ?? '-') ?>

                                    </span>

                                </td>


                                <!-- SUPPLIER -->
                                <td>

                                    <div class="fw-semibold">

                                        <?= esc($row['supplier_name'] ?? '-') ?>

                                    </div>

                                    <?php if (!empty($row['business_name'])): ?>

                                        <small class="text-muted">

                                            <?= esc($row['business_name']) ?>

                                        </small>

                                    <?php endif; ?>

                                </td>


                                <!-- PAYMENT -->
                                <td>

                                    <span class="badge bg-secondary badge-payment">

                                        <?= esc(
                                            strtoupper(
                                                $row['payment_type'] ?? '-'
                                            )
                                        ) ?>

                                    </span>

                                </td>


                                <!-- ITEMS -->
                                <td class="text-center">

                                    <?= number_format(
                                        $row['total_medicines'] ?? 0
                                    ) ?>

                                </td>


                                <!-- QTY -->
                                <td class="text-end">

                                    <?= number_format(
                                        $row['total_quantity'] ?? 0,
                                        2
                                    ) ?>

                                </td>


                                <!-- FREE -->
                                <td class="text-end">

                                    <?= number_format(
                                        $row['total_free_qty'] ?? 0,
                                        2
                                    ) ?>

                                </td>


                                <!-- GROSS -->
                                <td class="amount">

                                    ৳<?= number_format(
                                        $row['invoice_total'] ?? 0,
                                        2
                                    ) ?>

                                </td>


                                <!-- DISCOUNT -->
                                <td class="amount text-danger">

                                    ৳<?= number_format(
                                        $row['discount_amount_on_invoice_total'] ?? 0,
                                        2
                                    ) ?>

                                </td>


                                <!-- VAT -->
                                <td class="amount">

                                    ৳<?= number_format(
                                        $row['vat_amount_on_invoice_total'] ?? 0,
                                        2
                                    ) ?>

                                </td>


                                <!-- NET -->
                                <td class="amount fw-bold">

                                    ৳<?= number_format(
                                        $row['invoice_net_total'] ?? 0,
                                        2
                                    ) ?>

                                </td>


                                <!-- PAID -->
                                <td class="amount text-success">

                                    ৳<?= number_format(
                                        $row['paid_amount'] ?? 0,
                                        2
                                    ) ?>

                                </td>


                                <!-- DUE -->
                                <td class="amount text-danger fw-bold">

                                    ৳<?= number_format(
                                        $row['due_amount'] ?? 0,
                                        2
                                    ) ?>

                                </td>


                                <!-- ACTION -->
                                <td class="text-center">

                                    <button type="button"
                                            class="btn btn-sm btn-outline-success btn-view-purchase"
                                            data-purchase-id="<?= esc($row['purchase_id']) ?>"
                                            data-invoice="<?= esc($row['purchase_invoice']) ?>">

                                        <i class="fa fa-eye"></i>

                                        View

                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>


                    <!-- FOOTER -->
                    <tfoot class="table-light fw-bold">

                        <tr>

                            <td colspan="5" class="text-end">
                                TOTAL:
                            </td>

                            <td class="text-center">
                                <?= number_format($totalMedicineLines) ?>
                            </td>

                            <td class="text-end">
                                <?= number_format($totalQuantity, 2) ?>
                            </td>

                            <td class="text-end">
                                <?= number_format($totalFreeQty, 2) ?>
                            </td>

                            <td class="text-end">
                                ৳<?= number_format($totalGross, 2) ?>
                            </td>

                            <td class="text-end">
                                ৳<?= number_format($totalDiscount, 2) ?>
                            </td>

                            <td class="text-end">
                                ৳<?= number_format($totalVat, 2) ?>
                            </td>

                            <td class="text-end">
                                ৳<?= number_format($totalNet, 2) ?>
                            </td>

                            <td class="text-end text-success">
                                ৳<?= number_format($totalPaid, 2) ?>
                            </td>

                            <td class="text-end text-danger">
                                ৳<?= number_format($totalDue, 2) ?>
                            </td>

                            <td></td>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- ========================================================= -->
<!-- PURCHASE DETAILS MODAL -->
<!-- ========================================================= -->

<div class="modal fade"
     id="purchaseDetailsModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fa fa-file-invoice me-2"></i>

                    Purchase Details

                    <span id="modalInvoice"
                          class="ms-2"></span>

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>

            </div>


            <div class="modal-body">

                <div id="purchaseDetailsContent">

                    <div class="loading-details">

                        <div class="spinner-border text-success"></div>

                        <div class="mt-2">
                            Loading purchase details...
                        </div>

                    </div>

                </div>

            </div>


            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    Close

                </button>

            </div>

        </div>

    </div>

</div>


<?= $this->section('js') ?>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>


<script>

$(document).ready(function () {

    /*
    |--------------------------------------------------------------------------
    | DataTable
    |--------------------------------------------------------------------------
    */

    $('#purchaseTable').DataTable({

        pageLength: 25,

        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "All"]
        ],

        order: [
            [1, 'desc']
        ],

        columnDefs: [
            {
                orderable: false,
                targets: [0, 14]
            }
        ],

        language: {
            search: "Search Purchase:",
            lengthMenu: "Show _MENU_ records",
            info: "Showing _START_ to _END_ of _TOTAL_ purchases"
        }

    });


    /*
    |--------------------------------------------------------------------------
    | View Purchase Details
    |--------------------------------------------------------------------------
    */

    $(document).on('click', '.btn-view-purchase', function () {

        const purchaseId = $(this).data('purchase-id');

        const invoice = $(this).data('invoice');

        $('#modalInvoice').text(
            '(' + invoice + ')'
        );


        $('#purchaseDetailsContent').html(`

            <div class="loading-details">

                <div class="spinner-border text-success"></div>

                <div class="mt-2">
                    Loading purchase details...
                </div>

            </div>

        `);


        $('#purchaseDetailsModal').modal('show');


        $.ajax({

            url: "<?= site_url('reports/purchase-details') ?>",

            type: "GET",

            data: {
                purchase_id: purchaseId
            },

            dataType: "json",

            success: function (response) {

                if (
                    response.status === true &&
                    response.data &&
                    response.data.length > 0
                ) {

                    let html = `

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover detail-table">

                                <thead>

                                    <tr>

                                        <th>#</th>

                                        <th>Medicine</th>

                                        <th>SKU</th>

                                        <th>Expiry</th>

                                        <th>Pack Qty</th>

                                        <th>Box Qty</th>

                                        <th>Free Qty</th>

                                        <th>Purchase Price</th>

                                        <th>Discount</th>

                                        <th>VAT %</th>

                                        <th>VAT Amount</th>

                                        <th>Selling Price</th>

                                        <th>Line Total</th>

                                    </tr>

                                </thead>

                                <tbody>
                    `;


                    let total = 0;


                    $.each(response.data, function (index, row) {

                        total += parseFloat(
                            row.line_total || 0
                        );


                        html += `

                            <tr>

                                <td>
                                    ${index + 1}
                                </td>

                                <td>
                                    <strong>
                                        ${escapeHtml(row.product_name || '-')}
                                    </strong>

                                    <br>

                                    <small class="text-muted">
                                        ${escapeHtml(row.barcode || '')}
                                    </small>
                                </td>

                                <td>
                                    ${escapeHtml(row.sku || '-')}
                                </td>

                                <td>
                                    ${row.expiry_date || '-'}
                                </td>

                                <td class="text-end">
                                    ${formatNumber(row.quantity_per_pack)}
                                </td>

                                <td class="text-end">
                                    ${formatNumber(row.box_quantity)}
                                </td>

                                <td class="text-end text-success">
                                    ${formatNumber(row.free_qty)}
                                </td>

                                <td class="text-end">
                                    ৳${formatMoney(row.purchase_price)}
                                </td>

                                <td class="text-end text-danger">
                                    ৳${formatMoney(row.product_wise_discount_amount)}
                                </td>

                                <td class="text-end">
                                    ${formatNumber(row.tax_percentage)}%
                                </td>

                                <td class="text-end">
                                    ৳${formatMoney(row.product_wise_vat_amount)}
                                </td>

                                <td class="text-end">
                                    ৳${formatMoney(row.selling_unit_price)}
                                </td>

                                <td class="text-end fw-bold">
                                    ৳${formatMoney(row.line_total)}
                                </td>

                            </tr>

                        `;

                    });


                    html += `

                                </tbody>

                                <tfoot>

                                    <tr class="fw-bold">

                                        <td colspan="12"
                                            class="text-end">

                                            Total

                                        </td>

                                        <td class="text-end">

                                            ৳${formatMoney(total)}

                                        </td>

                                    </tr>

                                </tfoot>

                            </table>

                        </div>

                    `;


                    $('#purchaseDetailsContent').html(html);

                } else {

                    $('#purchaseDetailsContent').html(`

                        <div class="alert alert-warning">

                            <i class="fa fa-info-circle me-2"></i>

                            No purchase details found.

                        </div>

                    `);

                }

            },

            error: function (xhr) {

                console.log(xhr.responseText);

                $('#purchaseDetailsContent').html(`

                    <div class="alert alert-danger">

                        <i class="fa fa-exclamation-triangle me-2"></i>

                        Unable to load purchase details.

                    </div>

                `);

            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Number Formatter
    |--------------------------------------------------------------------------
    */

    function formatNumber(value) {

        let number = parseFloat(value || 0);

        return number.toLocaleString(
            'en-US',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Money Formatter
    |--------------------------------------------------------------------------
    */

    function formatMoney(value) {

        let number = parseFloat(value || 0);

        return number.toLocaleString(
            'en-US',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | HTML Escape
    |--------------------------------------------------------------------------
    */

    function escapeHtml(text) {

        return $('<div>')
            .text(text)
            .html();

    }

});

</script>

<?= $this->endSection() ?>