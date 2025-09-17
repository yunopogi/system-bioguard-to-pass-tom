<?php 

class MY_Controller extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
	}
}

class Admin_Controller extends MY_Controller 
{
	var $permission = array();

	public function __construct() 
	{
		parent::__construct();

		$group_data = array();

		// Check if the user is logged in
		if(empty($this->session->userdata('logged_in'))) {
			$session_data = array('logged_in' => FALSE);
			$this->session->set_userdata($session_data);
		} 
		else {
			$user_id = $this->session->userdata('id');
			$this->load->model('model_groups');
			$group_data = $this->model_groups->getUserGroupByUserId($user_id);

			// Safe unserialization with fallback to empty array
			$permissions = isset($group_data['permission']) ? @unserialize($group_data['permission']) : [];

			if (!is_array($permissions)) {
				$permissions = [];
			}

			$this->data['user_permission'] = $permissions;
			$this->permission = $permissions;
		}
	}

	public function logged_in()
	{
		$session_data = $this->session->userdata();
		if($session_data['logged_in'] == TRUE) {
			redirect('dashboard', 'refresh');
		}
	}

	public function not_logged_in()
	{
		$session_data = $this->session->userdata();
		if($session_data['logged_in'] == FALSE) {
			redirect('auth/login', 'refresh');
		}
	}

	public function render_template($page = null, $data = array())
	{
		// Merge controller-wide data with specific view data
		$data = array_merge($data, $this->data);

		$this->load->view('templates/header', $data);
		$this->load->view('templates/header_menu', $data);
		$this->load->view('templates/side_menubar', $data);
		$this->load->view($page, $data);
		$this->load->view('templates/footer', $data);
	}

	public function company_currency()
	{
		$this->load->model('model_company');
		$company_currency = $this->model_company->getCompanyData(1);
		$currencies = $this->currency();

		$currency = '';
		foreach ($currencies as $key => $value) {
			if($key == $company_currency['currency']) {
				$currency = $value;
			}
		}

		return $currency;
	}

	public function currency()
	{
		return array(
			// ... (currency list unchanged for brevity)
			'USD' => '&#36;',
			'EUR' => '&#8364;',
			'GBP' => '&#163;',
			// add others as needed
		);
	}
}
