<title>PT HANDAL SUKSES KARYA</title>
	<?php $array_hari=array(1=>'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday');$hari=$array_hari[date('N')];?>
	<?php $hari1=date('Y-m-d') ?>
	<?php $jam=date('G:i:s') ?>
<!-- Main content -->
<section class="content">
	<div class="box">
		<div class="box-header">
			<i class="fa fa-archive"></i>
			<h3 class="box-title">Stock</h3>
		</div>
		<div class="box-body">
			<div>                         
				<?php $this->load->view('tamplate_table', [
					'headers' => ['MODEL', 'COLOR', 'SIZE', 'BRAND', 'ITEM', 'PRODUCTION', 'STATUS PRODUCTION', 'PERCENT', 'TOTAL'],
					'controller' => 'controller_monitoring/get_guest_json_stock',
					'params' => '?paginate=${currentPage}&data_length=${dataLength}&search=${encodeURIComponent(dataSearch || "")}&sort_column=${sortColumn}&sort_direction=${sortDirection}'
				]); ?>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	function protectinput(evt) {
		var charCode = (evt.which) ? evt.which : event.keyCode
		if (charCode > 31 && (charCode < 48 || charCode > 57))
			return false;
		return true;
	}
</script>