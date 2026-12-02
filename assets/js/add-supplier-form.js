
$(document).ready(function () {

    /* =====================================================
       ADD SUPPLIER
    ===================================================== */

    $('#supplierForm').on('submit', function (e) {

        e.preventDefault();

        const form = this;
        const formData = new FormData(form);
        const submitBtn = $('#supplierSaveBtn');


        $.ajax({

            url: window.APP_URLS.supplierCreate,

            type: 'POST',

            data: formData,

            processData: false,

            contentType: false,

            dataType: 'json',


            /* =================================================
               BEFORE SEND
            ================================================= */

            beforeSend: function () {

                submitBtn
                    .prop('disabled', true)
                    .html(
                        '<i class="fa fa-spinner fa-spin"></i> Saving...'
                    );

            },


            /* =================================================
               SUCCESS
            ================================================= */

            success: function (response) {

                console.log('Supplier Response:', response);


                if (response.status === 'success') {


                    // Reset form
                    form.reset();


                    // Close modal
                    $('#supplierAddModal').modal('hide');


                    // Success notification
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
                     * Reload supplier list
                     * after modal closes.
                     */
                    setTimeout(function () {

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


            /* =================================================
               ERROR
            ================================================= */

            error: function (xhr) {

                console.log('Supplier AJAX Error:', xhr);

                console.log(
                    'Response:',
                    xhr.responseText
                );


                let message =
                    'Unable to save supplier.';


                /*
                 * JSON response
                 */
                if (xhr.responseJSON) {


                    if (xhr.responseJSON.message) {

                        message =
                            xhr.responseJSON.message;

                    }


                    /*
                     * CodeIgniter 4 validation errors
                     */
                    if (xhr.responseJSON.errors) {

                        let errors = [];


                        $.each(
                            xhr.responseJSON.errors,
                            function (field, error) {

                                errors.push(error);

                            }
                        );


                        if (errors.length > 0) {

                            message =
                                errors.join('<br>');

                        }

                    }

                }


                Swal.fire({

                    icon: 'error',

                    title: 'Error!',

                    html: message

                });

            },


            /* =================================================
               COMPLETE
            ================================================= */

            complete: function () {

                submitBtn
                    .prop('disabled', false)
                    .html('Save changes');

            }

        });

    });


    /* =====================================================
       RESET FORM WHEN MODAL CLOSES
    ===================================================== */

    $('#supplierAddModal').on(
        'hidden.bs.modal',
        function () {

            $('#supplierForm')[0].reset();

            $('#supplierSaveBtn')
                .prop('disabled', false)
                .html('Save changes');

        }
    );

});