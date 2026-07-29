<?php
class Stock_monitoring extends CI_controller{	
	public $model = NULL;
	
	public function __construct(){
		parent::__construct();
		
	$this->load->model('sm_model');
	$this->load->model('model_transaksi');
	$this->model =$this->sm_model;
	}
	
	public function index(){
	$this->read();
	}

	public function report(){
	$tanggal="";
	$bulan="";
	$tahun=	"";
	$tipe=	"";

	if (isset($_POST['btnSubmit'])) {
		$tanggal=$_POST['tanggal'];
		$bulan=$_POST['bulan'];
		$tahun=	$_POST['tahun'];
		$tipe=	$_POST['tipe'];
		if($tipe=="receiving"){
			$data['detail'] = $this->model_transaksi->custom_query("select * from receiving where date_format(date_time,'%Y')='$tahun' and date_format(date_time,'%m')='$bulan' and date_format(date_time,'%d')='$tanggal'")->result();
			


		}elseif ($tipe="shipping") {
			$data['detail'] = $this->model_transaksi->custom_query("select * from shipping where date_format(date_time,'%Y')='$tahun' and date_format(date_time,'%m')='$bulan' and date_format(date_time,'%d')='$tanggal'")->result();

		}
	}else{
		$data['detail'] = $this->model_transaksi->custom_query("select * from shipping")->result();	
	}
	$data['tanggal']=$tanggal;
	$data['bulan']=$bulan;
	$data['tahun']=	$tahun;
	$data['tipe']=	$tipe;
	$this->template->load('template1', 'daily_report', $data);
	}

	public function ekspor($tanggal,$bulan,$tahun,$tipe){

		if($tipe=="receiving"){
			$data['detail'] = $this->model_transaksi->custom_query("select * from receiving where date_format(date_time,'%Y')='$tahun' and date_format(date_time,'%m')='$bulan' and date_format(date_time,'%d')='$tanggal'")->result();
			


		}elseif ($tipe="shipping") {
			$data['detail'] = $this->model_transaksi->custom_query("select * from shipping where date_format(date_time,'%Y')='$tahun' and date_format(date_time,'%m')='$bulan' and date_format(date_time,'%d')='$tanggal'")->result();
		}	
		$file_name = "Laporan Stok.xls";
	    header("Content-type: application/vnd.ms-excel");
	    header("Content-Disposition: attachment; filename={$file_name}");
	    header("Expires: 0");
	    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	    $this->load->view('laporan_stok',$data);
	}
	
	public function create() {
		$this->form_validation->set_rules('original_barcode', 'original_barcode', 'trim|required|alpha_numeric');
		$this->form_validation->set_rules('barcode_receiving', 'barcode_receiving', 'trim|required|alpha_numeric');
		$this->form_validation->set_rules('barcode_shipping', 'barcode_shipping', 'trim|required|alpha_numeric');
		$this->form_validation->set_rules('brand', 'brand', 'trim|required');
		$this->form_validation->set_rules('color', 'color', 'trim|required');
		$this->form_validation->set_rules('size', 'size', 'trim|required|alpha_numeric|is_natural_no_zero');
		$this->form_validation->set_rules('four_digit', 'four_digit', 'trim|required|alpha_numeric');
		$this->form_validation->set_rules('unit', 'unit', 'trim|required|alpha');
		$this->form_validation->set_rules('quantity', 'quantity', 'trim|required|numeric|is_natural_no_zero');
		$this->form_validation->set_rules('customer', 'customer', 'trim|required');
		$this->form_validation->set_rules('cust_model', 'cust_model', 'trim|required');
		$this->form_validation->set_rules('model_code', 'model_code', 'trim|required');
		$this->form_validation->set_rules('tooling_code', 'tooling_code', 'trim|required|numeric');
		$this->form_validation->set_error_delimiters('<div class="alert alert-danger"><li>','</li></div>');
		
		if($this->form_validation->run() != false) {
		
	if (isset($_POST['btnSubmit'])) {
			$this->model->original_barcode=$_POST['original_barcode'];
			$this->model->barcode_receiving=$_POST['barcode_receiving'];
			$this->model->barcode_shipping=$_POST['barcode_shipping'];
			$this->model->brand=$_POST['brand'];
			$this->model->color=$_POST['color'];
			$this->model->size=$_POST['size'];
			$this->model->four_digit=$_POST['four_digit'];
			$this->model->unit=$_POST['unit'];
			$this->model->quantity=$_POST['quantity'];
			$this->model->customer=$_POST['customer'];
			$this->model->cust_model=$_POST['cust_model'];
			$this->model->model_code=$_POST['model_code'];
			$this->model->tooling_code=$_POST['tooling_code'];
			$this->model->insert();
			echo "FORM VALIDATION OKE";
			redirect('http://localhost/hskpro/index.php/stock_monitoring');
		}else{
			$this->template->load('template', 'master_create_view',['model'=>$this->model]);
		}
		
	}else{
			$this->template->load('template', 'master_create_view',['model'=>$this->model]);
	}
}
 	public function print_excel_master(){
		header("Content-type=appalication/vnd.ms.excel");
		header("Content-disposition: attachment; filename=Master Data.xls");
		$rows=$this->model->read();
		$this->load->view('master_excel_view',['rows'=>$rows]);
	}
	
