<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

	function __construct() {
        parent::__construct();
     
        $this->load->model('Common_model','common');
   /*  date_default_timezone_set('Asia/Kolkata');
$currentTime = date( 'd-m-Y h:i:s A', time () );
echo $currentTime; die;
      	die('This page is currently in progress');*/
        
    }
	
	public function index()
	{
		$data = array();
		$data['title'] = 'Membership';
		$this->load->view('site/layout/header');
		$this->load->view('site/register' , $data);
		$this->load->view('site/layout/footer');
	}


	public function save()
	{
		$_POST = sanitize_member_identity_fields($_POST);

		$date_now = date("Y-m-d"); // this format is string comparable

		if ($date_now > '2054-5-20') {
			echo '<script>
				alert("Membership is closed on 23-9-2024 after 12 PM");
				location.reload();
			</script>';
		}

		$output = array();
		$output['status'] = false;
		$output['data'] = '';
		$output['msg'] = '';
		$output['user_id'] = 0;

		if(
			(isset($_POST['first_name']) && !empty($_POST['first_name'])) &&
			(isset($_POST['middle_name'])) &&
			(isset($_POST['last_name'])) &&
			(isset($_POST['email'])) &&
			(isset($_POST['address'])) &&
			(isset($_POST['city'])) &&
			(isset($_POST['mobile']) && !empty($_POST['mobile'])) &&
			(isset($_POST['district']) && !empty($_POST['district'])) &&
			(isset($_POST['father_husband_name']) && !empty($_POST['father_husband_name'])) &&
			(isset($_POST['married_status']) && !empty($_POST['married_status'])) &&
			(isset($_POST['gender']) && !empty($_POST['gender'])) &&
			(isset($_POST['post_name']) && !empty($_POST['post_name'])) &&
			(isset($_POST['name_of_diparment']) && !empty($_POST['name_of_diparment'])) &&
			(isset($_POST['service_category'])) &&
			(isset($_POST['post_type']) && !empty($_POST['post_type'])) &&
			(isset($_POST['service_status']) && !empty($_POST['service_status'])) &&
			(isset($_POST['office_district']) && !empty($_POST['office_district'])) &&
			(isset($_POST['office_state']) && !empty($_POST['office_state'])) &&
			(isset($_POST['office_address'])) &&
			(isset($_POST['office_city'])) &&
			(isset($_POST['membership_plan']) && !empty($_POST['membership_plan'])) &&
			(isset($_POST['oath_promise']) && !empty($_POST['oath_promise']))
		) {
			$mobile = trim($_POST['mobile']);
			$requested_draft_id = isset($_POST['saved_user_id']) ? (int) $_POST['saved_user_id'] : 0;
			$session_draft_id = (int) $this->session->userdata('pending_registration_user_id');

			$draftUser = null;
			if ($requested_draft_id > 0 && $requested_draft_id === $session_draft_id) {
				$candidate = $this->common->getSingleRecordByFieldName(
					array('id' => $requested_draft_id, 'role' => 'User', 'membership_id' => 0, 'verify !=' => '2'),
					'users'
				);
				if ($candidate) {
					$draftUser = $candidate;
				}
			}

			$existingWhere = array('phone' => $mobile, 'verify !=' => '2');
			if ($draftUser) {
				$existingWhere['id !='] = $draftUser['id'];
			}
			$checkAlredyRegistermobile = $this->common->getSingleRecordByFieldName($existingWhere, 'users');

			if (empty($checkAlredyRegistermobile)) {
				$image = $draftUser ? $draftUser['image'] : '';

				if (isset($_FILES['image']['name']) && !empty($_FILES['image']['name'])) {
					$imageStatus = do_upload('image');
					if (isset($imageStatus['error']) && !empty($imageStatus['error'])) {
						$this->session->set_flashdata('image_error', $imageStatus['error']);
					} else {
						$image = $imageStatus['upload_data']['file_name'];
						$source_path = FCPATH . 'uploads/' . $image;
						$target_path = FCPATH . 'uploads/';
						$config_manip = array(
							'image_library' => 'gd2',
							'source_image' => $source_path,
							'new_image' => $target_path,
							'maintain_ratio' => false,
							'width' => 400,
							'height' => 400
						);

						$this->load->library('image_lib', $config_manip);
						$this->image_lib->resize();
						$this->image_lib->clear();
					}
				}

				$dob = '0000-00-00';
				if (!empty($_POST['dob'])) {
					$parsedDob = database_dateformat($_POST['dob']);
					if ($parsedDob) {
						$dob = $parsedDob;
					}
				}

				$ref_mobile = isset($_POST['ref_mobile']) ? trim($_POST['ref_mobile']) : '';
				$ref_name = isset($_POST['ref_name']) ? trim($_POST['ref_name']) : '';
				if ($ref_name === '' && $ref_mobile !== '') {
					$refUser = $this->common->getSingleRecordByFieldName(array('phone' => $ref_mobile), 'users');
					if ($refUser) {
						$ref_name = trim($refUser['first_name'] . ' ' . $refUser['middle_name'] . ' ' . $refUser['last_name']);
					}
				}

				$plan_id = (int) $_POST['membership_plan'];
				$getprice = $this->common->getSingleRecordByFieldName(array('id' => $plan_id, 'status' => '1'), 'membership');
				$price = $getprice ? $getprice['price'] : '0';

				// Persist form data with membership_id = 0 so membership is NOT allocated
				// until payment is completed or manually confirmed by admin via Payment ID.
				$insertdata = array(
					'first_name' => $_POST['first_name'],
					'middle_name' => $_POST['middle_name'],
					'last_name' => $_POST['last_name'],
					'father_husband_name' => $_POST['father_husband_name'],
					'email' => $_POST['email'],
					'phone' => $mobile,
					'dob' => $dob,
					'gender' => $_POST['gender'],
					'married_status' => $_POST['married_status'],
					'address' => $_POST['address'],
					'city' => $_POST['city'],
					'district' => $_POST['district'],
					'state' => '1',
					'post_name' => $_POST['post_name'],
					'name_of_diparment' => $_POST['name_of_diparment'],
					'service_category' => $_POST['service_category'],
					'post_type' => $_POST['post_type'],
					'service_status' => $_POST['service_status'],
					'office_address' => $_POST['office_address'],
					'office_city' => $_POST['office_city'],
					'office_district' => $_POST['office_district'],
					'office_state' => '1',
					'oath_promise' => $_POST['oath_promise'],
					'ref_name' => $ref_name,
					'ref_mobile' => $ref_mobile,
					'image' => $image,
					'membership_id' => 0,
					'membership_price' => $plan_id,
					'membership_join_date' => '0000-00-00',
					'payment_id' => '',
					'password' => '',
					'upload_recipt' => '',
					'status' => '1',
					'verify' => '0',
					'role' => 'User',
				);

				if ($draftUser) {
					$this->common->update($draftUser['id'], $insertdata, 'users');
					$saved_user_id = (int) $draftUser['id'];
				} else {
					$saved_user_id = (int) $this->common->insert('users', $insertdata);
				}

				if ($saved_user_id > 0) {
					$this->session->set_userdata('pending_registration_user_id', $saved_user_id);
					$output['status'] = true;
					$output['user_id'] = $saved_user_id;
					$output['msg'] = 'Your details have been saved! Membership is not allocated yet and will be activated after payment confirmation.';
					$output['price'] = $price;
					$output['data'] = $insertdata;
				} else {
					$output['msg'] = 'Unable to save your form details. Please try again.';
				}
			} else {
				if ((int) $checkAlredyRegistermobile['membership_id'] === 0) {
					$output['msg'] = 'Your details for this mobile number are already saved and awaiting payment confirmation. Please contact admin with your Payment ID if payment has been made.';
				} else {
					$output['msg'] = 'This number has been already registered';
				}
			}
		} else {
			$output['msg'] = 'Opps somthing wrong!';
		}

		echo json_encode($output);
	}


	private function lifetimeMembership($insertdata='')
	{
		
		
		$insert_id = $this->common->insert('users' ,  $insertdata);
		$getprice = 	$this->common->getSingleRecordByFieldName(array('id' =>$insertdata['membership_id']), 'membership');
					$membership = array(
					'price' => $getprice['price'], 
					'membership_id' => $insertdata['membership_id'], 
					'user_id' => $insert_id, 
					'membership_status' =>'Active',
					'type' =>'Lifetime',
					'membership_date' =>current_date(),
					'membership_expiry_date' => NULL,
					);
					$membership_id =  $this->common->insert('user_membership' , $membership);

					$updatemembership_id = array();
					$updatemembership_id['membership_id'] = $membership_id;
					$this->common->update($insert_id , $updatemembership_id , 'users');

					return true;

	}
	

	public function updatesucesspaymentstatus()
	{
		$output = array();
		$output['status'] = false;
		$output['data'] = '';
		$output['msg'] = '';

		$payment_id = isset($_POST['payment_id']) ? trim($_POST['payment_id']) : '';
		$plan_id = isset($_POST['membership_id']) ? (int) $_POST['membership_id'] : 0;
		$posted_user_id = isset($_POST['user_id']) ? (int) $_POST['user_id'] : 0;
		$userdata = (isset($_POST['userdata']) && is_array($_POST['userdata'])) ? sanitize_member_identity_fields($_POST['userdata']) : array();

		if ($payment_id !== '' && ($posted_user_id > 0 || !empty($userdata))) {
			$verification = verify_razorpay_payment($payment_id);
			if (empty($verification['status'])) {
				$output['msg'] = '<div class="relative p-4 border border-red-500 rounded text-red-700 bg-red-50 font-semibold shadow-md my-2" role="alert">Payment verification failed (' . htmlspecialchars($verification['error']) . '). Your form data is saved — please share Payment ID <b>' . htmlspecialchars($payment_id) . '</b> with the admin for manual confirmation.</div>';
				echo json_encode($output);
				return;
			}

			$target_user_id = 0;
			$session_draft_id = (int) $this->session->userdata('pending_registration_user_id');

			if ($posted_user_id > 0) {
				$candidate = $this->common->getSingleRecordByFieldName(
					array('id' => $posted_user_id, 'role' => 'User', 'membership_id' => 0),
					'users'
				);
				if ($candidate && ($session_draft_id === $posted_user_id || (!empty($userdata['phone']) && $candidate['phone'] === $userdata['phone']))) {
					$target_user_id = (int) $candidate['id'];
				}
			}

			if ($target_user_id === 0 && !empty($userdata['phone'])) {
				$candidate = $this->common->getSingleRecordByFieldName(
					array('phone' => $userdata['phone'], 'role' => 'User', 'membership_id' => 0, 'verify !=' => '2'),
					'users'
				);
				if ($candidate) {
					$target_user_id = (int) $candidate['id'];
				}
			}

			if ($target_user_id === 0 && !empty($userdata)) {
				unset($userdata['id'], $userdata['membership_id']);
				$userdata['membership_id'] = 0;
				$userdata['membership_price'] = $plan_id;
				$userdata['ref_name'] = isset($_POST['ref_name']) ? $_POST['ref_name'] : '';
				$userdata['ref_mobile'] = isset($_POST['ref_mobile']) ? $_POST['ref_mobile'] : '';
				$userdata['payment_id'] = '';
				$userdata['membership_join_date'] = '0000-00-00';
				$userdata['password'] = isset($userdata['password']) ? $userdata['password'] : '';
				$userdata['upload_recipt'] = isset($userdata['upload_recipt']) ? $userdata['upload_recipt'] : '';
				$userdata['image'] = isset($userdata['image']) ? $userdata['image'] : '';
				$userdata['status'] = '1';
				$userdata['verify'] = '0';
				$userdata['role'] = 'User';
				$target_user_id = (int) $this->common->insert('users', $userdata);
			}

			if ($target_user_id <= 0) {
				$output['msg'] = '<div class="relative p-4 border border-red-500 rounded text-red-700 bg-red-50 font-semibold shadow-md my-2" role="alert">Sorry! Your form could not be linked. Please share Payment ID <b>' . htmlspecialchars($payment_id) . '</b> with the admin.</div>';
				echo json_encode($output);
				return;
			}

			if ($plan_id <= 0) {
				$existingUser = $this->common->getSingleRecordByFieldName(array('id' => $target_user_id), 'users');
				$plan_id = $existingUser ? (int) $existingUser['membership_price'] : 0;
			}

			$allocation = $this->common->allocate_membership_from_payment(
				$target_user_id,
				$plan_id,
				$payment_id,
				$verification['data']
			);

			if (!empty($allocation['status'])) {
				$this->session->unset_userdata('pending_registration_user_id');
				$output['status'] = true;
				$output['msg'] = '<div class="relative p-4 border border-green-500 rounded text-green-700 bg-green-50 font-semibold shadow-md my-2" role="alert">Congratulations! Your form has been submmited and sent to approval. Download your receipt <a href="' . base_url("home/pdf_m/" . $target_user_id) . '" class="text-blue-600 underline">here</a> </div>';
			} else {
				$output['msg'] = '<div class="relative p-4 border border-red-500 rounded text-red-700 bg-red-50 font-semibold shadow-md my-2" role="alert">' . htmlspecialchars($allocation['msg']) . ' (Payment ID: <b>' . htmlspecialchars($payment_id) . '</b>)</div>';
			}
		} else {
			$output['msg'] = '<div class="relative p-4 border border-red-500 rounded text-red-700 bg-red-50 font-semibold shadow-md my-2" role="alert">
   Sorry! Your form has not been submitted due to "Put reason here e.g. Server Down/Incorrect Information". Please try again.</div>';
		}

		echo json_encode($output);
	}


