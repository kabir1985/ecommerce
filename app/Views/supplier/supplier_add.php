<?php
echo $this->extend('layout');
echo $this->section('content');
?>

<div class="app-title">
    <div>
        <h1>
            <i class="fa fa-th-list"></i>
            Supplier List, Edit, Delete & Add Section
        </h1>
    </div>

    <!-- Add Supplier Button -->
    <button type="button"
            class="btn btn-primary btn-sm"
            data-toggle="modal"
            data-target="#supplierAddModal">

        <i class="fa fa-user-plus"></i>
        Supplier Add
    </button>
</div>


<!-- =========================================================
     SUPPLIER LIST
========================================================= -->

<div class="row">
    <div class="col-md-12">

        <div class="tile collapseable show animate__animated animate__fadeInUp">

            <div class="tile-body">

                <div class="table-responsive">

                    <table class="table table-hover table-bordered" id="sampleTable">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Business Name</th>
                                <th>Contact Number</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($subjects)): ?>

                                <?php foreach ($subjects as $subject): ?>

                                    <tr>

                                        <td>
                                            <?= esc($subject['supplier_id']) ?>
                                        </td>

                                        <td>
                                            <?= esc($subject['supplier_name']) ?>
                                        </td>

                                        <td>
                                            <?= esc($subject['business_name']) ?>
                                        </td>

                                        <td>
                                            <?= esc($subject['contact_number']) ?>
                                        </td>

                                        <td>
                                            <?= esc($subject['supplier_email']) ?>
                                        </td>

                                        <td>
                                            <?= esc($subject['supplier_address']) ?>
                                        </td>

                                        <td>
                                            <?= esc($subject['supplier_entry_date']) ?>
                                        </td>

                                        <td>

                                            <!-- EDIT -->
                                            <button type="button"
                                                    class="btn btn-primary btn-sm btn-edit"
                                                    data-supplier_id="<?= esc($subject['supplier_id']) ?>"
                                                    data-supplier_name="<?= esc($subject['supplier_name']) ?>"
                                                    data-business_name="<?= esc($subject['business_name']) ?>"
                                                    data-contact_number="<?= esc($subject['contact_number']) ?>"
                                                    data-supplier_email="<?= esc($subject['supplier_email']) ?>"
                                                    data-supplier_address="<?= esc($subject['supplier_address']) ?>"
                                                    data-supplier_entry_date="<?= esc($subject['supplier_entry_date']) ?>">

                                                <i class="fa fa-edit"></i>

                                            </button>


                                            <!-- DELETE -->
                                            <button type="button"
                                                    class="btn btn-danger btn-sm btn-delete"
                                                    data-delete_id="<?= esc($subject['supplier_id']) ?>">

                                                <i class="fa fa-trash-o"></i>

                                            </button>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="8" class="text-center">
                                        No data found.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
</div>


<!-- =========================================================
     ADD SUPPLIER MODAL
========================================================= -->

<div class="modal fade"
     id="supplierAddModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="supplierAddModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="supplierAddModalLabel">
                    Please Enter Supplier Details
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>


            <!-- ADD SUPPLIER FORM -->
            <form id="supplierForm">

                <div class="modal-body">

                    <!-- Supplier Name + Business -->
                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>
                                Supplier Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="supplier_name"
                                   placeholder="Supplier Name"
                                   required>

                        </div>


                        <div class="form-group col-md-6">

                            <label>
                                Business Name
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="business_name"
                                   placeholder="Business Name">

                        </div>

                    </div>


                    <!-- Contact + Email -->
                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>
                                Contact Number
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="contact_number"
                                   placeholder="Contact No"
                                   pattern="[0-9]{1,13}">

                        </div>


                        <div class="form-group col-md-6">

                            <label>
                                Supplier Email
                                <span class="text-danger">*</span>
                            </label>

                            <input type="email"
                                   class="form-control"
                                   name="supplier_email"
                                   placeholder="Email"
                                   required>

                        </div>

                    </div>


                    <!-- Address + Date -->
                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>
                                Supplier Address
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="supplier_address"
                                   placeholder="Supplier Address">

                        </div>


                        <div class="form-group col-md-6">

                            <label>
                                Date
                            </label>

                            <input type="text"
                                   class="form-control datePicker"
                                   name="supplier_entry_date"
                                   id="supplier_add_entry_date"
                                   placeholder="dd/mm/yyyy">

                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">

                        Close

                    </button>


                    <button type="submit"
                            class="btn btn-primary"
                            id="supplierSaveBtn">

                        Save changes

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- =========================================================
     EDIT SUPPLIER MODAL