	public function read() {
		$rows=$this->model->read();
		$this->template->load('template', 'master_read_view',['rows'=>$rows]);
	}
	
	public function master() {
		$rows=$this->model->read();
		$this->template->load('template1', 'master_read_view',['rows'=>$rows]);
	}
	
	public function update($id) {
		$this->form_validation->set_rules('original_barcode', 'original_barcode', 'trim|required|alpha_numeric');
		$this->form_validation->set_rules('barcode_receiving', 'barcode_receiving', 'trim|required|alpha_numeric');
		$this->form_validation->set_rules('barcode_shipping', 'barcode_shipping', 'trim|required|alpha_numeric');
		$this->form_validation->set_rules('brand', 'brand', 'trim|required');
		$this->form_validation->set_rules('color', 'color', 'trim|required');
		$this->form_validation->set_rules('size', 'size', 'trim|required|alpha_numeric|is_natural_no_zero');
		$this->form_validation->set_rules('four_digit', 'four_digit', 'trim|required|alpha_numeric');
		$this->form_validation->set_rules('unit', 'unit', 'trim|required|alpha');
		$this->form_validation->set_rules('quantity', 'quantity', 'trim|required|numeric|is_natural_no_zero');
		$this->form_validation->set_rules('customer', 'customer', 'trim|required');
		$this->form_validation->set_rules('cust_model', 'cust_model', 'trim|required');
		$this->form_validation->set_rules('model_code', 'model_code', 'trim|required');
		$this->form_validation->set_rules('tooling_code', 'tooling_code', 'trim|required|numeric');
		$this->form_validation->set_error_delimiters('<div class="alert alert-danger"><li>','</li></div>');
		
		//if($this->form_validation->run() != false) {
        if (isset($_POST['btnSubmit'])) {
			$this->model->original_barcode=$_POST['original_barcode'];
			$this->model->barcode_receiving=$_POST['barcode_receiving'];
			$this->model->barcode_shipping=$_POST['barcode_shipping'];
			$this->model->brand=$_POST['brand'];
			$this->model->color=$_POST['color'];
			$this->model->size=$_POST['size'];
			$this->model->four_digit=$_POST['four_digit'];
			$this->model->unit=$_POST['unit'];
			$this->model->quantity=$_POST['quantity'];
			$this->model->customer=$_POST['customer'];
			$this->model->cust_model=$_POST['cust_model'];
			$this->model->model_code=$_POST['model_code'];
			$this->model->tooling_code=$_POST['tooling_code'];
			$this->model->update();
			echo "FORM VALIDATION OKE";
			redirect('http://localhost/hskpro/index.php/stock_monitoring');
		}else{
                    $query= $this->db->query("SELECT * FROM master_database WHERE original_barcode='$id'");
                    $row = $query->row();
                    $this->model->original_barcode=$row->original_barcode;
                    $this->model->barcode_receiving=$row->barcode_receiving;
					$this->model->barcode_shipping=$row->barcode_shipping;
					$this->model->brand=$row->brand;
					$this->model->color=$row->color;
					$this->model->size=$row->size;
					$this->model->four_digit=$row->four_digit;
					$this->model->unit=$row->unit;
					$this->model->quantity=$row->quantity;
					$this->model->customer=$row->customer;
					$this->model->cust_model=$row->cust_model;
					$this->model->model_code=$row->model_code;
					$this->model->tooling_code=$row->tooling_code;
					$this->template->load('template', 'master_update_view',['model'=>$this->model]);
		}
	//}else{
					//$query= $this->db->query("SELECT * FROM coa WHERE no_akun='$id'");
                    //$row = $query->row();
                    //$this->model->no_akun=$row->no_akun;
                    //$this->model->nama_akun=$row->nama_akun;
					//$this->model->header_akun=$row->header_akun;
					//$this->model->saldo_awal=$row->saldo_awal;
					//$this->model->saldo_akhir=$row->saldo_akhir;
					//$this->template->load('template', 'master_update_view',['model'=>$this->model]);
		//}
	}
	
