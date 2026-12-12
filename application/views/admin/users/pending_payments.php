<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title">Pending Payment Registrations</h4>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url('admin/dashboard'); ?>">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Pending Payment</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <!-- Container fluid -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <div id="ajax__alert"></div>
        <?php echo $this->session->flashdata('alert'); ?>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0"><?php echo $section_heading; ?></h5>
                            <span class="text-muted small">Saved registrations awaiting manual Payment ID confirmation from payment gateway. Membership is not allocated until confirmed.</span>
                        </div>

                        <div class="table-responsive scroll-thick">
                            <table id="zero_config" class="zero_config table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.N.</th>
                                        <th>Name</th>
                                        <th>Photo</th>
                                        <th>Phone</th>
                                        <th>Post Name</th>
                                        <th>Post District</th>
                                        <th>Home District</th>
                                        <th>Ref. Details</th>
                                        <th>Selected Plan</th>
                                        <th>Payment Status</th>
                                        <th>Saved Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($rows)) {
                                        $i = 1;
                                        foreach ($rows as $value) {
                                            $fullName = trim($value['first_name'] . ' ' . $value['middle_name'] . ' ' . $value['last_name']);
                                            $selectedPlanId = !empty($value['selected_plan_id']) ? (int) $value['selected_plan_id'] : (int) $value['membership_price'];
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo htmlspecialchars($fullName); ?></td>
                                                <td>
                                                    <?php if (!empty($value['image'])) { ?>
                                                        <img src="<?php echo base_url('/uploads/' . $value['image']); ?>" width="50px">
                                                    <?php } ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($value['phone']); ?></td>
                                                <td><?php echo htmlspecialchars($value['post_name']); ?></td>
                                                <td><?php echo htmlspecialchars($value['office_district']); ?></td>
                                                <td><?php echo htmlspecialchars($value['district']); ?></td>
                                                <td>
                                                    <?php echo htmlspecialchars($value['ref_mobile']); ?><br>
                                                    <?php echo htmlspecialchars(trim($value['ref_first_name'] . ' ' . $value['ref_middle_name'] . ' ' . $value['ref_last_name'])); ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($value['selected_plan_name'])) { ?>
                                                        <?php echo htmlspecialchars($value['selected_plan_name']); ?><br>
                                                        <small class="text-muted">&#x20B9;<?php echo htmlspecialchars($value['selected_plan_price']); ?></small>
                                                    <?php } else { ?>
                                                        <span class="text-muted">Not Selected</span>
                                                    <?php } ?>
                                                </td>
                                                <td>
                                                    <span class="badge badge-pill badge-warning">Pending Payment</span><br>
                                                    <small class="text-muted">Membership Not Allocated</small>
                                                </td>
                                                <td>
                                                    <?php
                                                    $savedDate = !empty($value['create_at']) ? new DateTime($value['create_at']) : null;
                                                    echo $savedDate ? $savedDate->format('F j, Y, g:i a') : '-';
                                                    ?>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-wrap flex-xl-nowrap align-content-center">
                                                        <button
                                                            type="button"
                                                            class="btn btn-success btn-sm mr-1 mb-2 mb-xl-0"
                                                            onclick="openConfirmPaymentModal(<?php echo (int) $value['id']; ?>, <?php echo htmlspecialchars(json_encode($fullName), ENT_QUOTES, 'UTF-8'); ?>, <?php echo htmlspecialchars(json_encode($value['phone']), ENT_QUOTES, 'UTF-8'); ?>, <?php echo $selectedPlanId; ?>);"
                                                        >
                                                            Confirm Payment
                                                        </button>
                                                        <a href="<?php echo base_url('admin/user/view/' . $value['id']); ?>" class="btn btn-primary btn-sm mr-1 mb-2 mb-xl-0">View Details</a>
                                                        <a href="javascript:void(0);" class="btn btn-info btn-sm mr-1 mb-2 mb-xl-0" title="Edit" onclick="edit_confirm('<?php echo base_url('admin/user/edit/' . $value['id']); ?>');"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                                                        <a href="javascript:void(0);" onclick="delete_confirm('<?php echo base_url('admin/user/delete/' . $value['id']); ?>');" class="btn btn-danger btn-sm mb-2 mb-xl-0" title="Delete"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                            $i++;
                                        }
                                    } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>S.N.</th>
                                        <th>Name</th>
                                        <th>Photo</th>
                                        <th>Phone</th>
                                        <th>Post Name</th>
                                        <th>Post District</th>
                                        <th>Home District</th>
                                        <th>Ref. Details</th>
                                        <th>Selected Plan</th>
                                        <th>Payment Status</th>
                                        <th>Saved Date</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
