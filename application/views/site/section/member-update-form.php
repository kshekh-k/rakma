<?php
$fullName = trim($user['first_name'] . ' ' . $user['middle_name'] . ' ' . $user['last_name']);
$photoUrl = !empty($user['image']) ? base_url('uploads/' . $user['image']) : base_url('/assets/site/src/dist/img/placeholder-photo.png');
$homeStateDisplay = !empty($user['state']) ? $user['state'] : 'Rajasthan';
$officeStateDisplay = !empty($user['office_state']) ? $user['office_state'] : 'Rajasthan';

$homeDistrictOptions = $district_list;
if ($selected_district !== '') {
    $matchedHome = false;
    foreach ($homeDistrictOptions as $dName) {
        if (strtolower($dName) === strtolower($selected_district)) {
            $matchedHome = true;
            break;
        }
    }
    if (!$matchedHome) {
        array_unshift($homeDistrictOptions, $selected_district);
    }
}

$officeDistrictOptions = $district_list;
if ($selected_office_district !== '') {
    $matchedOffice = false;
    foreach ($officeDistrictOptions as $dName) {
        if (strtolower($dName) === strtolower($selected_office_district)) {
            $matchedOffice = true;
            break;
        }
    }
    if (!$matchedOffice) {
        array_unshift($officeDistrictOptions, $selected_office_district);
    }
}
?>

<?php if (!empty($update_success)) { ?>
    <div class="relative p-4 border border-green-500 rounded text-green-700 bg-green-50 font-semibold shadow-md mb-5 text-left max-w-4xl mx-auto" role="alert">
        Your membership details have been updated successfully.
    </div>
<?php } ?>

