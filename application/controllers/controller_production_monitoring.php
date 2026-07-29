<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class controller_production_monitoring extends ci_controller{
    public function __construct(){
		parent:: __construct();

		$this->load->model(['model_receiving']);
		$this->load->library('datatables');
	}

    public function index($department){
		$data['title']=strlen($department) <= 3 ? strtoupper($department) : ucwords($department);
        $data['detail_production_department_shift']=$this->model_receiving->get_chart_department_shift_by_department($data['title']);
        $this->load->view('view_dashboard_production_monitoring', $data);
    }
	
	public function get_data_department($department){
		$department_name=strlen($department) <= 3 ? strtoupper($department) : ucwords($department);
		$input=json_decode(file_get_contents('php://input'), true);
		$data_receiving_department_length=$_GET['data-receiving-length'] ?? 10;
        $data_receiving_department_page=$_GET['data-receiving-page'] ?? 1;
        $data_receiving_department_search=$_GET['data-receiving-search'] ?? '';
        $data_receiving_department_filter_column=$_GET['data-receiving-filter-column'] ?? '';
        $data_receiving_department_filter_direction=$_GET['data-receiving-filter-direction'] ?? '';
        $data_department_shift=$input['data_receiving'] ?? [];
        $data_department_receiving_information_table=$input['data_department_receiving_information_table'] ?? [];
		$count_department_shift=$input['count_department_shift'] ?? [];
	
		$get_count_department_shift=$this->model_receiving->get_chart_department_shift_by_department($department_name);
		$get_data_department_shift=$this->model_receiving->get_receiving_by_department($department_name,$data_receiving_department_search,$data_receiving_department_length,$data_receiving_department_page,$data_receiving_department_filter_column,$data_receiving_department_filter_direction);
		$get_data_department_shift_information=$this->model_receiving->get_receiving_by_department_information_table($department_name,$data_receiving_department_search,$data_receiving_department_length,$data_receiving_department_page);

		if(empty($count_department_shift) || json_encode($count_department_shift) != json_encode($get_count_department_shift)) $data['count_department_shift']=$get_count_department_shift;
		if(empty($data_department_shift) || json_encode($data_department_shift) != json_encode($get_data_department_shift)) $data['data_department_receiving']=$get_data_department_shift;
		if(empty($data_department_receiving_information_table) || json_encode($data_department_receiving_information_table) != json_encode($get_data_department_shift_information)) $data['data_department_receiving_information_table']=$get_data_department_shift_information;

		if(!empty($data)) echo json_encode($data);
    }
	
	public function print_department_shift($username){
		$shift=$this->input->get('shift');
		$department=$this->input->get('department');
		$file_date=date('d-m-Y');
		$data['detail']=$this->model_receiving->get_receiving_size_by_username($username);
		$data['shift']=$shift;
		$data['department']=$department;
		$data['username']=$username;
		
		$file_name="{$file_date}_Shift_" . strtoupper($department) . "_" . ucfirst($shift);
		header("Content-type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename={$file_name}.xls");
		header("Expires: 0");
		header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
		$this->load->view('document_excel_department_shift', $data);
	}
}