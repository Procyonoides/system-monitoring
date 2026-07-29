<?php
class model_monitoring extends ci_model{
	public $original_barcode;
	public $barcode_receiving;
	public $barcode_shipping;
	public $brand;
	public $color;
	public $size;
	public $four_digit;
	public $unit;
	public $quantity;
	public $production;
	public $model;
	public $model_code;
	public $item;
	public $date_time;
	public $stock;
	public $no;
	
	//array untuk menyimpan label dari masing-masing atribut
	public $labels=[];
	
	public function __construct(){
		parent::__construct();
		$this->labels=$this->_attributelabels();
		$this->load->database();	
	}
	
	public function insertr($date){
		$sql=sprintf("INSERT INTO data_receiving SELECT * FROM receiving WHERE date_time < '$date'");
		$this->db->query($sql);
	}
	
	public function inserts($date){
		$sql=sprintf("INSERT INTO data_shipping SELECT * FROM shipping WHERE date_time < '$date'");
		$this->db->query($sql);
	}
	
	public function insert($backup,$tipe,$date){
		$sql=sprintf("INSERT INTO $backup SELECT * FROM $tipe WHERE date_time < '$date'");
		$this->db->query($sql);
	}
	
	public function deleter($date){
		$sql=sprintf("DELETE FROM receiving WHERE date_time < '$date'");
		$this->db->query($sql);
	}
	
	public function deletes($date){
		$sql=sprintf("DELETE FROM shipping WHERE date_time < '$date'");
		$this->db->query($sql);
	}
	
	public function delete($tipe,$date){
		$sql=sprintf("DELETE FROM $tipe WHERE date_time < '$date'");
		$this->db->query($sql);
	}
	
	public function insert_duplicate($tipe,$tanggal1,$tanggal2){
		$sql=sprintf("INSERT INTO duplicate SELECT DISTINCT * FROM $tipe WHERE date_time BETWEEN '$tanggal1 07:00:00' AND '$tanggal2 06:59:59'");
		$this->db->query($sql);
	}
	
	public function delete_duplicate($tipe,$tanggal1,$tanggal2){
		$sql=sprintf("DELETE FROM $tipe WHERE date_time BETWEEN '$tanggal1 07:00:00' AND '$tanggal2 06:59:59'");
		$this->db->query($sql);
	}
	
	public function insert_record($tipe,$tanggal1,$tanggal2){
		$sql=sprintf("INSERT INTO $tipe SELECT * FROM duplicate WHERE date_time BETWEEN '$tanggal1 07:00:00' AND '$tanggal2 06:59:59'");
		$this->db->query($sql);
	}
	
	public function delete_record($tipe,$tanggal1,$tanggal2){
		$sql=sprintf("DELETE FROM duplicate WHERE date_time BETWEEN '$tanggal1 07:00:00' AND '$tanggal2 06:59:59'");
		$this->db->query($sql);
	}
	
	public function resets(){
		$sql=sprintf("UPDATE master_database SET stock = '0'");
		$this->db->query($sql);
	}
	
	//metode untuk menentukan label dari masing-masing atribut 	
	public function getcolor(){
		$this->db->select('color');
		$this->db->from('master_database');
		$this->db->group_by('color');
		$this->db->order_by('color', 'ASC');
		$query=$this->db->get();
		return $query->result_array();
	}
	
	public function getsize(){
		$this->db->select('size');
		$this->db->from('master_database');
		$this->db->group_by('size');
		$this->db->order_by('size', 'ASC');
		$query=$this->db->get();
		return $query->result_array();
	}
	
	public function getmodel(){
		$this->db->select('model,model_code');
		$this->db->from('master_database');
		$this->db->group_by('model');
		$this->db->group_by('model_code');
		$this->db->order_by('model', 'ASC');
		$query=$this->db->get();
		return $query->result_array();
	}
	
	public function getuser(){
		$this->db->select('id_user,position,username,password');
		$this->db->from('users');
		$query=$this->db->get();
		return $query->result_array();
	}
	
	public function _attributelabels(){
		return [
			'original_barcode'	=> 'Original Barcode',
			'barcode_receiving'	=> 'Barcode Receiving',
			'barcode_shipping'	=> 'Barcode Shipping',
			'brand'				=> 'Brand',
			'color'				=> 'Color',
			'size'				=> 'Size',
			'four_digit'		=> 'Four Digit',
			'unit'				=> 'Unit',
			'quantity'			=> 'Quantity',
			'production'		=> 'Production',
			'model'				=> 'Model',
			'model_code'		=> 'Model Code',
			'item'				=> 'Item',
			'stock'				=> 'Stock',
			'date_time'			=> 'Date Time',
			'scan_no'			=> 'Scan No',
			'username'			=> 'Username',
			'no'				=> 'No',
			'date'				=> 'Tanggal',
			'stock_awal'		=> 'Stok Awal',
			'receiving'			=> 'Receiving',
			'shipping' 			=> 'Shipping',
			'stock_akhir'		=> 'Stok Akhir'
		];
	}
	
