
// ==========================================================
// PRODUCT MANAGEMENT - JAVASCRIPT
// File: assets/js/new-product-add.js
// ==========================================================


// ==========================================================
// 1. MODAL CLOSE BUTTON FIX
// ==========================================================

$(document).on(
    'click',
    '.modal .btn-secondary[data-dismiss="modal"], .modal .close',
    function () {

        $(this).closest('.modal').modal('hide');

    }
);


// ==========================================================
// 2. DOCUMENT READY
// ==========================================================

$(document).ready(function () {

    // ======================================================
    // SELECT2 - PRODUCT FORM
    // ======================================================

    function initProductSelect2() {

        const productModal = $('#AddNewProduct');

        const selectFields = [
            {
                id: '#product_category',
                placeholder: 'Select Category'
            },
            {
                id: '#product_brand',
                placeholder: 'Select Brand'
            },
            {
                id: '#product_group',
                placeholder: 'Select Generic Name'
            },
            {
                id: '#strength',
                placeholder: 'Select Strength'
            },
            {
                id: '#product_unit',
                placeholder: 'Select Unit'
            }
        ];

        selectFields.forEach(function (field) {

            const element = $(field.id);

            if (
                element.length &&
                !element.hasClass('select2-hidden-accessible')
            ) {

                element.select2({
                    width: '100%',
                    placeholder: field.placeholder,
                    allowClear: true,
                    dropdownParent: productModal
                });

            }

        });

    }

    initProductSelect2();


    // Select2 focus fix for Bootstrap modal
    if ($.fn.modal) {

        $.fn.modal.Constructor.prototype.enforceFocus = function () {};

    }


    // ======================================================
    // 3. PRODUCT FINAL PRICE CALCULATION
    // ======================================================

    function getTaxPercent() {

        return parseFloat(
            $('#tax_id option:selected').data('percent')
        ) || 0;

    }


    function calculatePrice(fromSales = false) {

        let basePrice = parseFloat($('#base_price').val()) || 0;

        let margin = parseFloat($('#profit_margin').val()) || 0;

        let taxPercent = getTaxPercent();

        let taxType = $('#tax_type').val();

        let purchasePrice = 0;

        let salesPrice = parseFloat($('#sales_price').val()) || 0;


        // Purchase price calculation
        if (taxType === 'with_tax') {

            purchasePrice = basePrice;

        } else {

            purchasePrice = basePrice + (basePrice * taxPercent / 100);

        }


        // Calculate margin from sales price
        if (fromSales) {

            if (purchasePrice > 0) {

                margin = ((salesPrice - purchasePrice) / purchasePrice) * 100;

            } else {

                margin = 0;

            }

            $('#profit_margin').val(margin.toFixed(2));

        }

        // Calculate sales price from margin
        else {

            salesPrice = purchasePrice * (1 + margin / 100);

            $('#sales_price').val(salesPrice.toFixed(2));

        }


        $('#purchase_price').val(purchasePrice.toFixed(2));

    }


    $('#base_price, #profit_margin').on('input', function () {

        calculatePrice(false);

    });


    $('#sales_price').on('input', function () {

        calculatePrice(true);

    });


    $('#tax_type, #tax_id').on('change', function () {

        calculatePrice(false);

    });


    // ======================================================
    // 4. DATATABLE
    // ======================================================

    if ($('#sampleTable').length && !$.fn.DataTable.isDataTable('#sampleTable')) {

        $('#sampleTable').DataTable({

            responsive: true,

            autoWidth: false,

            pageLength: 25

        });

    }


    // ======================================================
    // 5. TAX PERCENTAGE
    // ======================================================

    $('#tax_id').on('change', function () {

        let taxPercentage = $(this)
            .find(':selected')
            .data('percent');

        $('#tax_percentage').val(taxPercentage);

    });


    // ======================================================
    // 6. PRODUCT ADD AJAX SUBMIT
    // ======================================================

    let allowSubmit = true;


    $('#NewProductAdd_Form').on('submit', function (event) {

        event.preventDefault();

        if (!allowSubmit) {
            return;
        }

        const form = $(this);

        const parentModal = form.closest('.modal');

        const postData = new FormData(this);

        allowSubmit = false;


        $.ajax({

            type: form.attr('method'),

            url: form.attr('action'),

            data: postData,

            processData: false,

            contentType: false,

            cache: false

        })

        .done(function (data) {

            data = String(data).trim();

            if (data === '1') {

                parentModal.modal('hide');

                location.reload();

            }

            else if (data === '2') {

                alert('Barcode already exists.');

                allowSubmit = true;

            }

            else if (data === '3') {

                alert('SKU already exists.');

                allowSubmit = true;

            }

            else {

                alert('Product could not be saved. Please check your information.');

                allowSubmit = true;

            }

        })

        .fail(function (xhr) {

            console.log(xhr.responseText);

            alert('Something went wrong. Please try again.');

            allowSubmit = true;

        });

    });


    // ======================================================
    // 7. PRODUCT EDIT AJAX SUBMIT
    // ======================================================

    $('#ProductEdit_submit_form').on('submit', function (event) {

        event.preventDefault();

        if (!allowSubmit) {
            return;
        }

        const form = $(this);

        const parentModal = form.closest('.modal');

        const postData = new FormData(this);

        allowSubmit = false;


        $.ajax({

            type: form.attr('method'),

            url: form.attr('action'),

            data: postData,

            processData: false,

            contentType: false

        })

        .done(function (data) {

            data = String(data).trim();

            allowSubmit = true;

            if (data === '1') {

                parentModal.modal('hide');

                location.reload();

            }

            else {

                alert('Failed to update product.');

            }

        })

        .fail(function (xhr) {

            allowSubmit = true;

            console.log(xhr.responseText);

            alert('Something went wrong. Please try again.');

        });

    });


    // ======================================================
    // 8. EDIT PRODUCT MODAL
    // ======================================================

    $('.btn-edit').on('click', function (event) {

        event.preventDefault();

        const button = $(this);

        const productId = button.data('product_id');

        const productName = button.data('product_name');

        const productCategory = button.data('product_category');

        const productBrand = button.data('product_brand');

        const productGroup = button.data('product_group');

        const productUnit = button.data('product_unit');

        const alertQuantity = button.data('alert_quantity');

        const barcode = button.data('barcode');


        $('#product_id').val(productId);

        $('#product_name').val(productName);

        // Select category
        $('#EditProductModal select[name="product_category"]')
            .val(productCategory)
            .trigger('change');

        // Select brand
        $('#EditProductModal select[name="product_brand"]')
            .val(productBrand)
            .trigger('change');

        // Select group
        $('#EditProductModal select[name="product_group"]')
            .val(productGroup)
            .trigger('change');

        // Select unit
        $('#EditProductModal select[name="product_unit"]')
            .val(productUnit)
            .trigger('change');

        $('#barcode').val(barcode);

        $('#alert_quantity').val(alertQuantity);


        $('#EditProductModal').modal('show');

    });


    // ======================================================
    // 9. DELETE PRODUCT MODAL
    // ======================================================

    $('.btn-delete').on('click', function (event) {

        event.preventDefault();

        const deleteId = $(this).data('delete_id');

        $('#delete_id').val(deleteId);

        $('#DeleteProductModal').modal('show');

    });


    // ======================================================
    // 10. DATE PICKER
    // ======================================================

    if ($.fn.datepicker) {

        $('.datePicker').datepicker({

            format: 'dd/mm/yyyy',

            autoclose: true,

            todayHighlight: true

        });

    }


    // ======================================================
    // 11. DYNAMIC CATEGORY ADD
    // ======================================================

    $('#btnAddCategory').on('click', function () {

        $('#AddNewProduct').modal('hide');

        setTimeout(function () {

            Swal.fire({

                title: 'Add Product Category',

                input: 'text',

                inputPlaceholder: 'Enter Category Name',

                allowOutsideClick: false,

                showCancelButton: true,

                confirmButtonText: 'Save',

                inputValidator: function (value) {

                    if (!value || !value.trim()) {

                        return 'Please enter Category Name';

                    }

                }

            }).then(function (result) {

                $('#AddNewProduct').modal('show');

                if (!result.isConfirmed) {
                    return;
                }


                $.ajax({

                    url: window.APP_URLS.categoryCreate,

                    type: 'POST',

                    dataType: 'json',

                    data: {

                        category_name: result.value.trim()

                    },

                    success: function (response) {

                        if (response.status) {

                            const option = new Option(
                                response.name,
                                response.id,
                                true,
                                true
                            );

                            $('#product_category')
                                .append(option)
                                .trigger('change');


                            Swal.fire({

                                icon: 'success',

                                title: 'Category Added',

                                timer: 1200,

                                showConfirmButton: false

                            });

                        }

                        else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Failed',

                                text: response.message || 'Unable to add Category'

                            });

                        }

                    },

                    error: function (xhr) {

                        console.log(xhr.responseText);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text: 'Unable to add Category'

                        });

                    }

                });

            });

        }, 300);

    });


    // ======================================================
    // 12. DYNAMIC BRAND ADD
    // ======================================================

    $('#btnAddBrand').on('click', function () {

        $('#AddNewProduct').modal('hide');

        setTimeout(function () {

            Swal.fire({

                title: 'Add Brand',

                html: `
                    <div style="text-align:left">

                        <label for="swal_brand">
                            Brand Name
                        </label>

                        <input
                            id="swal_brand"
                            type="text"
                            class="form-control"
                            placeholder="Enter Brand Name"
                            autocomplete="off">

                    </div>
                `,

                width: '500px',

                showCancelButton: true,

                confirmButtonText: 'Save',

                cancelButtonText: 'Cancel',

                confirmButtonColor: '#0d6efd',

                focusConfirm: false,

                allowOutsideClick: false,


                didOpen: function () {

                    $('#swal_brand').focus();

                    $('#swal_brand').on('keydown', function (event) {

                        if (event.key === 'Enter') {

                            event.preventDefault();

                            Swal.clickConfirm();

                        }

                    });

                },


                preConfirm: function () {

                    const brand = $('#swal_brand').val().trim();

                    if (!brand) {

                        Swal.showValidationMessage('Please enter Brand Name');

                        return false;

                    }

                    return {

                        brand: brand

                    };

                }

            }).then(function (result) {

                $('#AddNewProduct').modal('show');

                if (!result.isConfirmed) {
                    return;
                }


                $.ajax({

                    url: window.APP_URLS.brandCreate,

                    type: 'POST',

                    dataType: 'json',

                    data: {

                        product_brand_name: result.value.brand

                    },

                    success: function (response) {

                        if (response.status) {

                            const option = new Option(
                                response.name,
                                response.id,
                                true,
                                true
                            );

                            $('#product_brand')
                                .append(option)
                                .trigger('change');


                            Swal.fire({

                                icon: 'success',

                                title: 'Brand Added Successfully',

                                timer: 1200,

                                showConfirmButton: false

                            });

                        }

                        else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Failed',

                                text: response.message || 'Unable to add Brand'

                            });

                        }

                    },

                    error: function (xhr) {

                        console.log(xhr.responseText);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text: 'Unable to add Brand'

                        });

                    }

                });

            });

        }, 300);

    });


    // ======================================================
    // 13. DYNAMIC GROUP / GENERIC ADD
    // ======================================================

    $('#btnAddGroup').on('click', function () {

        $('#AddNewProduct').modal('hide');

        setTimeout(function () {

            Swal.fire({

                title: 'Add Product Group / Generic',

                input: 'text',

                inputPlaceholder: 'Enter Generic Name',

                allowOutsideClick: false,

                showCancelButton: true,

                confirmButtonText: 'Save',

                inputValidator: function (value) {

                    if (!value || !value.trim()) {

                        return 'Please enter Generic Name';

                    }

                }

            }).then(function (result) {

                $('#AddNewProduct').modal('show');

                if (!result.isConfirmed) {
                    return;
                }


                $.ajax({

                    url: window.APP_URLS.groupCreate,

                    type: 'POST',

                    dataType: 'json',

                    data: {

                        group_name: result.value.trim()

                    },

                    success: function (response) {

                        if (response.status) {

                            const option = new Option(
                                response.name,
                                response.id,
                                true,
                                true
                            );

                            $('#product_group')
                                .append(option)
                                .trigger('change');


                            Swal.fire({

                                icon: 'success',

                                title: 'Group / Generic Added',

                                timer: 1200,

                                showConfirmButton: false

                            });

                        }

                        else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Failed',

                                text: response.message || 'Unable to add Group'

                            });

                        }

                    },

                    error: function (xhr) {

                        console.log(xhr.responseText);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text: 'Unable to add Group'

                        });

                    }

                });

            });

        }, 300);

    });


    // ======================================================
    // 14. DYNAMIC PRODUCT UNIT ADD
    // ======================================================

    $('#btnAddUnit').on('click', function () {

        $('#AddNewProduct').modal('hide');

        setTimeout(function () {

            Swal.fire({

                title: 'Add Product Unit',

                input: 'text',

                inputPlaceholder: 'Enter Unit Name',

                allowOutsideClick: false,

                showCancelButton: true,

                confirmButtonText: 'Save',

                inputValidator: function (value) {

                    if (!value || !value.trim()) {

                        return 'Please enter Unit Name';

                    }

                }

            }).then(function (result) {

                $('#AddNewProduct').modal('show');

                if (!result.isConfirmed) {
                    return;
                }


                $.ajax({

                    url: window.APP_URLS.unitCreate,

                    type: 'POST',

                    dataType: 'json',

                    data: {

                        product_unit: result.value.trim()

                    },

                    success: function (response) {

                        if (response.status) {

                            const option = new Option(
                                response.name,
                                response.id,
                                true,
                                true
                            );

                            $('#product_unit')
                                .append(option)
                                .trigger('change');


                            Swal.fire({

                                icon: 'success',

                                title: 'Product Unit Added',

                                timer: 1200,

                                showConfirmButton: false

                            });

                        }

                        else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Failed',

                                text: response.message || 'Unable to add Unit'

                            });

                        }

                    },

                    error: function (xhr) {

                        console.log(xhr.responseText);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text: 'Unable to add Unit'

                        });

                    }

                });

            });

        }, 300);

    });


    // ======================================================
    // 15. DYNAMIC PRODUCT STRENGTH ADD
    // ======================================================

    $('#btnAddStrength').on('click', function () {

        $('#AddNewProduct').modal('hide');

        setTimeout(function () {

            Swal.fire({

                title: 'Add Product Strength',

                input: 'text',

                inputPlaceholder: 'Enter Strength (e.g. 500 mg)',

                allowOutsideClick: false,

                showCancelButton: true,

                confirmButtonText: 'Save',

                inputValidator: function (value) {

                    if (!value || !value.trim()) {

                        return 'Please enter Strength';

                    }

                }

            }).then(function (result) {

                $('#AddNewProduct').modal('show');

                if (!result.isConfirmed) {
                    return;
                }


                $.ajax({

                    url: window.APP_URLS.strengthCreate,

                    type: 'POST',

                    dataType: 'json',

                    data: {

                        strength: result.value.trim()

                    },

                    success: function (response) {

                        if (response.status) {

                            const option = new Option(
                                response.name,
                                response.id,
                                true,
                                true
                            );

                            $('#strength')
                                .append(option)
                                .trigger('change');


                            Swal.fire({

                                icon: 'success',

                                title: 'Product Strength Added',

                                timer: 1200,

                                showConfirmButton: false

                            });

                        }

                        else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Failed',

                                text: response.message || 'Unable to add Strength'

                            });

                        }

                    },

                    error: function (xhr) {

                        console.log(xhr.responseText);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text: 'Unable to add Strength'

                        });

                    }

                });

            });

        }, 300);

    });


    // ======================================================
    // 16. OLD SINGLE IMAGE PREVIEW COMPATIBILITY
    // ======================================================

    const oldFileInput = document.getElementById('file');

    if (oldFileInput) {

        oldFileInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            const preview = document.getElementById('preview');

            if (preview) {

                preview.src = URL.createObjectURL(file);

                preview.style.display = 'block';

            }

        });

    }


    // ======================================================
    // 17. CUSTOM FILE INPUT LABEL
    // ======================================================

    $('.custom-file-input').on('change', function () {

        const files = this.files;

        let fileName = '';

        if (files.length > 1) {

            fileName = files.length + ' images selected';

        }

        else if (files.length === 1) {

            fileName = files[0].name;

        }

        else {

            fileName = 'Choose Product Images';

        }

        $(this).next('.custom-file-label').text(fileName);

    });


});