========================================================= -->

<div class="modal fade"
     id="ModalEditSectionID"
     tabindex="-1"
     role="dialog"
     aria-labelledby="supplierEditModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="supplierEditModalLabel">
                    Edit Supplier Details
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>


            <!-- EDIT FORM -->
            <form id="supplierEditForm"
                  method="post"
                  action="<?= site_url('supplier/update') ?>">

                <div class="modal-body">

                    <!-- Supplier ID -->
                    <input type="hidden"
                           name="supplier_id"
                           id="edit_supplier_id">


                    <!-- Supplier Name + Business -->
                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>
                                Supplier Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   required
                                   class="form-control"
                                   name="supplier_name"
                                   id="edit_supplier_name">

                        </div>


                        <div class="form-group col-md-6">

                            <label>
                                Business Name
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="business_name"
                                   id="edit_business_name">

                        </div>

                    </div>


                    <!-- Contact + Email -->
                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>
                                Contact Number
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   required
                                   class="form-control"
                                   name="contact_number"
                                   id="edit_contact_number">

                        </div>


                        <div class="form-group col-md-6">

                            <label>
                                E-mail
                            </label>

                            <input type="email"
                                   class="form-control"
                                   name="supplier_email"
                                   id="edit_supplier_email">

                        </div>

                    </div>


                    <!-- Address + Date -->
                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>
                                Address
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   required
                                   class="form-control"
                                   name="supplier_address"
                                   id="edit_supplier_address">

                        </div>


                        <div class="form-group col-md-6">

                            <label>
                                Entry Date
                            </label>

                            <input type="text"
                                   class="form-control datePicker"
                                   name="supplier_entry_date"
                                   id="edit_supplier_entry_date">

                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">

                        Close

                    </button>


                    <button type="submit"
                            class="btn btn-primary">

                        Save Edit

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- =========================================================
     DELETE SUPPLIER MODAL
========================================================= -->

<div class="modal fade"
     id="deleteModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="deleteSupplierModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="deleteSupplierModalLabel">
                    Delete Supplier
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>


            <div class="modal-body">

                <h5>
                    Are you sure you want to delete this Supplier?
                </h5>

            </div>


            <form action="<?= site_url('supplier/delete') ?>"
                  method="post">

                <div class="modal-footer">

                    <input type="hidden"
                           name="delete_id"
                           id="delete_id">


                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">

                        No

                    </button>


                    <button type="submit"
                            class="btn btn-danger">

                        Yes, Delete

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<?php
echo $this->endSection();
?>


<?php
echo $this->section('scripts');
?>


<script type="text/javascript">