	//get data for chartjs
	function get_data_daily(){
		$query=$this->db->query("SELECT TOP 7 CONVERT(VARCHAR, date, 23) AS Tanggal, receiving AS Receiving, shipping AS Shipping FROM stok ORDER BY date DESC"); 
		if($query->num_rows() > 0){
			foreach($query->result() as $data){
				$hasil[]=$data;
			}
			return $hasil;
		}
	}
	
	//create datatable barcode
	function get_all_barcode(){
		$this->datatables->select('original_barcode,brand,color,size,four_digit,unit,quantity,production,model,model_code,item,username,date_time,username_update,date_time_update,stock');
		$this->datatables->from('master_database');
		$this->datatables->add_column('view', '<a href="javascript:void(0);" class="edit_record btn btn-info btn-sm" data-barcode="$1"> <i class="fa fa-pencil"> Edit</i> </a> <a href="javascript:void(0);" class="delete_record btn btn-danger btn-sm" data-barcode="$1"> <i class="fa fa-trash-o"> Delete</i> </a>','original_barcode');
		return $this->datatables->generate();
	}
	
	//create datatable transaksi
	function get_all_trans(){
		$this->datatables->select('no,stock_awal,receiving,shipping,stock_akhir,date');
		$this->datatables->from('stok');
		$this->datatables->add_column('view', '<a href="javascript:void(0);" class="edit_record btn btn-info btn-sm" data-no="$1"> <i class="fa fa-pencil"> Edit</i> </a> <a href="javascript:void(0);" class="delete_record btn btn-danger btn-sm" data-no="$1"> <i class="fa fa-trash-o"> Delete</i> </a>','no');
		return $this->datatables->generate();
	}
	
	//create datatable record
	function get_all_record($tipe,$date1,$date2){
		$this->datatables->select('original_barcode,brand,color,size,four_digit,unit,quantity,production,model,model_code,item,date_time,scan_no,username,description');
		$this->datatables->from('"'.$tipe.'"');
		$this->datatables->where('date_time BETWEEN '.$date1.' AND '.$date2.'');
		$this->datatables->add_column('view', '<a href="javascript:void(0);" class="edit_record btn btn-info btn-sm" data-date="$1" data-scan="$2" data-user="$3"> <i class="fa fa-pencil"> Edit</i> </a> <a href="javascript:void(0);" class="delete_record btn btn-danger btn-sm" data-date="$1" data-scan="$2" data-user="$3"> <i class="fa fa-trash-o"> Delete</i> </a>','date_time,scan_no,username');
		return $this->datatables->generate();
	}
	
	//create datatable model
	function get_all_model(){
		$this->datatables->select('model_code,model');
		$this->datatables->from('list_model');
		$this->datatables->add_column('view', '<a href="javascript:void(0);" class="edit_record btn btn-info btn-sm" data-model_code="$1"> <i class="fa fa-pencil"> Edit</i> </a> <a href="javascript:void(0);" class="delete_record btn btn-danger btn-sm" data-model_code="$1"> <i class="fa fa-trash-o"> Delete</i> </a>','model_code');
		return $this->datatables->generate();
	}
	
	//create datatable size
	function get_all_size(){
		$this->datatables->select('size_code,size');
		$this->datatables->from('list_size');
		$this->datatables->add_column('view', '<a href="javascript:void(0);" class="edit_record btn btn-info btn-sm" data-size_code="$1"> <i class="fa fa-pencil"> Edit</i> </a> <a href="javascript:void(0);" class="delete_record btn btn-danger btn-sm" data-size_code="$1"> <i class="fa fa-trash-o"> Delete</i> </a>','size_code');
		return $this->datatables->generate();
	}
	
	//create datatable production
	function get_all_production(){
		$this->datatables->select('production_code,production');
		$this->datatables->from('list_production');
		$this->datatables->add_column('view', '<a href="javascript:void(0);" class="edit_record btn btn-info btn-sm" data-production_code="$1"> <i class="fa fa-pencil"> Edit</i> </a> <a href="javascript:void(0);" class="delete_record btn btn-danger btn-sm" data-production_code="$1"> <i class="fa fa-trash-o"> Delete</i> </a>','production_code');
		return $this->datatables->generate();
	}

	//create datatable item
	function get_all_item(){
		$this->datatables->select('item_code,item');
		$this->datatables->from('list_item');
		$this->datatables->add_column('view', '<a href="javascript:void(0);" class="edit_record btn btn-info btn-sm" data-item_code="$1"> <i class="fa fa-pencil"> Edit</i> </a> <a href="javascript:void(0);" class="delete_record btn btn-danger btn-sm" data-item_code="$1"> <i class="fa fa-trash-o"> Delete</i> </a>','item_code');
		return $this->datatables->generate();
	}