<!-- Read-only Details View -->
<div id="member_details_view" class="max-w-4xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-8 text-left">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-gray-200">
        <div class="flex items-center gap-4">
            <div class="w-20 h-20 rounded overflow-hidden border-2 border-gray-200 flex-shrink-0 bg-gray-100">
                <img src="<?php echo htmlspecialchars($photoUrl, ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars($fullName, ENT_QUOTES); ?>" class="w-full h-full object-cover">
            </div>
            <div>
                <h4 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($fullName); ?></h4>
                <p class="text-sm text-gray-500 mt-1">
                    Member ID: <span class="font-semibold text-gray-700">#<?php echo (int) $user['id']; ?></span>
                    <span class="mx-2 text-gray-300">|</span>
                    Plan: <span class="font-semibold text-primary"><?php echo htmlspecialchars($plan_name); ?></span>
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    Mobile No.: <span class="font-semibold text-gray-700"><?php echo htmlspecialchars($user['phone']); ?></span>
                    <span class="ml-2 inline-block px-2 py-0.5 text-xs bg-gray-100 text-gray-600 rounded border border-gray-300">Admin-only editable</span>
                </p>
            </div>
        </div>
        <div class="flex-shrink-0">
            <button type="button" class="js-edit-member-btn rounded flex justify-center items-center font-medium text-white tracking-wider uppercase bg-primary hover:bg-secondary shadow py-3 px-6 transition duration-150">
                Edit Details
            </button>
        </div>
    </div>

    <div class="pt-6">
        <h5 class="text-blues text-lg font-semibold uppercase pb-3">General Information</h5>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 bg-gray-50 p-4 rounded border border-gray-200">
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Full Name</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars($fullName !== '' ? $fullName : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Father / Husband Name</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars(!empty($user['father_husband_name']) ? $user['father_husband_name'] : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Mobile No. (Locked)</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars($user['phone']); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Email</span>
                <span class="text-gray-800 font-semibold break-all"><?php echo htmlspecialchars(!empty($user['email']) ? $user['email'] : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Date of Birth</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars($dob_formatted !== '' ? $dob_formatted : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Gender / Marital Status</span>
                <span class="text-gray-800 font-semibold">
                    <?php echo htmlspecialchars(!empty($user['gender']) ? $user['gender'] : '-'); ?> /
                    <?php echo htmlspecialchars(!empty($user['married_status']) ? $user['married_status'] : '-'); ?>
                </span>
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <span class="text-xs font-medium text-gray-500 uppercase block">Home Address</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars(!empty($user['address']) ? $user['address'] : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Tehsil / City</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars(!empty($user['city']) ? $user['city'] : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">District</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars($selected_district !== '' ? $selected_district : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">State</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars($homeStateDisplay); ?></span>
            </div>
        </div>
    </div>

    <div class="pt-6">
        <h5 class="text-blues text-lg font-semibold uppercase pb-3">Posting Place</h5>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 bg-gray-50 p-4 rounded border border-gray-200">
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Post Name</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars(!empty($user['post_name']) ? $user['post_name'] : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Department</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars(!empty($user['department_name']) ? $user['department_name'] : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Service Category</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars(!empty($user['service_name']) ? $user['service_name'] : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Post Type</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars(!empty($user['post_type']) ? $user['post_type'] : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Service Status</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars(!empty($user['service_status']) ? $user['service_status'] : '-'); ?></span>
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <span class="text-xs font-medium text-gray-500 uppercase block">Office Address</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars(!empty($user['office_address']) ? $user['office_address'] : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Office Tehsil / City</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars(!empty($user['office_city']) ? $user['office_city'] : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Office District</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars($selected_office_district !== '' ? $selected_office_district : '-'); ?></span>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 uppercase block">Office State</span>
                <span class="text-gray-800 font-semibold"><?php echo htmlspecialchars($officeStateDisplay); ?></span>
            </div>
        </div>
    </div>

    <div class="pt-6 flex justify-center sm:justify-end">
        <button type="button" class="js-edit-member-btn rounded flex justify-center items-center font-medium text-white tracking-wider uppercase bg-primary hover:bg-secondary shadow py-3 px-8 transition duration-150">
            Edit Details
        </button>
    </div>
</div>

<!-- Editable Member Update Form -->
<div id="member_edit_section" class="hidden max-w-4xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-8 text-left">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-gray-200">
        <div>
            <h4 class="text-xl font-bold text-blues uppercase">Edit Member Details</h4>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">All details can be updated except Mobile Number (only Admin can change mobile number).</p>
        </div>
        <button type="button" class="js-cancel-edit-btn rounded px-4 py-2 text-sm font-semibold uppercase bg-gray-200 hover:bg-gray-300 text-gray-700 self-start sm:self-auto">
            Cancel
        </button>
    </div>

    <form id="member_update_form" action="<?php echo base_url('/page/updatememberdetails'); ?>" method="post" enctype="multipart/form-data" class="pt-6">
        <input type="hidden" name="user_id" value="<?php echo (int) $user['id']; ?>">

        <!-- Photo -->
        <div class="text-center pb-6 border-b border-gray-200">
            <p class="text-gray-600 font-medium pb-2">Profile Picture</p>
            <div class="ring-1 ring-gray-300 border-4 border-white w-32 h-32 overflow-hidden mx-auto mb-3 bg-gray-100">
                <img id="edit_preview_img" src="<?php echo htmlspecialchars($photoUrl, ENT_QUOTES); ?>" alt="Profile Picture" class="w-full h-full object-cover">
            </div>
            <div class="max-w-xs mx-auto">
                <input type="file" name="image" onchange="previewMemberPhoto(this);" accept="image/png, image/gif, image/jpeg"
                    class="ring-0 border border-gray-300 rounded p-2 focus:outline-none outline-none focus:border-primary w-full text-sm">
            </div>
            <p class="text-xs text-gray-500 italic mt-2">Leave empty to keep existing photo. Please use square photo (Ratio 1:1).</p>
        </div>

        <!-- General Information -->
        <div class="pt-6">
            <h3 class="text-blues text-xl font-semibold uppercase">General Information</h3>
            <div class="grid sm:grid-cols-8 lg:grid-cols-12 gap-5 pt-4">
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_first_name" class="text-gray-600 font-semibold pb-1 px-1 block">First Name<em class="text-secondary">*</em></label>
                    <input type="text" name="first_name" id="edit_first_name" value="<?php echo htmlspecialchars($user['first_name'], ENT_QUOTES); ?>" placeholder="Enter First Name" required
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_middle_name" class="text-gray-600 font-semibold pb-1 px-1 block">Middle Name</label>
                    <input type="text" name="middle_name" id="edit_middle_name" value="<?php echo htmlspecialchars($user['middle_name'], ENT_QUOTES); ?>" placeholder="Enter Middle Name"
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_last_name" class="text-gray-600 font-semibold pb-1 px-1 block">Last Name</label>
                    <input type="text" name="last_name" id="edit_last_name" value="<?php echo htmlspecialchars($user['last_name'], ENT_QUOTES); ?>" placeholder="Enter Last Name"
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_father_husband_name" class="text-gray-600 font-semibold pb-1 px-1 block">Father/Husband Name<em class="text-secondary">*</em></label>
                    <input type="text" name="father_husband_name" id="edit_father_husband_name" value="<?php echo htmlspecialchars($user['father_husband_name'], ENT_QUOTES); ?>" placeholder="Enter Father/Husband Name" required
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_mobile_readonly" class="text-gray-600 font-semibold pb-1 px-1 block">Mobile No. <span class="text-xs text-secondary font-normal">(Locked)</span></label>
                    <input type="tel" id="edit_mobile_readonly" value="<?php echo htmlspecialchars($user['phone'], ENT_QUOTES); ?>" readonly disabled
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 bg-gray-200 text-gray-600 cursor-not-allowed w-full focus:outline-none">
                    <span class="text-xs text-gray-500 mt-1 block">Mobile number cannot be changed. Only Admin can change mobile number.</span>
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_email" class="text-gray-600 font-semibold pb-1 px-1 block">Email</label>
                    <input type="email" name="email" id="edit_email" value="<?php echo htmlspecialchars($user['email'], ENT_QUOTES); ?>" placeholder="Enter Email"
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_dob" class="text-gray-600 font-semibold pb-1 px-1 block">Date of Birth</label>
                    <div class="rounded bg-white relative">
                        <input type="text" autocomplete="off" data-toggle="datepicker" name="dob" id="edit_dob" value="<?php echo htmlspecialchars($dob_formatted, ENT_QUOTES); ?>" placeholder="DD-MM-YYYY"
                            class="date-picker ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0 relative" style="z-index:20; background-color:rgba(0,0,0,0);">
                        <span class="absolute bottom-3 right-3 pointer-events-none">
                            <svg viewBox="0 0 24 24" class="w-5 text-gray-400" fill="currentColor"><path d="M19,2H18V1a1,1,0,0,0-2,0V2H8V1A1,1,0,0,0,6,1V2H5A5.006,5.006,0,0,0,0,7V19a5.006,5.006,0,0,0,5,5H19a5.006,5.006,0,0,0,5-5V7A5.006,5.006,0,0,0,19,2ZM2,7A3,3,0,0,1,5,4H19a3,3,0,0,1,3,3V8H2ZM19,22H5a3,3,0,0,1-3-3V10H22v9A3,3,0,0,1,19,22Z"/><circle cx="12" cy="15" r="1.5"/><circle cx="7" cy="15" r="1.5"/><circle cx="17" cy="15" r="1.5"/></svg>
                        </span>
                    </div>
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label class="text-gray-600 font-semibold pb-1 px-1 block">Marital Status</label>
                    <div class="flex justify-start items-center space-x-8 pt-3">
                        <label class="flex items-center space-x-2 font-medium text-base text-gray-600">
                            <input type="radio" name="married_status" value="Single" class="form-radio h-5 w-5 border border-gray-300 text-blues focus:ring-blues" <?php echo ($user['married_status'] === 'Single') ? 'checked' : ''; ?>>
                            <span class="whitespace-nowrap text-sm">Single</span>
                        </label>
                        <label class="flex items-center space-x-2 font-medium text-base text-gray-600">
                            <input type="radio" name="married_status" value="Married" class="form-radio h-5 w-5 border border-gray-300 text-blues focus:ring-blues" <?php echo ($user['married_status'] !== 'Single') ? 'checked' : ''; ?>>
                            <span class="whitespace-nowrap text-sm">Married</span>
                        </label>
                    </div>
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label class="text-gray-600 font-semibold pb-1 px-1 block">Gender</label>
                    <div class="flex justify-start items-center space-x-8 pt-3">
                        <label class="flex items-center space-x-2 font-medium text-base text-gray-600">
                            <input type="radio" name="gender" value="Male" class="form-radio h-5 w-5 border border-gray-300 text-blues focus:ring-blues" <?php echo ($user['gender'] !== 'Female') ? 'checked' : ''; ?>>
                            <span class="whitespace-nowrap text-sm">Male</span>
                        </label>
                        <label class="flex items-center space-x-2 font-medium text-base text-gray-600">
                            <input type="radio" name="gender" value="Female" class="form-radio h-5 w-5 border border-gray-300 text-blues focus:ring-blues" <?php echo ($user['gender'] === 'Female') ? 'checked' : ''; ?>>
                            <span class="whitespace-nowrap text-sm">Female</span>
                        </label>
                    </div>
                </div>
                <div class="relative sm:col-span-8 lg:col-span-12 text-left">
                    <label for="edit_address" class="text-gray-600 font-semibold pb-1 px-1 block">Home Address</label>
                    <input type="text" name="address" id="edit_address" value="<?php echo htmlspecialchars($user['address'], ENT_QUOTES); ?>" placeholder="Enter Home Address"
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_city" class="text-gray-600 font-semibold pb-1 px-1 block">Tehsil/City</label>
                    <input type="text" name="city" id="edit_city" value="<?php echo htmlspecialchars($user['city'], ENT_QUOTES); ?>" placeholder="Enter Tehsil/City"
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_district" class="text-gray-600 font-semibold pb-1 px-1 block">District<em class="text-secondary">*</em></label>
                    <select name="district" id="edit_district" required
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                        <option value="">Select District</option>
                        <?php foreach ($homeDistrictOptions as $dName) { ?>
                            <option value="<?php echo htmlspecialchars($dName, ENT_QUOTES); ?>" <?php echo (strtolower($dName) === strtolower($selected_district)) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($dName); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_state" class="text-gray-600 font-semibold pb-1 px-1 block">State</label>
                    <select id="edit_state" name="state" class="ring-0 border border-gray-300 rounded p-2 md:p-3 bg-gray-200 w-full focus:outline-none">
                        <option value="Rajasthan" selected>Rajasthan</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Posting Place -->
        <div class="pt-8 mt-8 border-t border-gray-200">
            <h3 class="text-blues text-xl font-semibold uppercase">Posting Place</h3>
            <div class="grid sm:grid-cols-8 lg:grid-cols-12 gap-5 pt-4">
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_post_name" class="text-gray-600 font-semibold pb-1 px-1 block">Post Name<em class="text-secondary">*</em></label>
                    <input type="text" name="post_name" id="edit_post_name" value="<?php echo htmlspecialchars($user['post_name'], ENT_QUOTES); ?>" placeholder="Enter Post Name" required
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_service_category" class="text-gray-600 font-semibold pb-1 px-1 block">Service Category</label>
                    <select name="service_category" id="edit_service_category"
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                        <?php if (!empty($services)) { foreach ($services as $service) { ?>
                            <option value="<?php echo htmlspecialchars($service['id'], ENT_QUOTES); ?>" <?php echo ((string) $service['id'] === (string) $user['service_category']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars(ucfirst($service['name'])); ?>
                            </option>
                        <?php } } ?>
                    </select>
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_department" class="text-gray-600 font-semibold pb-1 px-1 block">Name of Department<em class="text-secondary">*</em></label>
                    <select name="name_of_diparment" id="edit_department" required
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                        <?php if (!empty($departments)) { foreach ($departments as $department) { ?>
                            <option value="<?php echo htmlspecialchars($department['id'], ENT_QUOTES); ?>" <?php echo ((string) $department['id'] === (string) $user['name_of_diparment']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars(ucfirst($department['name'])); ?>
                            </option>
                        <?php } } ?>
                    </select>
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label class="text-gray-600 font-semibold pb-1 px-1 block">Post Type</label>
                    <div class="flex flex-wrap justify-start items-center space-x-6 pt-3">
                        <label class="flex items-center space-x-2 font-medium text-base text-gray-600">
                            <input type="radio" name="post_type" value="Gazetted" class="form-radio h-5 w-5 border border-gray-300 text-blues focus:ring-blues" <?php echo ($user['post_type'] !== 'Non-Gazetted') ? 'checked' : ''; ?>>
                            <span class="whitespace-nowrap text-sm">Gazetted</span>
                        </label>
                        <label class="flex items-center space-x-2 font-medium text-base text-gray-600">
                            <input type="radio" name="post_type" value="Non-Gazetted" class="form-radio h-5 w-5 border border-gray-300 text-blues focus:ring-blues" <?php echo ($user['post_type'] === 'Non-Gazetted') ? 'checked' : ''; ?>>
                            <span class="whitespace-nowrap text-sm">Non-Gazetted</span>
                        </label>
                    </div>
                </div>
                <div class="relative sm:col-span-8 text-left">
                    <label class="text-gray-600 font-semibold pb-1 px-1 block">Service Status</label>
                    <div class="flex flex-wrap justify-start items-center space-x-6 pt-3">
                        <label class="flex items-center space-x-2 font-medium text-base text-gray-600">
                            <input type="radio" name="service_status" value="In Service" class="form-radio h-5 w-5 border border-gray-300 text-blues focus:ring-blues" <?php echo ($user['service_status'] !== 'Retired/Ex-Service') ? 'checked' : ''; ?>>
                            <span class="whitespace-nowrap text-sm">In Service</span>
                        </label>
                        <label class="flex items-center space-x-2 font-medium text-base text-gray-600">
                            <input type="radio" name="service_status" value="Retired/Ex-Service" class="form-radio h-5 w-5 border border-gray-300 text-blues focus:ring-blues" <?php echo ($user['service_status'] === 'Retired/Ex-Service') ? 'checked' : ''; ?>>
                            <span class="whitespace-nowrap text-sm">Retired/Ex-Service</span>
                        </label>
                    </div>
                </div>
                <div class="relative sm:col-span-8 lg:col-span-12 text-left">
                    <label for="edit_office_address" class="text-gray-600 font-semibold pb-1 px-1 block">Office Address</label>
                    <input type="text" name="office_address" id="edit_office_address" value="<?php echo htmlspecialchars($user['office_address'], ENT_QUOTES); ?>" placeholder="Enter Office Address"
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_office_city" class="text-gray-600 font-semibold pb-1 px-1 block">Tehsil/City</label>
                    <input type="text" name="office_city" id="edit_office_city" value="<?php echo htmlspecialchars($user['office_city'], ENT_QUOTES); ?>" placeholder="Enter Office Tehsil/City"
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_office_district" class="text-gray-600 font-semibold pb-1 px-1 block">District<em class="text-secondary">*</em></label>
                    <select name="office_district" id="edit_office_district" required
                        class="ring-0 border border-gray-300 rounded p-2 md:p-3 focus:outline-none outline-none focus:border-primary focus:text-primary w-full focus:ring-0">
                        <option value="">Select District</option>
                        <?php foreach ($officeDistrictOptions as $dName) { ?>
                            <option value="<?php echo htmlspecialchars($dName, ENT_QUOTES); ?>" <?php echo (strtolower($dName) === strtolower($selected_office_district)) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($dName); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="relative sm:col-span-4 text-left">
                    <label for="edit_office_state" class="text-gray-600 font-semibold pb-1 px-1 block">State</label>
                    <select name="office_state" id="edit_office_state" class="ring-0 border border-gray-300 rounded p-2 md:p-3 bg-gray-200 w-full focus:outline-none">
                        <option value="Rajasthan" selected>Rajasthan</option>
                    </select>
                </div>
            </div>
        </div>

        <div id="update_form_alert" class="mt-6"></div>

        <div class="pt-6 flex flex-col xs:flex-row justify-center items-center gap-4">
            <button type="submit" id="save_member_update_btn"
                class="rounded flex justify-center items-center font-medium text-white tracking-wider uppercase bg-primary hover:bg-secondary shadow-md py-3 px-8 w-56 transition duration-150">
                Update Details
            </button>
            <button type="button" class="js-cancel-edit-btn rounded flex justify-center items-center font-medium text-gray-700 tracking-wider uppercase bg-gray-200 hover:bg-gray-300 shadow py-3 px-8 w-44 transition duration-150">
                Cancel
            </button>
        </div>
    </form>
</div>
