<?php
class Scan extends CI_controller{
	public function __construct(){
		parent:: __construct();
		$this->load->model('model_transaksi');
		}
		
	public function viewscanreceiving($barcode_receiving=null){
		$data['barcode_receiving']=$barcode_receiving;
		$data['detail'] = $this->m_scan->fetchdata();
		$this->template->load('template1', 'view_scan', $data);
	}
	
	public function viewscanshipping($barcode_shipping=null){
		$data['barcode_shipping']=$barcode_shipping;
		$data['detail1'] = $this->m_scan->fetchdata1();
		$this->template->load('template1', 'view_scan1', $data);
	}
	
	public function getscan(){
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

		$date=date('Y-m-d H:i:s');
		$date_kemarin=date('Y-m-d',strtotime("-1 day"));

		

		// $field=array('*');
		$stok = $this->model_transaksi->custom_query("select * from stok where date_format(date,'%Y-%m-%d %H:%i:%s') between '$start_date' and '$end_date' limit 1");
		if($stok->num_rows()>0){
			 foreach($stok->result() as $row){
					$stock_awal= $row->stock_awal;
					$receiving=$row->receiving;
					$shipping=$row->shipping;
					$stock_akhir=$row->stock_akhir;
					$date=$row->date;
				}
		}else{
			$stok = $this->model_transaksi->custom_query("select * from stok where date_format(date,'%Y-%m-%d %H:%i:%s') between '$start_date_before' and '$end_date_before' limit 1");
			 foreach($stok->result() as $row){
					$stok_awal= $row->stock_akhir;
				}
			$data_stok = array(
				'stock_awal' => $stok_awal,		
				'receiving' => 0,
				'actual'=>0,
				'shipping' => 0,
				'stock_akhir' => $stok_awal,
				'date'=>$date,
				'time'=>"00:00:00"
			);

			$q = $this->model_transaksi->insert('stok', $data_stok);
		}		
		if(isset($_POST['barcode'])){
		$id=$_POST['barcode'];
				if(substr($id,0,1)=='R'){
								$original_barcode=$this->m_scan->getoriginalbarcode($id);
								$barcode_receiving=$this->m_scan->getbarcodereceiving($id);
								$barcode_shipping=$this->m_scan->getbarcodeshipping($id);
								$brand=$this->m_scan->getbrand($id);
								$color=$this->m_scan->getcolor($id);
								$size=$this->m_scan->getsize($id);
								$four_digit=$this->m_scan->getfourdigit($id);
								$unit=$this->m_scan->getunit($id);
								$quantity=$this->m_scan->getquantity($id);
								$customer=$this->m_scan->getcustomer($id);
								$cust_model=$this->m_scan->getcustmodel($id);
								$model_code=$this->m_scan->getmodelcode($id);
								$tooling_code=$this->m_scan->gettoolingcode($id);
								$this->m_scan->generatereceiving($original_barcode, $barcode_receiving, $barcode_shipping, $brand, $color, $size, $four_digit, $unit, $quantity, $customer, $cust_model, $model_code, $tooling_code);
								
								$now=date('Y-m-d');

								$stok = $this->model_transaksi->custom_query("select * from stok where date_format(date,'%Y-%m-%d %H:%i:%s') between '$start_date' and '$end_date' limit 1");
								 foreach($stok->result() as $row){
										$stock_akhir= $row->stock_akhir;
									};

								$data = array(
									'receiving'=>$receiving+$quantity,
									'stock_akhir'=>$stock_akhir+$quantity
								);
								if($tanggal<=$date1 && $tanggal>=$start){
								$qw = $this->model_transaksi->update("stok", $data, "date_format(date,'%Y-%m-%d %H:%i:%s') between '$start_date' and '$end_date'");
								}else{
									$qw = $this->model_transaksi->update("stok", $data, "date_format(date,'%Y-%m-%d %H:%i:%s') between '$start_date' and '$end_date'");
								}	
								redirect('scan/viewscanreceiving/'.$barcode_receiving);

						}else{
								$original_barcode=$this->m_scan->getoriginalbarcode($id);
								$barcode_receiving=$this->m_scan->getbarcodereceiving($id);
								$barcode_shipping=$this->m_scan->getbarcodeshipping($id);
								$brand=$this->m_scan->getbrand($id);
								$color=$this->m_scan->getcolor($id);
								$size=$this->m_scan->getsize($id);
								$four_digit=$this->m_scan->getfourdigit($id);
								$unit=$this->m_scan->getunit($id);
								$quantity=$this->m_scan->getquantity($id);
								$customer=$this->m_scan->getcustomer($id);
								$cust_model=$this->m_scan->getcustmodel($id);
								$model_code=$this->m_scan->getmodelcode($id);
								$tooling_code=$this->m_scan->gettoolingcode($id);
								$this->m_scan->generateshipping($original_barcode, $barcode_receiving, $barcode_shipping, $brand, $color, $size, $four_digit, $unit, $quantity, $customer, $cust_model, $model_code, $tooling_code);
								$tanggal=date('Y-m-d');

								$stok = $this->model_transaksi->custom_query("select * from stok where date_format(date,'%Y-%m-%d %H:%i:%s') between '$start_date' and '$end_date' limit 1");
								 foreach($stok->result() as $row){
										$stock_akhir= $row->stock_akhir;
									};
									
								$data = array(
									'shipping'=>$shipping+$quantity,
									'stock_akhir'=>$stock_akhir-$quantity
								);
								if($tanggal<=$date1 && $tanggal>=$start){
								$qw = $this->model_transaksi->update("stok", $data, "date_format(date,'%Y-%m-%d %H:%i:%s') between '$start_date' and '$end_date'");
								}else{
									$qw = $this->model_transaksi->update("stok", $data, "date_format(date,'%Y-%m-%d %H:%i:%s') between '$start_date' and '$end_date'");
								}
								redirect('scan/viewscanshipping/'.$barcode_shipping);
						}
				}else{
					$data['detail'] = $this->m_scan->fetchdata();
					$this->template->load('template1', 'view_scan', $data);
				}
			
		}
}