// ==========================================================
// 18. MULTIPLE PRODUCT IMAGE PREVIEW
// ==========================================================

document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('productImages');

    const previewArea = document.getElementById('productImagePreview');

    if (!imageInput || !previewArea) {
        return;
    }


    imageInput.addEventListener('change', function () {

        previewArea.innerHTML = '';

        const files = Array.from(this.files);

        const label = document.querySelector(
            'label[for="productImages"]'
        );


        if (label) {

            label.textContent = files.length
                ? files.length + ' images selected'
                : 'Choose Product Images';

        }


        files.forEach(function (file, index) {

            if (!file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();


            reader.onload = function (event) {

                const item = document.createElement('div');

                item.className = 'preview-item';


                const img = document.createElement('img');

                img.src = event.target.result;

                img.alt = file.name;


                item.appendChild(img);


                // First image is primary
                if (index === 0) {

                    const badge = document.createElement('span');

                    badge.className = 'primary-label';

                    badge.textContent = 'Primary';

                    item.appendChild(badge);

                }


                previewArea.appendChild(item);

            };


            reader.readAsDataURL(file);

        });

    });

});


// ==========================================================
// 19. DYNAMIC PRODUCT SPECIFICATION
// ==========================================================

document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('specificationContainer');

    const addButton = document.getElementById('addSpecificationRow');


    if (!container || !addButton) {
        return;
    }


    // ======================================================
    // ADD SPECIFICATION ROW
    // ======================================================

    addButton.addEventListener('click', function () {

        const row = document.createElement('div');

        row.className = 'form-row specification-row';


        row.innerHTML = `

            <div class="form-group col-md-5">

                <label>Specification Name</label>

                <input
                    type="text"
                    name="specification_name[]"
                    class="form-control"
                    placeholder="e.g. Material">

            </div>


            <div class="form-group col-md-6">

                <label>Specification Value</label>

                <input
                    type="text"
                    name="specification_value[]"
                    class="form-control"
                    placeholder="e.g. Stainless Steel">

            </div>


            <div class="form-group col-md-1 d-flex align-items-end">

                <button
                    type="button"
                    class="btn btn-danger btn-remove-specification"
                    title="Remove">

                    <i class="fa fa-trash"></i>

                </button>

            </div>

        `;


        container.appendChild(row);

    });


    // ======================================================
    // REMOVE SPECIFICATION ROW
    // ======================================================

    container.addEventListener('click', function (event) {

        const removeButton = event.target.closest(
            '.btn-remove-specification'
        );


        if (!removeButton) {
            return;
        }


        const row = removeButton.closest('.specification-row');


        if (row) {

            row.remove();

        }

    });

});


// ==========================================================
// END PRODUCT MANAGEMENT JAVASCRIPT
// ==========================================================
