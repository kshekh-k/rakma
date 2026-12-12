<link rel="stylesheet" type="text/css" href="<?php echo base_url('/assets/site/datepicker/datepicker.css') ?>">

<main class="">
    <!-- Hero Section -->
    <section class="relative">
        <div class="h-56 md:h-60 bg-gray-300">
            <img src="<?php echo base_url('assets/site') ?>/src/dist/img/header-bg.png" alt="RAKMA" class="opacity-80 object-cover max-w-none h-full w-full">
        </div>
        <div class="z-10 absolute inset-0 py-10 md:py-20 flex items-center">
            <div class="max-w-screen-xl w-full px-4 xl:px-12 mx-auto flex flex-col items-center text-center">
                <h1 class="text-2xl sm:text-4xl xl:text-5xl uppercase text-secondary font-bold tracking-wide">
                    Update Member Details
                </h1>
                <p class="text-primary font-medium pt-2 capitalize">
                    <span class="uppercase">RAKMA</span> (Raj. Adhikari Karmachari Minority Association)
                </p>
                <!-- Breadcrumb -->
                <p class="flex gap-2 pt-2 font-medium text-gray-500">
                    <a href="<?php echo base_url(); ?>" class="hover:text-secondary">Home</a>/<span class="text-blues">Update Member Details</span>
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="relative py-5 xl:py-16">
        <div class="max-w-screen-xl px-4 xl:px-12 mx-auto flex flex-col items-center text-center">
            <div class="xl:shadow-4 w-full xl:p-5 ring-1 ring-gray-300 xl:ring-0">
                <div class="bg-gray-50 p-3 xs:p-8 lg:px-10">
                    <h3 class="text-blues text-xl xs:text-2xl font-semibold uppercase">Update Your Membership Details</h3>
                    <p class="text-gray-500 text-sm mt-2 max-w-2xl mx-auto">
                        Enter your registered 10-digit mobile number to view your membership details. After finding your details, click <strong>Edit Details</strong> to update your information. Note: Mobile number can only be changed by Admin.
                    </p>

                    <form id="checkmember__form" action="<?php echo base_url('/page/checkmemberforupdate'); ?>" method="POST" class="pt-4 xs:pt-7">
                        <div class="max-w-xl mx-auto">
                            <label for="lookup_mobile" class="text-gray-600 font-semibold pb-2 px-2 block text-left">
                                Registered Mobile No. <em class="text-secondary">*</em>
                            </label>
                            <div class="grid sm:grid-cols-2 gap-5">
                                <div class="relative text-left">
                                    <input type="tel" id="lookup_mobile" name="mobile" maxlength="10" placeholder="Enter 10-digit Registered Mobile No." required
                                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:placeholder-primary focus:text-primary w-full focus:ring-0">
                                </div>
                                <div class="relative text-left flex items-end justify-start">
                                    <button type="submit" id="checkmember__btn"
                                        class="rounded flex justify-center items-center font-medium text-white tracking-wider uppercase bg-blues hover:bg-secondary shadow py-3 w-56 transition duration-150">
                                        Find Details
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div id="lookup_alert_message" class="max-w-3xl mx-auto mt-4"></div>
                    <div id="member_update_container" class="mt-6"></div>
                </div>
            </div>
        </div>
    </section>
</main>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="<?php echo base_url('/assets/site/datepicker/datepicker.js') ?>"></script>
<script type="text/javascript">
function initMemberDatepicker() {
    if ($.fn.datepicker) {
        $('[data-toggle="datepicker"]').datepicker({
            format: 'dd-mm-yyyy',
            autoHide: true
        });
    }
}

function previewMemberPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#edit_preview_img').attr('src', e.target.result);
        };
        reader.readAsDataURL(input.files[0]);
    }
}