	//create datatable stock
	function get_all_stock() {
		$this->datatables->select('model,color,size,brand,item,production,status_production,percent,total');
		$this->datatables->from('vw_stock_summary');
		$this->datatables->add_column('status_production', '<span class="status_production_tag">$1</span>', 'status_production');
		$this->datatables->add_column('total', '<span class="total_tag">$1</span>', 'total');
		$this->datatables->add_column('percent', '<span class="percent_tag label bg-teal">$1 %</span>', 'percent');
		$this->datatables->where('total >', 0);
		return $this->datatables->generate();
	}
	
	//get data stock
	public function get_all_stock_with_paginate($tbPaginate, $tbLength, $tbSearch, $sortColumn, $sortDirection)
	{
		$offset=($tbPaginate - 1) * $tbLength;
		$sortDirection=strtoupper($sortDirection) === 'DESC' ? 'DESC' : 'ASC';
		if (empty($sortColumn)) {
			$sortColumn='model';
		}
		if ($sortColumn === 'percent') {
			$sortColumn = '[percent]';
		}
		$where="";
		if (!empty($tbSearch)) {
			$tbSearch=$this->db->escape_like_str($tbSearch);
			$where="WHERE 
				model LIKE '%$tbSearch%' OR
				color LIKE '%$tbSearch%' OR
				size LIKE '%$tbSearch%' OR
				brand LIKE '%$tbSearch%' OR
				item LIKE '%$tbSearch%' OR
				production LIKE '%$tbSearch%' OR
				status_production LIKE '%$tbSearch%'";
		}
		$query=$this->db->query("
			SELECT 
				model,
				color,
				size,
				brand,
				item,
				production,
				status_production,
				FORMAT([percent], '0.000') AS percent_value,
				total
			FROM vw_stock_summary
			$where
			ORDER BY $sortColumn $sortDirection
			OFFSET $offset ROWS
			FETCH NEXT $tbLength ROWS ONLY
		");
		$result = $query->result_array();
		foreach ($result as &$row) {
			$row['percent'] = '<span class="percent_tag label bg-teal">' . $row['percent_value'] . ' %</span>';
    		unset($row['percent_value']);
			$total = (int) $row['total'];
			$total_class = 'label bg-aqua';
			if ($total > 10000) {
				$total_class = 'label bg-red';
			} elseif ($total >= 5000 && $total <= 10000) {
				$total_class = 'label bg-yellow';
			} elseif ($total >= 1000 && $total < 5000) {
				$total_class = 'label bg-green';
			}
			$row['total'] = '<span class="total_tag ' . $total_class . '">' . number_format($total) . '</span>';
			$status = strtolower(trim($row['status_production']));
			if ($status === 'stop') {
				$row['status_production'] = '<span class="status_production_tag badge label-danger">' . strtoupper($row['status_production']) . '</span>';
			} elseif ($status === 'run') {
				$row['status_production'] = '<span class="status_production_tag badge label-success">' . strtoupper($row['status_production']) . '</span>';
			} else {
				$row['status_production'] = '<span class="status_production_tag badge label-secondary">' . strtoupper($row['status_production']) . '</span>';
			}
		}
		return $result;
	}

	//get data master 
	function get_master_database_with_paginate($tbPaginate, $tbLength, $tbSearch, $sortColumn, $sortDirection) {
		$offset=($tbPaginate - 1) * $tbLength;
		$sortDirection=strtoupper($sortDirection) === 'DESC' ? 'DESC' : 'ASC';
		if (empty($sortColumn)) {
			$sortColumn = 'date_time';
		}
		$where="";
		if (!empty($tbSearch)) {
			$tbSearch = $this->db->escape_like_str($tbSearch);
			$where = "WHERE 
				original_barcode LIKE '%$tbSearch%' OR
				color LIKE '%$tbSearch%' OR
				size LIKE '%$tbSearch%' OR
				quantity LIKE '%$tbSearch%' OR
				model LIKE '%$tbSearch%'";
		}
		$query=$this->db->query("
			SELECT original_barcode, brand, color, size, four_digit, unit, quantity, production, model, model_code, item, username, date_time,
				stock
			FROM master_database
			$where
			ORDER BY $sortColumn $sortDirection
			OFFSET $offset ROWS
			FETCH NEXT $tbLength ROWS ONLY
		");
		return $query;
	}

	//get data model color
	function get_model_color($model) {
		$query=$this->db->query("
			SELECT DISTINCT color 
			FROM master_database 
			WHERE model = " . $this->db->escape($model)
		);
		return $query;
	}

	//get data model color size
	function get_model_color_size($model, $color) {
		$query=$this->db->query("
			SELECT DISTINCT size 
			FROM master_database 
			WHERE model = " . $this->db->escape($model) . "
			AND color = " . $this->db->escape($color)
		);
		return $query;
	}

	//get master data by model color
	function get_master_data_by_model_color($model, $color) {
		$query=$this->db->query("
		SELECT original_barcode, model, color, size, quantity
		FROM master_database
		WHERE model = " . $this->db->escape($model) . "
		AND color = ". $this->db->escape($color));
		return $query;
	}
	
	//get data on menu stock
	function get_stock(){
		$query=$this->db->query("SELECT model, color, size, brand, item, production,
			CASE
			WHEN model IN (SELECT model FROM data_receiving WHERE date_time >= (SELECT CONVERT(VARCHAR, CONVERT(DATETIME, DATEADD(MONTH, -1, CONVERT(DATE, GETDATE()))), 23))) THEN 'RUN'
			ELSE 'STOP' END AS status_production,
			REPLACE(CAST(SUM(stock) * 100.0 / ISNULL(NULLIF((SELECT SUM(stock) FROM master_database), 0), 1) AS DECIMAL(10, 3)), '.', ',') AS 'percent',
			SUM(stock) AS total FROM master_database WHERE stock > '0' GROUP BY model, color, size, brand, item, production"); 
		return $query;	
	}
	
	//get data chart by shift 
	function get_chart_shift($yesterday){
		$query=$this->db->query("SELECT username,
			CAST(SUM(quantity) * 100.0 / (SELECT SUM(quantity) FROM data_receiving WHERE date_time > '".$yesterday."' AND description = 'INCOME' AND production = 'PT HSK JEPARA') AS DECIMAL(10, 0)) AS 'status',
			REPLACE(CAST(SUM(quantity) * 100.0 / (SELECT SUM(quantity) FROM data_receiving WHERE date_time > '".$yesterday."' AND description = 'INCOME' AND production = 'PT HSK JEPARA') AS DECIMAL(10, 2)), '.', ',') AS 'percent',
			SUM(quantity) AS 'total'
			FROM data_receiving
			WHERE date_time > '".$yesterday."' AND description = 'INCOME' AND production = 'PT HSK JEPARA'
			GROUP BY username ORDER BY username"); 
		return $query;	
	}
	
	//get data chart by department shift
	function get_chart_department_shift() {
		$sql = "
			WITH base AS (
				SELECT 
					username,
					quantity,
					date_time,
					CASE 
						WHEN username LIKE '%\_[A-Z]\_IN' ESCAPE '\' 
							THEN LEFT(username, LEN(username) - 5)
						WHEN username LIKE '%\_IN' ESCAPE '\' 
							THEN LEFT(username, LEN(username) - 3)
						ELSE username
					END AS department
				FROM receiving
				WHERE 
					description = 'INCOME'
					AND production = 'PT HSK REMBANG'
			),
			first_scans AS (
				SELECT 
					department,
					username,
					MIN(date_time) AS start_time
				FROM base
				GROUP BY department, username, CAST(date_time AS date)
			),
			ordered AS (
				SELECT 
					department,
					username,
					start_time,
					LEAD(start_time) OVER (PARTITION BY department ORDER BY start_time) AS next_start
				FROM first_scans
			),
			summary AS (
				SELECT 
					o.department,
					o.username,
					CONVERT(VARCHAR(19), o.start_time, 120) AS datetime_start,
					CONVERT(VARCHAR(19), ISNULL(o.next_start, GETDATE()), 120) AS datetime_end,
					SUM(b.quantity) AS total_quantity
				FROM ordered o
				JOIN base b
					ON b.department = o.department
					AND b.date_time >= o.start_time
					AND b.date_time < ISNULL(o.next_start, GETDATE())
				GROUP BY 
					o.department, o.username, o.start_time, o.next_start
			)
			SELECT s.*
			FROM summary s
			WHERE s.datetime_start = (
				SELECT MAX(s2.datetime_start)
				FROM summary s2
				WHERE s2.department = s.department 
				AND s2.username = s.username
			)
			ORDER BY s.department, s.username;
		";

		$result = $this->db->query($sql)->result_array();

		$data = [];
		foreach ($result as $row) {
			$dept = $row['department'];
			$datetime_start = $row['datetime_start'];
			$total_quantity = (int)$row['total_quantity'];

			$time = date('H:i', strtotime($datetime_start));
			if ($time >= '06:30' && $time < '12:00') {
				$shift = 'Pagi';
			} elseif ($time >= '12:00' && $time < '18:30') {
				$shift = 'Siang';
			} else {
				$shift = 'Malam';
			}

			if (!isset($data[$dept])) {
				$data[$dept] = [
					'Pagi'  => 0,
					'Siang' => 0,
					'Malam' => 0
				];
			}

			$data[$dept][$shift] = $total_quantity;
		}

		return $data;
	}
	
	//get data chart by specific department shift
	public function get_chart_department_shift_by_department($department) 
	{
		$sql = "
			WITH base AS (
				SELECT 
					username,
					quantity,
					date_time,
					CASE 
						WHEN username LIKE '%\_[A-Z]\_IN' ESCAPE '\' 
							THEN LEFT(username, LEN(username) - 5)
						WHEN username LIKE '%\_IN' ESCAPE '\' 
							THEN LEFT(username, LEN(username) - 3)
						ELSE username
					END AS department
				FROM receiving
				WHERE 
					description = 'INCOME'
					AND production = 'PT HSK REMBANG'
			)
			SELECT 
				department,
				username,
				SUM(quantity) AS total_quantity,
				MIN(date_time) AS first_scan,
				MAX(date_time) AS last_scan,
				COUNT(*) AS total_scans
			FROM base
			WHERE department = ?
			GROUP BY department, username
			ORDER BY username;
		";

		$result = $this->db->query($sql, [$department])->result_array();

		$shift_styles = [
			'Pagi'  => ['color' => 'bg-red', 'icon' => '<i class="ion ion-cube"></i>'],
			'Siang' => ['color' => 'bg-orange',  'icon' => '<i class="ion ion-cube"></i>'],
			'Malam' => ['color' => 'bg-primary', 'icon' => '<i class="ion ion-cube"></i>']
		];

		$data = [];
		foreach ($result as $row) {
			$dept = $row['department'];
			$datetime_start = $row['first_scan'];
			$total_quantity = (int)$row['total_quantity'];

			$time = date('H:i', strtotime($datetime_start));
			if ($time >= '06:30' && $time < '12:00') {
				$shift = 'Pagi';
			} elseif ($time >= '12:00' && $time < '18:30') {
				$shift = 'Siang';
			} else {
				$shift = 'Malam';
			}

			if (!isset($data[$dept])) {
				$data[$dept] = [
					'Pagi'  => ['total' => 0, 'color' => $shift_styles['Pagi']['color'], 'icon' => $shift_styles['Pagi']['icon']],
					'Siang' => ['total' => 0, 'color' => $shift_styles['Siang']['color'], 'icon' => $shift_styles['Siang']['icon']],
					'Malam' => ['total' => 0, 'color' => $shift_styles['Malam']['color'], 'icon' => $shift_styles['Malam']['icon']]
				];
			}

			$data[$dept][$shift]['total'] += $total_quantity;
		}

		return $data;
	}

	
	public function get_department_shift_with_paginate($department, $tbPaginate, $tbLength, $tbSearch, $sortColumn, $sortDirection)
	{
		$offset = ($tbPaginate - 1) * $tbLength;
		$sortDirection = strtoupper($sortDirection) === 'DESC' ? 'DESC' : 'ASC';
		if (empty($sortColumn)) {
			$sortColumn = 'date_time';
		}

		$whereSearch = '';
		if (!empty($tbSearch)) {
			$tbSearch = $this->db->escape_like_str($tbSearch);
			$whereSearch = "AND (
				d.original_barcode LIKE '%$tbSearch%' OR
				d.brand LIKE '%$tbSearch%' OR
				d.color LIKE '%$tbSearch%' OR
				d.size LIKE '%$tbSearch%' OR
				d.model LIKE '%$tbSearch%' OR
				d.description LIKE '%$tbSearch%'
			)";
		}

		$sql = "
			WITH DepartmentData AS (
				SELECT *,
					ROW_NUMBER() OVER (ORDER BY [date_time]) AS rn_asc,
					ROW_NUMBER() OVER (ORDER BY [date_time] DESC) AS rn_desc
				FROM [hsk_barcode].[dbo].[receiving]
				WHERE 
					CAST([date_time] AS DATE) = CAST(GETDATE() AS DATE)
					AND [username] LIKE ?
			),
			LastShift AS (
				SELECT TOP 1 [username]
				FROM DepartmentData
				ORDER BY [date_time] DESC
			),
			ShiftStart AS (
				SELECT MIN(rn_asc) AS start_rn
				FROM DepartmentData d
				CROSS JOIN LastShift ls
				WHERE d.[username] = ls.[username]
			),
			NextShiftStart AS (
				SELECT MIN(d.rn_asc) AS next_rn
				FROM DepartmentData d
				CROSS JOIN LastShift ls
				WHERE d.rn_asc > (SELECT start_rn FROM ShiftStart)
				AND d.[username] <> ls.[username]
			),
			ActiveShift AS (
				SELECT 
					d.[original_barcode],
					d.[brand],
					d.[color],
					d.[size],
					d.[four_digit],
					d.[unit],
					d.[quantity],
					d.[production],
					d.[model],
					d.[model_code],
					d.[item],
					d.[date_time],
					d.[scan_no],
					d.[username],
					d.[description]
				FROM DepartmentData d
				CROSS JOIN LastShift ls
				LEFT JOIN NextShiftStart ns ON 1=1
				WHERE d.[username] = ls.[username]
				AND d.rn_asc >= (SELECT start_rn FROM ShiftStart)
				AND d.rn_asc < ISNULL(ns.next_rn, 999999)
				$whereSearch
			)
			SELECT *,
				(SELECT SUM(quantity) FROM ActiveShift) AS total_quantity
			FROM ActiveShift
			ORDER BY $sortColumn $sortDirection
			OFFSET $offset ROWS
			FETCH NEXT $tbLength ROWS ONLY;
		";

		return $this->db->query($sql, [$department . '%_IN'])->result_array();
	}
	
	public function get_department_shift_all($department, $shift = null)
	{
		$shift_ranges = [
			'pagi'  => ['06:30', '14:30'],
			'siang' => ['14:30', '22:30'],
			'malam' => ['22:30', '06:30']
		];

		$sql = "
			SELECT 
				[original_barcode],
				[brand],
				[model],
				[color],
				[size],
				[quantity],
				[username],
				[date_time],
				[scan_no],
				[description]
			FROM [hsk_barcode].[dbo].[receiving]
			WHERE 
				CAST([date_time] AS DATE) = CAST(GETDATE() AS DATE)
				AND [username] LIKE ?
			ORDER BY [date_time] ASC
		";

		$data = $this->db->query($sql, ["%$department%"])->result();

		if (empty($data)) return [];

		$user_first_scan = [];
		foreach ($data as $row) {
			if (!isset($user_first_scan[$row->username])) {
				$user_first_scan[$row->username] = strtotime($row->date_time);
			}
		}

		$selected_users = [];
		if ($shift && isset($shift_ranges[$shift])) {
			$start = $shift_ranges[$shift][0];
			$end   = $shift_ranges[$shift][1];

			foreach ($user_first_scan as $username => $first_time) {
				$hm = date('H:i', $first_time);

				if ($shift === 'malam') {
					if ($hm >= '22:30' || $hm < '06:30') {
						$selected_users[] = $username;
					}
				} else {
					if ($hm >= $start && $hm < $end) {
						$selected_users[] = $username;
					}
				}
			}
		} else {
			$selected_users = array_keys($user_first_scan);
		}

		$filtered = array_filter($data, function($row) use ($selected_users) {
			return in_array($row->username, $selected_users);
		});

		$grouped = [];
		foreach ($filtered as $row) {
			$key = $row->model . '|' . $row->color;
			if (!isset($grouped[$key])) {
				$grouped[$key] = [
					'model' => $row->model,
					'color' => $row->color,
					'description' => $row->description,
					'sizes' => [],
					'total' => 0
				];
			}
			$grouped[$key]['sizes'][$row->size] = 
				($grouped[$key]['sizes'][$row->size] ?? 0) + $row->quantity;
			$grouped[$key]['total'] += $row->quantity;
		}

		return $grouped;
	}


	//get data chart warehouse
	function get_chart_warehouse(){
		$query=$this->db->query("SELECT item, 
			CAST(SUM(stock) * 100.0 / ISNULL(NULLIF((SELECT SUM(stock) FROM master_database), 0), 1) AS DECIMAL(10, 0)) AS 'status', 
			SUM(stock) AS total FROM master_database 
			GROUP BY item ORDER BY total DESC");
		return $query;	
	}
	
	//get original barcode
	function get_data_by_barcode($barcode){
		$hsl=$this->db->query("SELECT * FROM master_database WHERE original_barcode = '$barcode'");
		if($hsl->num_rows()>0){
			foreach ($hsl->result() as $data) {
				$hasil=array(
					'original_barcode' 	=> $data->original_barcode,
					'brand' 			=> $data->brand,
					'color' 			=> $data->color,
					'size' 				=> $data->size,
					'four_digit' 		=> $data->four_digit,
					'unit' 				=> $data->unit,
					'quantity' 			=> $data->quantity,
					'production' 		=> $data->production,
					'model' 			=> $data->model,
					'model_code' 		=> $data->model_code,
					'item' 				=> $data->item,
					'username' 			=> $data->username,
					'date_time' 		=> $data->date_time,
					'username_update' 	=> $data->username_update,
					'date_time_update' 	=> $data->date_time_update,
					'stock' 			=> $data->stock
				);
			}
		}
		return $hasil;
	}
	
	//get transaction
	function get_data_by_no($no){
		$hsl=$this->db->query("SELECT * FROM stok WHERE no = '$no'");
		if($hsl->num_rows()>0){
			foreach ($hsl->result() as $data) {
				$hasil=array(
					'no' 			=> $data->no,
					'stock_awal' 	=> $data->stock_awal,
					'receiving' 	=> $data->receiving,
					'shipping' 		=> $data->shipping,
					'stock_akhir' 	=> $data->stock_akhir,
					'date' 			=> $data->date
				);
			}
		}
		return $hasil;
	}
	
	//get record
	function get_data_record($tipe,$date,$scan,$user){
		$hsl=$this->db->query("SELECT * FROM $tipe WHERE date_time = '$date' AND scan_no = '$scan' AND username = '$user'");
		if($hsl->num_rows()>0){
			foreach ($hsl->result() as $data) {
				$hasil=array(
					'original_barcode' 	=> $data->original_barcode,
					'brand' 			=> $data->brand,
					'color' 			=> $data->color,
					'size' 				=> $data->size,
					'four_digit' 		=> $data->four_digit,
					'unit' 				=> $data->unit,
					'quantity' 			=> $data->quantity,
					'production' 		=> $data->production,
					'model' 			=> $data->model,
					'model_code' 		=> $data->model_code,
					'item' 				=> $data->item,
					'date_time' 		=> $data->date_time,
					'scan_no' 			=> $data->scan_no,
					'username' 			=> $data->username,
					'description' 		=> $data->description
				);
			}
		}
		return $hasil;
	}
	
	//get model
	function get_data_by_model_code($model_code){
		$hsl=$this->db->query("SELECT * FROM list_model WHERE model_code = '$model_code'");
		if($hsl->num_rows()>0){
			foreach ($hsl->result() as $data) {
				$hasil=array(
					'model_code'		=> $data->model_code,
					'model' 			=> $data->model
				);
			}
		}
		return $hasil;
	}
	
	//get size
	function get_data_by_size_code($size_code){
		$hsl=$this->db->query("SELECT * FROM list_size WHERE size_code = '$size_code'");
		if($hsl->num_rows()>0){
			foreach ($hsl->result() as $data) {
				$hasil=array(
					'size_code'			=> $data->size_code,
					'size' 				=> $data->size
				);
			}
		}
		return $hasil;
	}
	
	//get production
	function get_data_by_production_code($production_code){
		$hsl=$this->db->query("SELECT * FROM list_production WHERE production_code = '$production_code'");
		if($hsl->num_rows()>0){
			foreach ($hsl->result() as $data) {
				$hasil=array(
					'production_code'	=> $data->production_code,
					'production' 		=> $data->production
				);
			}
		}
		return $hasil;
	}

	//get item
	function get_data_by_item_code($item_code){
		$hsl=$this->db->query("SELECT * FROM list_item WHERE item_code = '$item_code'");
		if($hsl->num_rows()>0){
			foreach ($hsl->result() as $data) {
				$hasil=array(
					'item_code'	=> $data->item_code,
					'item' 		=> $data->item
				);
			}
		}
		return $hasil;
	}
	
	//get all model
	function get_model(){
		$query=$this->db->query("SELECT * FROM list_model ORDER BY model ASC"); 
		return $query;	
	}
	
	//get all size
	function get_size(){
		$query=$this->db->query("SELECT * FROM list_size ORDER BY size ASC"); 
		return $query;	
	}
	
	//get all production
	function get_production(){
		$query=$this->db->query("SELECT * FROM list_production ORDER BY production ASC"); 
		return $query;	
	}

	//get all item
	function get_item(){
		$query=$this->db->query("SELECT * FROM list_item ORDER BY item ASC"); 
		return $query;	
	}
	
	//get model code
	function get_model_code($model){
		$hsl=$this->db->query("SELECT * FROM list_model WHERE model = '$model'");
		if($hsl->num_rows()>0){
			foreach ($hsl->result() as $data) {
				$hasil=array(
					'model_code'	=> $data->model_code,
					'model' 		=> $data->model
				);
			}
		}
		return $hasil;
	}
	
	//get size code
	function get_size_code($size){
		$hsl=$this->db->query("SELECT * FROM list_size WHERE size = '$size'");
		if($hsl->num_rows()>0){
			foreach ($hsl->result() as $data) {
				$hasil=array(
					'size_code'		=> $data->size_code,
					'size' 			=> $data->size
				);
			}
		}
		return $hasil;
	}
	
	function get_master_database(){
		$query=$this->db->query("SELECT * FROM master_database"); 
		return $query;	
	}

	public function update_multiple($data){
		$this->db->update_batch('master_database', $data, 'original_barcode');
	}

	public function insert_multiple($data){
		$this->db->insert_batch('master_database', $data);
	}

	public function total(){
		$this->db->select_sum('stock','jumlah');
		$this->db->from('master_database');
		return $this->db->get('')->row();
	}

	public function cek_barcode($barcode){
		$this->db->where('original_barcode', $barcode);
		$count=$this->db->get('master_database')->num_rows();
		if($count > 0){
			return true;
		}else{
			return false;
		}
	}

	public function count_stock_filtered($search = '')
	{
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('model', $search);
			$this->db->or_like('color', $search);
			$this->db->or_like('size', $search);
			$this->db->or_like('brand', $search);
			$this->db->or_like('item', $search);
			$this->db->or_like('production', $search);
			$this->db->or_like('status_production', $search);
			$this->db->group_end();
		}
		return $this->db->count_all_results('vw_stock_summary');
	}

	public function count_stock_all()
	{
		return $this->db->count_all_results('vw_stock_summary');
	}

	public function count_master_database($search = '') {
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('original_barcode', $search);
			$this->db->or_like('color', $search);
			$this->db->or_like('size', $search);
			$this->db->or_like('quantity', $search);
			$this->db->or_like('model', $search);
			$this->db->group_end();
		}
		return $this->db->count_all_results('master_database');
	}

	public function count_master_database_all() {
		return $this->db->count_all_results('master_database');
	}
	
	public function count_department_shift($department, $search = '')
	{
		$search = $this->db->escape_like_str($search);

		$query = $this->db->query("
			WITH DepartmentData AS (
				SELECT *,
					ROW_NUMBER() OVER (ORDER BY [date_time]) AS rn_asc,
					ROW_NUMBER() OVER (ORDER BY [date_time] DESC) AS rn_desc
				FROM [hsk_barcode].[dbo].[receiving]
				WHERE 
					CAST([date_time] AS DATE) = CAST(GETDATE() AS DATE)
					AND [username] LIKE '{$department}%_IN'
			),
			LastShift AS (
				SELECT TOP 1 [username]
				FROM DepartmentData
				ORDER BY [date_time] DESC
			),
			ShiftStart AS (
				SELECT MIN(rn_asc) AS start_rn
				FROM DepartmentData d
				CROSS JOIN LastShift ls
				WHERE d.[username] = ls.[username]
			),
			NextShiftStart AS (
				SELECT MIN(d.rn_asc) AS next_rn
				FROM DepartmentData d
				CROSS JOIN LastShift ls
				WHERE d.rn_asc > (SELECT start_rn FROM ShiftStart)
				AND d.[username] <> ls.[username]
			),
			ActiveShift AS (
				SELECT d.*
				FROM DepartmentData d
				CROSS JOIN LastShift ls
				LEFT JOIN NextShiftStart ns ON 1=1
				WHERE d.[username] = ls.[username]
				AND d.rn_asc >= (SELECT start_rn FROM ShiftStart)
				AND d.rn_asc < ISNULL(ns.next_rn, 999999)
			)
			SELECT COUNT(*) AS total
			FROM ActiveShift
			" . (!empty($search) ? "
				WHERE 
					original_barcode LIKE '%$search%' OR
					color LIKE '%$search%' OR
					size LIKE '%$search%' OR
					quantity LIKE '%$search%' OR
					model LIKE '%$search%'
			" : "")
		);

		return $query->row()->total;
	}

	public function count_department_shift_all($department)
	{
		$query = $this->db->query("
			WITH DepartmentData AS (
				SELECT *,
					ROW_NUMBER() OVER (ORDER BY [date_time]) AS rn_asc,
					ROW_NUMBER() OVER (ORDER BY [date_time] DESC) AS rn_desc
				FROM [hsk_barcode].[dbo].[receiving]
				WHERE 
					CAST([date_time] AS DATE) = CAST(GETDATE() AS DATE)
					AND [username] LIKE '{$department}%_IN'
			),
			LastShift AS (
				SELECT TOP 1 [username]
				FROM DepartmentData
				ORDER BY [date_time] DESC
			),
			ShiftStart AS (
				SELECT MIN(rn_asc) AS start_rn
				FROM DepartmentData d
				CROSS JOIN LastShift ls
				WHERE d.[username] = ls.[username]
			),
			NextShiftStart AS (
				SELECT MIN(d.rn_asc) AS next_rn
				FROM DepartmentData d
				CROSS JOIN LastShift ls
				WHERE d.rn_asc > (SELECT start_rn FROM ShiftStart)
				AND d.[username] <> ls.[username]
			),
			ActiveShift AS (
				SELECT d.*
				FROM DepartmentData d
				CROSS JOIN LastShift ls
				LEFT JOIN NextShiftStart ns ON 1=1
				WHERE d.[username] = ls.[username]
				AND d.rn_asc >= (SELECT start_rn FROM ShiftStart)
				AND d.rn_asc < ISNULL(ns.next_rn, 999999)
			)
			SELECT COUNT(*) AS total
			FROM ActiveShift
		");

		return $query->row()->total;
	}
}