public function updatefaildpaymentstatus()
	{
		$output = array();
		$output['status'] = false;
		$output['data'] = '';
		$output['msg'] = '';
		if(
			(isset($_POST['userid']) && !empty($_POST['userid'])) &&
			(isset($_POST['payment_id']) && !empty($_POST['payment_id']))
		) {
			$updatedaa = array(
			'payment_id' => $_POST['payment_id'], 
			'payment_status' =>'Not Complete', 

			);
			$this->common->update($_POST['userid'] , $updatedaa , 'users');
			$output['status'] = true;
			$output['msg'] = 'Payment Status Update';
		}else
		{
			$output['msg'] = 'Opps somthing wrong!';
		}
		echo json_encode($output);
	}


public function checkref()
	{
		$output = array();
		$output['status'] = false;
		$output['data'] = '';
		$output['msg'] = '';
		if((isset($_POST['ref_mobile']) && !empty($_POST['ref_mobile']))) {
			$checkmobile = $this->common->getSingleRecordByFieldName(array('phone' => $_POST['ref_mobile'], 'membership_id >' => 0, 'verify !=' => '2'), 'users');
			if ($checkmobile) {
				$allmembership = $this->common->getAllRecordsByFieldName(array('status'=>'1') , $table='membership' , 'price ASC');
				$output['status'] = true;
				$output['data'] = $this->load->view('site/section/membership-form' , array('membership_list'=> $allmembership) , true);
				$output['msg'] = '<div class="relative p-4 border border-green-500 rounded text-green-700 bg-green-50 font-semibold shadow-md my-2" role="alert">Your reference is available. Please fill the following form. </div>';
			}else
			{
				$output['msg'] = ' <div class="relative p-4 border border-red-500 rounded text-red-700 bg-red-50 font-semibold shadow-md my-2" role="alert">
                        This Mobile number is not available. Please ask to your reference to get registered number and try again.</div>';
			}	
		}else
		{
			$output['msg'] = 'Opps somthing wrong!';
		}
		echo json_encode($output);
	}



}