$("#checkmember__form").submit(function(e) {
    e.preventDefault();
    var mobile = $.trim($('#lookup_mobile').val());
    if (!/^\d{10}$/.test(mobile)) {
        $('#lookup_alert_message').html('<div class="relative p-4 border border-red-500 rounded text-red-700 bg-red-50 font-semibold shadow-md my-2 text-left" role="alert">Please enter a valid 10-digit registered mobile number.</div>');
        $('#member_update_container').empty();
        return;
    }

    var $btn = $('#checkmember__btn');
    $btn.prop('disabled', true).text('Searching...');
    $('#lookup_alert_message').html('<div class="p-4 text-center text-gray-500 font-medium my-2">Searching member details...</div>');
    $('#member_update_container').empty();

    $.ajax({
        type: "POST",
        url: $('#checkmember__form').attr('action'),
        data: $('#checkmember__form').serialize(),
        dataType: "json",
        success: function(data) {
            if (data.status === true) {
                $('#lookup_alert_message').empty();
                $('#member_update_container').html(data.data);
                initMemberDatepicker();
            } else {
                $('#lookup_alert_message').html(data.data);
                $('#member_update_container').empty();
            }
        },
        error: function() {
            $('#lookup_alert_message').html('<div class="relative p-4 border border-red-500 rounded text-red-700 bg-red-50 font-semibold shadow-md my-2 text-left" role="alert">An error occurred while fetching details. Please try again.</div>');
        },
        complete: function() {
            $btn.prop('disabled', false).text('Find Details');
        }
    });
});

$('body').on('click', '.js-edit-member-btn', function() {
    $('#member_details_view').addClass('hidden');
    $('#member_edit_section').removeClass('hidden');
    $('#update_form_alert').empty();
    initMemberDatepicker();
    $('html, body').animate({
        scrollTop: $('#member_edit_section').offset().top - 30
    }, 300);
});

$('body').on('click', '.js-cancel-edit-btn', function() {
    $('#member_edit_section').addClass('hidden');
    $('#member_details_view').removeClass('hidden');
    $('#update_form_alert').empty();
    $('html, body').animate({
        scrollTop: $('#member_details_view').offset().top - 30
    }, 300);
});

$('body').on('submit', '#member_update_form', function(e) {
    e.preventDefault();

    var errors = [];
    if ($.trim($('#edit_first_name').val()) === '') {
        errors.push('First Name is required.');
    }
    if ($.trim($('#edit_father_husband_name').val()) === '') {
        errors.push('Father/Husband Name is required.');
    }
    var emailVal = $.trim($('#edit_email').val());
    if (emailVal !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
        errors.push('Please enter a valid Email address.');
    }
    if ($.trim($('#edit_district').val()) === '') {
        errors.push('Please select Home District.');
    }
    if ($.trim($('#edit_post_name').val()) === '') {
        errors.push('Post Name is required.');
    }
    if ($.trim($('#edit_department').val()) === '') {
        errors.push('Please select Name of Department.');
    }
    if ($.trim($('#edit_office_district').val()) === '') {
        errors.push('Please select Office District.');
    }

    if (errors.length > 0) {
        $('#update_form_alert').html('<div class="relative p-4 border border-red-500 rounded text-red-700 bg-red-50 font-semibold shadow-md my-2 text-left" role="alert">' + errors.join('<br>') + '</div>');
        return;
    }

    var formEl = document.getElementById('member_update_form');
    var formData = new FormData(formEl);
    var $saveBtn = $('#save_member_update_btn');
    $saveBtn.prop('disabled', true).text('Updating...');
    $('#update_form_alert').html('<div class="p-4 text-center text-blue-600 font-semibold my-2">Updating your details...</div>');

    $.ajax({
        type: "POST",
        url: $(this).attr('action'),
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(data) {
            if (data.status === true) {
                $('#member_update_container').html(data.data);
                initMemberDatepicker();
                $('html, body').animate({
                    scrollTop: $('#member_update_container').offset().top - 30
                }, 300);
            } else {
                $('#update_form_alert').html(data.msg);
            }
        },
        error: function() {
            $('#update_form_alert').html('<div class="relative p-4 border border-red-500 rounded text-red-700 bg-red-50 font-semibold shadow-md my-2 text-left" role="alert">Unable to update details right now. Please try again.</div>');
        },
        complete: function() {
            $saveBtn.prop('disabled', false).text('Update Details');
        }
    });
});
</script>