$(document).ready(function() {


    /* =====================================================
       DATATABLE
    ===================================================== */

    $('#sampleTable').DataTable();


    /* =====================================================
       ADD SUPPLIER AJAX
    ===================================================== */

    $('#supplierForm').on('submit', function(e) {

        e.preventDefault();

        const form = this;
        const formData = new FormData(form);

        const submitBtn = $('#supplierSaveBtn');


        $.ajax({

            url: "<?= site_url('supplier/create') ?>",

            type: "POST",

            data: formData,

            processData: false,

            contentType: false,

            dataType: 'json',


            /* ---------------------------------------------
               BEFORE SEND
            --------------------------------------------- */

            beforeSend: function() {

                submitBtn
                    .prop('disabled', true)
                    .html(
                        '<i class="fa fa-spinner fa-spin"></i> Saving...'
                    );

            },


            /* ---------------------------------------------
               SUCCESS
            --------------------------------------------- */

            success: function(response) {

                console.log('Supplier response:', response);


                if (response.status === 'success') {


                    // Reset form
                    form.reset();


                    // Close Add Supplier Modal
                    $('#supplierAddModal').modal('hide');


                    // Success Alert
                    Swal.fire({

                        icon: 'success',

                        title: 'Supplier Added!',

                        text: response.message ||
                              'Supplier added successfully.',

                        toast: true,

                        position: 'top-end',

                        showConfirmButton: false,

                        timer: 2500,

                        timerProgressBar: true

                    });


                    /*
                     * Refresh table so the newly added
                     * supplier appears immediately.
                     */
                    setTimeout(function() {

                        location.reload();

                    }, 700);


                } else {


                    Swal.fire({

                        icon: 'error',

                        title: 'Error!',

                        text: response.message ||
                              'Unable to save supplier.'

                    });

                }

            },


            /* ---------------------------------------------
               AJAX ERROR
            --------------------------------------------- */

            error: function(xhr) {

                console.log('Supplier AJAX Error:', xhr);

                console.log('Response:', xhr.responseText);


                let message = 'Unable to save supplier.';


                /*
                 * Try to read JSON response
                 */
                if (xhr.responseJSON) {

                    if (xhr.responseJSON.message) {

                        message = xhr.responseJSON.message;

                    }


                    /*
                     * CI4 Validation Errors
                     */
                    if (xhr.responseJSON.errors) {

                        let errors = [];

                        $.each(
                            xhr.responseJSON.errors,
                            function(field, error) {

                                errors.push(error);

                            }
                        );


                        if (errors.length > 0) {

                            message = errors.join('<br>');

                        }

                    }

                }


                Swal.fire({

                    icon: 'error',

                    title: 'Error!',

                    html: message

                });

            },


            /* ---------------------------------------------
               COMPLETE
            --------------------------------------------- */

            complete: function() {

                submitBtn
                    .prop('disabled', false)
                    .html('Save changes');

            }

        });

    });


    /* =====================================================
       EDIT SUPPLIER
    ===================================================== */

    $('.btn-edit').on('click', function() {


        const supplier_id =
            $(this).data('supplier_id');

        const supplier_name =
            $(this).data('supplier_name');

        const business_name =
            $(this).data('business_name');

        const contact_number =
            $(this).data('contact_number');

        const supplier_email =
            $(this).data('supplier_email');

        const supplier_address =
            $(this).data('supplier_address');

        const supplier_entry_date =
            $(this).data('supplier_entry_date');


        /*
         * Set values in EDIT form
         */

        $('#edit_supplier_id')
            .val(supplier_id);

        $('#edit_supplier_name')
            .val(supplier_name);

        $('#edit_business_name')
            .val(business_name);

        $('#edit_contact_number')
            .val(contact_number);

        $('#edit_supplier_email')
            .val(supplier_email);

        $('#edit_supplier_address')
            .val(supplier_address);

        $('#edit_supplier_entry_date')
            .val(supplier_entry_date);


        /*
         * Show Edit Modal
         */

        $('#ModalEditSectionID').modal('show');

    });


    /* =====================================================
       DELETE SUPPLIER
    ===================================================== */

    $('.btn-delete').on('click', function() {


        const delete_id =
            $(this).data('delete_id');


        /*
         * Put supplier ID into hidden field
         */

        $('#delete_id')
            .val(delete_id);


        /*
         * Show delete modal
         */

        $('#deleteModal').modal('show');

    });


    /* =====================================================
       DATE PICKER
    ===================================================== */

    $('.datePicker').datepicker({

        format: "dd/mm/yyyy",

        autoclose: true,

        todayHighlight: true

    });


});

</script>


<?php
echo $this->endSection();
?>