	public function delete($id) {
		$this->model->original_barcode = $id;
		$this->model->delete();
		redirect('stock_monitoring');

	}

	public function dashboard(){
		// $start_date=date('Y-m-d');
		// $start_date2=date('Y-m-d 08:00:00',strtotime('-1 day'));
		// $end_date=date('Y-m-d 07:59:59',strtotime('+1 day'));
		// $end_date2=date('Y-m-d 07:59:59');
		$tanggal=date('Y-m-d H:i:s');

		$date1=date('Y-m-d 23:59:59');
		$date2=date('Y-m-d 00:00:00');

		$start=date('Y-m-d 06:30:00');

		if($tanggal<=$date1 && $tanggal>=$start){
			$start_date=date('Y-m-d 06:30:00');
			$end_date=date('Y-m-d 06:29:59',strtotime("+1 day"));

			$start_date_before=date('Y-m-d 06:30:00',strtotime("-1 day"));
			$end_date_before=date('Y-m-d 06:29:59');
		}elseif ($tanggal>=$date2 && $tanggal<=$start) {
			$start_date=date('Y-m-d 06:30:00',strtotime("-1 day"));
			$end_date=date('Y-m-d 06:29:59');

			$start_date_before=date('Y-m-d 06:30:00',strtotime("-2 day"));
			$end_date_before=date('Y-m-d 06:29:59',strtotime("-1 day"));
		}

		$tanggal=date('G');
		$date_now=date('Y-m-d');
		$date_yesterday=date('Y-m-d',strtotime("-1 day"));

		
		$data['stock_awal']=$this->model_transaksi->custom_query("select stock_akhir as stock_akhir from stok WHERE date_format(date,'%Y-%m-%d %H:%i:%s') between '$start_date_before' and '$end_date_before' limit 1")->row()->stock_akhir;
		$data['receiving']=$this->model_transaksi->custom_query("select sum(quantity) as jml from receiving WHERE date_format(date_time,'%Y-%m-%d %H:%i:%s') between '$start_date' and '$end_date'")->row()->jml;
		$data['actual']=$data['stock_awal']+$data['receiving'];
		$data['shipping']=$this->model_transaksi->custom_query("select sum(quantity) as jml_shipping from shipping WHERE date_format(date_time,'%Y-%m-%d %H:%i:%s') between '$start_date' and '$end_date'")->row()->jml_shipping;
		$data['stock_akhir']=$data['actual']-$data['shipping'];		

		

		$data['result_receiving']=$this->model_transaksi->custom_query("select * from receiving order by date_time desc limit 5");
		$data['result_shipping']=$this->model_transaksi->custom_query("select * from shipping order by date_time desc limit 5");
		$this->template->load('template1','dashboard',$data);
	}

	public function export() {
    $file_name = "Laporan Stok.xls";
    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename={$file_name}");
    header("Expires: 0");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    $data = array(
      // define your selfe
    );
    $this->load->view("view_name", $data);
  	}
}