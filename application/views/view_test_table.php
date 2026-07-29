<title>PT HANDAL SUKSES KARYA</title>
	<?php $array_hari=array(1=>'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday');$hari=$array_hari[date('N')];?>
	<?php $hari1=date('Y-m-d') ?>
	<?php $jam=date('G:i:s') ?>
<style>
	th {
		user-select: none;
		padding: 8px;
		position: relative;
		vertical-align: bottom;
		cursor: pointer;
	}

	.th-container {
		display: flex;
		justify-content: space-between;
		align-items: flex-end;
		gap: 5px;
		position: relative;
	}

	.th-container .glyphicon {
		opacity: 0.3;
		font-size: 14px;
		margin-bottom: 2px;
	}
</style>
<!-- Main content -->
<section class="content">
	<div class="box">
		<div class="box-header">
			<i class="fa fa-cloud"></i>
			<h3 class="box-title">Master Data</h3>
		</div>
		<div class="box-body">
			<div class="header">
				<div class="btn-group">
					<button type="button" class="btn bg-green"><i class="fa fa-plus"> Add</i></button>
					<button type="button" class="btn bg-green dropdown-toggle" data-toggle="dropdown">
						<span class="caret"></span>
						<span class="sr-only">Toggle Dropdown</span>
					</button>
					<ul class="dropdown-menu" role="menu">
						<li data-toggle="modal" data-target="#ModalAdd"><a href="#">Add Barcode</a></li>
						<li><a href="<?php echo base_url();?>controller_monitoring/add_barcode">Add Barcode By Excel</a></li>
					</ul>
                </div>
				<div class="btn-group">
					<button type="button" class="btn bg-teal"><i class="fa fa-sort-amount-asc"> Option</i></button>
					<button type="button" class="btn bg-teal dropdown-toggle" data-toggle="dropdown">
						<span class="caret"></span>
						<span class="sr-only">Toggle Dropdown</span>
					</button>
					<ul class="dropdown-menu" role="menu">
						<li><a href="<?php echo base_url();?>controller_monitoring/option_model">Option Model</a></li>
						<li><a href="<?php echo base_url();?>controller_monitoring/option_size">Option Size</a></li>
						<li><a href="<?php echo base_url();?>controller_monitoring/option_production">Option Production</a></li>
						<li><a href="<?php echo base_url();?>controller_monitoring/option_item">Option Item</a></li>
					</ul>
                </div>
				<div class="btn-group">
					<button type="button" class="btn bg-red"><i class="fa fa-gears"> Operation</i></button>
					<button type="button" class="btn bg-red dropdown-toggle" data-toggle="dropdown">
						<span class="caret"></span>
						<span class="sr-only">Toggle Dropdown</span>
					</button>
					<ul class="dropdown-menu" role="menu">
						<li><a href="<?php echo base_url();?>controller_monitoring/stock_opname"> Stock Opname By Excel</a></li>
						<li class="divider"></li>
						<li data-toggle="modal" data-target="#ModalRecord"><a href="#">Record</a></li>
						<li data-toggle="modal" data-target="#ModalBackup"><a href="#">Backup</a></li>
						<li data-toggle="modal" data-target="#ModalDuplicate"><a href="#">Duplicate</a></li>
					</ul>
                </div>
				<div class="btn-group">
					<button type="button" class="btn bg-yellow" data-toggle="modal" data-target="#ModalPrint"><i class="fa fa-print"> Print</i></button>
                </div>
				<a href="<?php echo base_url();?>controller_monitoring/print_master_data">
                <button type="button" class="btn btn-default pull-right" style="margin-left:5px">
                    <i class="fa fa-print"> Print Master Data</i>
                </button>
                </a>
                <a href="<?php echo base_url();?>assets/uploads/format.xlsx">
                <button type="button" class="btn btn-default pull-right">
                    <i class="fa fa-sticky-note-o"> Format Excel</i>
                </button>
                </a>
			</div>
			<br/>
			<div id="notifications"><?php echo $this->session->flashdata('msg'); ?></div>
			<div class="body table-responsive">
				<div class="table-wrapper-scroll-y">
					<div class="row" style="margin-bottom: 10px;">
                    	<div class="form-inline col-sm-6" style="margin-bottom: 10px;">
                            <span>Show</span>
                            <select id="data-length" class="form-control input-sm" style="width: 75px;">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                            <span>entries</span>
                        </div>
                        <div class="form-inline col-sm-6 text-right">
                            <span style="margin-right: 5px">Search:</span>
                            <input type="search" id="data-search" class="form-control input-sm" placeholder="" aria-controls="mytable"></label>
                        </div>
                    </div>
					<div class="row">
						<div class="col-sm-12">
							<table class="table table-bordered table-fixed" style="margin-bottom: 10px;" id="mytable">
								<thead> 
									<tr class="bg-light-blue">
										<th><div class="th-container">ORIGINAL BARCODE <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">BRAND <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">COLOR <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">SIZE <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">FOUR DIGIT <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">UNIT <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">QUANTITY <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">PRODUCTION <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">MODEL <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">MODEL CODE <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">ITEM <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">USERNAME <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">DATE TIME <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">UPDATED USERNAME <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">UPDATED AT <span class="glyphicon glyphicon-sort"></span></div></th>
										<th><div class="th-container">STOCK <span class="glyphicon glyphicon-sort"></span></div></th>
										<th width="200">ACTION</th>
									</tr>
								</thead>
								<tbody id="data-master"></tbody>
							</table>
							<div id="mytable_processing" class="panel panel-default text-center" style="display: block; position: absolute; top: 50%; left: 50%; width: 200px;height: 50px; padding: 14px 0; border: 1px solid rgb(221, 221, 221); border-radius: 4px; box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.05); z-index: 1050; box-sizing: border-box;">
								loading...
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6">
							<div id="showing-info">
								Showing <span id="start">0</span> to <span id="end">0</span> of <span id="total">0</span> entries <span id="filter"></span>
							</div>
						</div>
						<div class="col-sm-6 text-right">
							<ul id="pagination" class="pagination pagination-sm" style="margin: 0;">
								<li class="disabled"><a href="#" style="font-size: 14px;">Previous</a></li>
								<li class="active"><a href="#" style="font-size: 14px;">1</a></li>
								<li><a href="#" style="font-size: 14px;">2</a></li>
								<li><a href="#" style="font-size: 14px;">3</a></li>
								<li><a href="#" style="font-size: 14px;">4</a></li>
								<li><a href="#" style="font-size: 14px;">5</a></li>
								<li><a href="#" style="font-size: 14px;">...</a></li>
								<li><a href="#" style="font-size: 14px;">2934</a></li>
								<li><a href="#" style="font-size: 14px;">Next</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<!-- modal add barcode -->
			<form id="add-row-form" action="<?php echo base_url().'controller_monitoring/save_barcode'?>" method="post">
				<div class="modal fade" id="ModalAdd" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-lg">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								<h2 class="modal-title" align="center" id="myModalLabel">Add Barcode</h2>
							</div>
							<div class="modal-body">
								<div class="col-md-6">
									<div class="form-group">
										<label for="barcode">Original Barcode:</label>
										<input type="text" name="barcode" class="form-control" placeholder="Original Barcode" maxlength="15" onkeyup="this.value=this.value.toUpperCase()" required>
									</div>
									<div class="form-group">
										<label for="brand">Brand:</label>
										<select class="form-control" name="brand" required>
											<option value="-">-</option>
											<option value="ADIDAS">ADIDAS</option>
											<option value="NEW BALANCE">NEW BALANCE</option>
											<option value="REEBOK">REEBOK</option>
											<option value="ASICS">ASICS</option>
											<option value="SPECS">SPECS</option>
											<option value="OTHER BRAND">OTHER BRAND</option>
										</select>
									</div>
									<div class="form-group">
										<label for="color">Color:</label>
										<input type="text" name="color" class="form-control" placeholder="Color" maxlength="255" onkeyup="this.value=this.value.toUpperCase()" required>
									</div>
									<div class="form-group">
										<label for="size">Size:</label>
										<select class="form-control" name="size" required>
											<option value="-">-</option>
											<?php foreach($size as $row):?>
											<option value="<?php echo $row->size;?>"><?php echo $row->size;?></option>
											<?php endforeach;?>
										</select>
									</div>
									<div class="form-group">
										<label for="digit">Four Digit:</label>
										<input type="text" name="digit" class="form-control" placeholder="Four Digit" maxlength="4" onkeyup="this.value=this.value.toUpperCase()" readonly required>
									</div>
									<div class="form-group">
										<label for="unit">Unit:</label>
										<select class="form-control" name="unit" required>
											<option value="-">-</option>
											<option value="PRS">PRS</option>
											<option value="PCS">PCS</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label for="quantity">Quantity:</label>
										<input type="text" name="quantity" class="form-control" placeholder="Quantity" maxlength="7" required>
									</div>
									<div class="form-group">
										<label for="production">Production:</label>
										<select class="form-control" name="production" required>
											<option value="-">-</option>
											<?php foreach($production as $row):?>
											<option value="<?php echo $row->production;?>"><?php echo $row->production;?></option>
											<?php endforeach;?>
										</select>
									</div>				 
									<div class="form-group">
										<label for="model">Model:</label>
										<select class="form-control" name="model" required>
											<option value="-">-</option>
											<?php foreach($model as $row):?>
											<option value="<?php echo $row->model;?>"><?php echo $row->model;?></option>
											<?php endforeach;?>
										</select>
									</div>
									<div class="form-group">
										<label for="code">Model Code:</label>
										<input type="text" name="code" class="form-control" placeholder="Model Code" maxlength="3" onkeyup="this.value=this.value.toUpperCase()" readonly required>
									</div>
									<div class="form-group">
										<label for="item">Item:</label>
										<select class="form-control" name="item" required>
											<option value="-">-</option>
											<?php foreach($item as $row):?>
											<option value="<?php echo $row->item;?>"><?php echo $row->item;?></option>
											<?php endforeach;?>
										</select>
									</div>
									<div class="form-group">
										<label for="stock">Stock:</label>
										<input type="text" name="stock" class="form-control" placeholder="Stock" maxlength="7" value="0" readonly required>
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-warning" data-dismiss="modal">
                        			<i class="fa fa-remove"> Close</i>
                    			</button>
                    			<button type="submit" class="btn btn-success" id="add-row">
                       				<i class="fa fa-plus"> Add</i>
								</button>
							</div>
						</div>
					</div>
				</div>
			</form>
				
			<!-- modal edit barcode -->
			<form id="add-row-form" action="<?php echo base_url().'controller_monitoring/edit_barcode'?>" method="post">
				<div class="modal fade" id="ModalUpdate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-lg">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								<h2 class="modal-title" align="center" id="myModalLabel">Edit Barcode</h2>
							</div>
							<div class="modal-body">
								<div class="col-md-6">
									<div class="form-group">
										<label for="barcode">Original Barcode:</label>
										<input type="text" name="barcode_edit" class="form-control" placeholder="Original Barcode" maxlength="15" readonly required>
									</div>
									<div class="form-group">
										<label for="brand">Brand:</label>
										<select class="form-control" name="brand_edit" required>
											<option value="-">-</option>
											<option value="ADIDAS">ADIDAS</option>
											<option value="NEW BALANCE">NEW BALANCE</option>
											<option value="REEBOK">REEBOK</option>
											<option value="ASICS">ASICS</option>
											<option value="SPECS">SPECS</option>
										</select>
									</div>
									<div class="form-group">
										<label for="color">Color:</label>
										<input type="text" name="color_edit" class="form-control" placeholder="Color" maxlength="255" onkeyup="this.value=this.value.toUpperCase()" required>
									</div>
									<div class="form-group">
										<label for="size">Size:</label>
										<select class="form-control" name="size_edit" required>
											<option value="-">-</option>
											<?php foreach($size as $row):?>
											<option value="<?php echo $row->size;?>"><?php echo $row->size;?></option>
											<?php endforeach;?>
										</select>
									</div>
									<div class="form-group">
										<label for="digit">Four Digit:</label>
										<input type="text" name="digit_edit" class="form-control" placeholder="Four Digit" maxlength="4" onkeyup="this.value=this.value.toUpperCase()" readonly required>
									</div>				 
									<div class="form-group">
										<label for="unit">Unit:</label>
										<select class="form-control" name="unit_edit" required>
											<option value="-">-</option>
											<option value="PRS">PRS</option>
											<option value="PCS">PCS</option>
										</select>
									</div>
									<div class="form-group">
										<label for="quantity">Quantity:</label>
										<input type="text" name="quantity_edit" class="form-control" placeholder="Quantity" maxlength="7" required>
									</div>
									<div class="form-group">
										<label for="username_update">Username Update:</label>
										<input type="text" name="username_update_edit" class="form-control" placeholder="Username Update" maxlength="10" readonly required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label for="production">Production:</label>
										<select class="form-control" name="production_edit" required>
											<option value="-">-</option>
											<?php foreach($production as $row):?>
											<option value="<?php echo $row->production;?>"><?php echo $row->production;?></option>
											<?php endforeach;?>
										</select>
									</div>				 
									<div class="form-group">
										<label for="model">Model:</label>
										<select class="form-control" name="model_edit" required>
											<option value="-">-</option>
											<?php foreach($model as $row):?>
											<option value="<?php echo $row->model;?>"><?php echo $row->model;?></option>
											<?php endforeach;?>
										</select>
									</div>
									<div class="form-group">
										<label for="code">Model Code:</label>
										<input type="text" name="code_edit" class="form-control" placeholder="Model Code" maxlength="3" onkeyup="this.value=this.value.toUpperCase()" readonly required>
									</div>
									<div class="form-group">
										<label for="item">Item:</label>
										<select class="form-control" name="item_edit" required>
											<option value="-">-</option>
											<?php foreach($item as $row):?>
											<option value="<?php echo $row->item;?>"><?php echo $row->item;?></option>
											<?php endforeach;?>
										</select>
									</div>
									<div class="form-group">
										<label for="username">Username:</label>
										<input type="text" name="username_edit" class="form-control" placeholder="Username" maxlength="10" readonly required>
									</div>
									<div class="form-group">
										<label for="date">Date Time:</label>
										<input type="text" name="date_edit" class="form-control" placeholder="Date" maxlength="10" readonly required>
									</div>
									<div class="form-group">
										<label for="stock">Stock:</label>
										<input type="text" name="stock_edit" class="form-control" placeholder="Stock" maxlength="7" required>
									</div>
									<div class="form-group">
										<label for="date_update">Date Time Update:</label>
										<input type="text" name="date_update_edit" class="form-control" placeholder="Date Update" maxlength="10" readonly required>
									</div>	
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-warning" data-dismiss="modal">
                        			<i class="fa fa-remove"> Close</i>
                    			</button>
                   				<button type="submit" class="btn btn-info" id="add-row">
                       				<i class="fa fa-pencil"> Edit</i>
                   				</button>
							</div>
						</div>
					</div>
				</div>
			</form>
				
			<!-- modal delete barcode -->
			<form id="add-row-form" action="<?php echo base_url().'controller_monitoring/delete_barcode'?>" method="post">
				<div class="modal fade" id="ModalDelete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								<h2 class="modal-title" align="center" id="myModalLabel">Delete Barcode</h2>
							</div>
							<div class="modal-body">
								<input type="hidden" name="barcode" class="form-control" placeholder="Original Barcode" required>
								<strong>Anda yakin mau menghapus barcode ini?</strong>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-warning" data-dismiss="modal">
                        			<i class="fa fa-remove"> Close</i>
                    			</button>
                   				<button type="submit" class="btn btn-danger" id="add-row">
                       				<i class="fa fa-trash-o"> Delete</i>
                   				</button>
							</div>
						</div>
					</div>
				</div>
			</form>

			<!-- modal print barcode -->
			<form id="add-row-form">
				<div class="modal fade" id="ModalPrint" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog" style="width: 70%;">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
								<h2 class="modal-title" align="center" id="myModalLabel">Print Barcode</h2>
							</div>
							<div class="modal-body">
								<div class="row" style="display: flex; gap: 20px; margin-bottom: 15px;">
									<div class="form-group" style="flex: 1;">
										<label for="model">Model:</label>
										<select id="model" name="model" class="form-control" required>
											<option value="" selected>Pilih Model</option>
											<?php foreach($model as $row): ?>
												<option value="<?= $row->model ?>"><?= $row->model ?></option>
											<?php endforeach; ?>
										</select>
									</div>
									<div class="form-group" style="flex: 1;">
										<label for="color">Color:</label>
										<select id="color" name="color" class="form-control" required>
											<option value="" selected>Pilih Color</option>
										</select>
									</div>
								</div>
								<div class="row" style="display: flex; gap: 20px; margin-bottom: 15px;">
									<div class="form-group" style="flex: 0.4">
										<label for="searchBarcode">Search Barcode</label>
										<input type="text" class="form-control" id="search-barcode" placeholder="Search">
									</div>
									<div class="form-group" style="flex: 0.4">
										<label for="size">Size:</label>
										<select id="size" name="size" class="form-control" required>
											<option value="" selected>Pilih Size</option>
										</select>
									</div>
									<div class="form-group" style="flex: 0.2">
										<label for="position">Posisi Barcode:</label>
										<select id="position" name="position" class="form-control" required>
											<option value="" selected>Pilih Posisi Barcode</option>
											<option value="left">Kiri</option>
											<option value="right">Kanan</option>
										</select>
									</div>
								</div>
								<div class="table-responsive mt-3" style="max-height: 350px; overflow-y: auto;">
									<table id="table-detail" class="table table-bordered table-striped">
										<thead style="position: sticky; top: 0; z-index: 5; background-color: #343a40; color: white;">
											<tr>
												<th>Barcode</th>
												<th>Model</th>
												<th>Color</th>
												<th>Size</th>
												<th>Quantity</th>
												<th>Quantity Print</th>
											</tr>
										</thead>
										<tbody>
											<!-- Akan diisi lewat JavaScript -->
										</tbody>
									</table>
								</div>
								<div style="margin-top: 10px; font-weight: bold;">
									Total Data: <span id="total-data">0</span>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-warning" data-dismiss="modal">
									<i class="fa fa-remove"></i> Close
								</button>
								<button type="button" class="btn btn-secondary" id="print-btn">
									<i class="fa fa-print"></i> Print
								</button>
							</div>
						</div>
					</div>
				</div>
			</form>

			<script>
				let savedInputs = {};

				function updateTotalData() {
					const tbody = document.querySelector("#table-detail tbody");
					const total = tbody.querySelectorAll("tr").length;
					document.getElementById("total-data").textContent = total;
					document.getElementById("search-barcode").value = '';
				}

				updateTotalData();

				document.getElementById("print-btn").addEventListener("click", function() {
					let position = document.getElementById("position").value;

					document.querySelectorAll('.input-print').forEach(function(input) {
						let barcode = input.dataset.barcode;
						let value = input.value.trim();

						if (value !== '' && value !== '0') {
							savedInputs[barcode] = {
								barcode: barcode,
								model: input.dataset.model,
								color: input.dataset.color,
								size: input.dataset.size,
								quantity: input.dataset.quantity,
								value: value
							};
						} else {
							delete savedInputs[barcode];
						}
					});

					if (Object.keys(savedInputs).length === 0) {
						alert("Tidak ada data yang dipilih untuk dicetak!");
						return;
					}

					let url = '<?= base_url("controller_monitoring/print_barcode") ?>';
					if (position) {
						url += `?position=${encodeURIComponent(position)}`;
					}

					fetch(url, {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json'
						},
						body: JSON.stringify({ inputs: savedInputs })
					})
					.then(response => response.json())
					.then(result => {
						if (result.status) {
							let win = window.open(result.barcode_url, '_blank');
							win.onload = function() {
								win.print();
							};
						} else {
							alert("Gagal mencetak barcode");
						}
					})
					.catch(error => {
						console.error("Terjadi kesalahan:", error);
						alert("Terjadi kesalahan saat mencetak barcode.");
					});
				});

				document.getElementById('model').addEventListener('change', function() {
					var model = this.value;
					var colorSelect = document.getElementById('color');
					var sizeSelect = document.getElementById('size');

					colorSelect.querySelectorAll('option:not([value=""])').forEach(option => option.remove());
					sizeSelect.querySelectorAll('option:not([value=""])').forEach(option => option.remove());

					fetch(('<?= base_url("controller_monitoring/get_color?model=") ?>' + encodeURIComponent(model)), {
						method: 'POST',
						headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					})
					.then(response => response.json())
					.then(data => {
						data.forEach(function(item) {
							let opt = document.createElement('option');
							opt.value = item.color;
							opt.textContent = item.color;
							document.getElementById('color').appendChild(opt);
						});
						colorSelect.selectedIndex = 0;
						sizeSelect.selectedIndex = 0;
					})
					.catch(error => {
						console.error('Error:', error);
					});
				});
				
				document.getElementById('color').addEventListener('change', function () {
					var model = document.getElementById('model').value;
					var sizeSelect = document.getElementById('size');
					var color = this.value;
					var tableBody = document.querySelector('#table-detail tbody');

					sizeSelect.querySelectorAll('option:not([value=""])').forEach(option => option.remove());

					document.querySelectorAll('.input-print').forEach(function(input) {
						let barcode = input.dataset.barcode;
						let value = input.value.trim();

						if (value !== '' && value !== '0') {
							savedInputs[barcode] = {
								barcode: barcode,
								model: input.dataset.model,
								color: input.dataset.color,
								size: input.dataset.size,
								quantity: input.dataset.quantity,
								value: value
							};
						} else {
							delete savedInputs[barcode];
						}
					});

					fetch(('<?= base_url("controller_monitoring/get_model_color_size?model=") ?>' + encodeURIComponent(model) + "&color=" + encodeURIComponent(color)), {
						method: 'POST',
						headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					})
					.then(response => response.json())
					.then(data => {
						data.forEach(function(item) {
							let opt = document.createElement('option');
							opt.value = item.size;
							opt.textContent = item.size;
							document.getElementById('size').appendChild(opt);
						});
						sizeSelect.selectedIndex = 0;
					})
					.catch(error => {
						console.error('Error:', error);
					});

					fetch('<?= base_url("controller_monitoring/get_master_data_model_color?model=") ?>' + encodeURIComponent(model) + '&color=' + encodeURIComponent(color), {
						method: 'POST',
						headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					})
					.then(response => response.json())
					.then(data => {
						tableBody.innerHTML = '';

						Object.keys(savedInputs).forEach(function(barcode) {
							let queueData = savedInputs[barcode];
							let tr = document.createElement('tr');
							tr.id = barcode;
							tr.innerHTML = `
								<td>${queueData.barcode}</td>
								<td>${queueData.model}</td>
								<td>${queueData.color}</td>
								<td>${queueData.size}</td>
								<td>${queueData.quantity}</td>
								<td>
									<input type="number" 
										value="${queueData.value}" 
										class="form-control input-print" 
										data-barcode="${queueData.barcode}" 
										data-model="${queueData.model}" 
										data-color="${queueData.color}" 
										data-size="${queueData.size}"
										data-quantity="${queueData.quantity}">
								</td>
							`;
							tableBody.appendChild(tr);
						});

						data.forEach(function (item) {
							if (!savedInputs[item.original_barcode]) {
								let tr = document.createElement('tr');
								tr.id = item.original_barcode;
								tr.innerHTML = `
									<td>${item.original_barcode}</td>
									<td>${item.model}</td>
									<td>${item.color}</td>
									<td>${item.size}</td>
									<td>${item.quantity}</td>
									<td>
										<input type="number" 
											value="0" 
											class="form-control input-print" 
											data-barcode="${item.original_barcode}" 
											data-model="${item.model}" 
											data-color="${item.color}" 
											data-size="${item.size}"
											data-quantity="${item.quantity}">
									</td>
								`;
								tableBody.appendChild(tr);
								updateTotalData();
							}
						});
					})
					.catch(error => {
						console.error('Error:', error);
					});

					updateTotalData();
				});

				let deleteTimeouts = {};

				document.querySelector('#table-detail tbody').addEventListener('input', function(e) {
					if (e.target && e.target.classList.contains('input-print')) {
						const input = e.target;
						const barcode = input.dataset.barcode;
						const value = input.value.trim();
						const model = document.getElementById('model').value;
						const color = document.getElementById('color').value;

						if (value !== '' && value !== '0') {
							savedInputs[barcode] = {
								barcode: barcode,
								model: input.dataset.model,
								color: input.dataset.color,
								size: input.dataset.size,
								quantity: input.dataset.quantity,
								value: value
							};

							if (deleteTimeouts[barcode]) {
								clearTimeout(deleteTimeouts[barcode]);
								delete deleteTimeouts[barcode];
							}
						} else {
							if (deleteTimeouts[barcode]) {
								clearTimeout(deleteTimeouts[barcode]);
							}

							deleteTimeouts[barcode] = setTimeout(() => {
								delete savedInputs[barcode];

								if (input.dataset.model !== model || input.dataset.color !== color) {
									input.closest('tr').remove();
									updateTotalData();
								}

								delete deleteTimeouts[barcode];
							}, 3000);
						}

						updateTotalData();
					}
				});

				function updateFilteredTotal() {
					const rows = document.querySelectorAll("#table-detail tbody tr");
					let visibleRows = 0;

					rows.forEach(row => {
						if (row.style.display !== "none") {
							visibleRows++;
						}
					});

					document.getElementById("total-data").textContent = visibleRows;
				}

				function sortTableByQuantity() {
					const tableBody = document.querySelector("#table-detail tbody");
					const rows = Array.from(tableBody.querySelectorAll("tr"));

					rows.sort((a, b) => {
						const aVal = parseInt(a.querySelector(".input-print")?.value || "0");
						const bVal = parseInt(b.querySelector(".input-print")?.value || "0");

						if (aVal !== 0 && bVal === 0) return -1;
						if (aVal === 0 && bVal !== 0) return 1;
						return 0;
					});

					tableBody.innerHTML = "";
					rows.forEach(row => tableBody.appendChild(row));
				}

				document.getElementById("search-barcode").addEventListener("input", function() {
					this.value = this.value.toUpperCase();
					const searchValue = this.value.trim().toLowerCase();
					const tableBody = document.querySelector("#table-detail tbody");
					const rows = tableBody.querySelectorAll("tr");

					let hasFilter = searchValue !== "";

					rows.forEach(row => {
						const barcode = row.querySelector("td:first-child").textContent.toLowerCase();
						const inputField = row.querySelector(".input-print");
						const inputValue = inputField ? inputField.value.trim() : "0";

						if (barcode.includes(searchValue) || (inputValue !== "" && inputValue !== "0")) {
							row.style.display = "";
						} else {
							row.style.display = hasFilter ? "none" : "";
						}
					});

					if (!hasFilter) {
						sortTableByQuantity();
					}

					updateFilteredTotal();
				});

				document.getElementById("size").addEventListener("change", function() {
					const selectedSize = this.value.trim().toLowerCase();
					const tableBody = document.querySelector("#table-detail tbody");
					const rows = tableBody.querySelectorAll("tr");

					let hasFilter = selectedSize !== "";

					rows.forEach(row => {
						const sizeText = row.querySelector("td:nth-child(4)").textContent.toLowerCase();
						const inputField = row.querySelector(".input-print");
						const inputValue = inputField ? inputField.value.trim() : "0";

						if (selectedSize === "" || sizeText === selectedSize || (inputValue !== "" && inputValue !== "0")) {
							row.style.display = "";
						} else {
							row.style.display = "none";
						}
					});

					if (!hasFilter) {
						sortTableByQuantity();
					}

					updateFilteredTotal();
				});
			</script>
			
			<!-- modal record -->
			<form id="add-row-form" action="<?php echo base_url().'controller_monitoring/record'?>" method="post">
				<div class="modal fade" id="ModalRecord" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-xl">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								<h2 class="modal-title" align="center" id="myModalLabel">Record</h2>
							</div>
							<div class="row" style="padding:25px">
								<div class="col-md-6">
									<div class="form-group">
										<select class="form-control" name="tipe" required>
											<option value="" disable selected>Select Transaction</option>
											<option value="receiving">RECEIVING</option>
											<option value="shipping">SHIPPING</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">									
									<div class="form-group">
										<input type="text" id="reservation" name="tanggal" min="2018-01-01" max="2050-12-31">
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-warning" data-dismiss="modal">
                        			<i class="fa fa-remove"> Close</i>
                    			</button>
								<button type="submit" class="btn btn-success" id="add-row">
									<i class="fa fa-check"> Submit</i>
								</button>
							</div>
						</div>
					</div>
				</div>
			</form>
			
			<!-- modal backup -->
			<form id="add-row-form" action="<?php echo base_url().'controller_monitoring/backup'?>" method="post">
				<div class="modal fade" id="ModalBackup" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-xl">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								<h2 class="modal-title" align="center" id="myModalLabel">Backup</h2>
							</div>
							<div class="row" style="padding:25px">
								<div class="col-md-12">
									<div class="form-group">
										<select class="form-control" name="tipe" required>
											<option value="" disable selected>Select Transaction</option>
											<option value="receiving">RECEIVING</option>
											<option value="shipping">SHIPPING</option>
										</select>
									</div>			 
								</div>								
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-warning" data-dismiss="modal">
                        			<i class="fa fa-remove"> Close</i>
                    			</button>
								<button type="submit" class="btn btn-success" id="add-row">
									<i class="fa fa-check"> Submit</i>
								</button>
							</div>
							<div class="callout callout-danger">
							<h4>Attention</h4>
								<p>You Can Backup Data on 2nd of January</p>
							</div>
						</div>
					</div>
				</div>
			</form>
			
			<!-- modal duplicate -->
			<form id="add-row-form" action="<?php echo base_url().'controller_monitoring/duplicate'?>" method="post">
				<div class="modal fade" id="ModalDuplicate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-xl">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								<h2 class="modal-title" align="center" id="myModalLabel">Duplicate</h2>
							</div>
							<div class="row" style="padding:25px">
								<div class="col-md-6">
									<div class="form-group">
										<select class="form-control" name="tipe" required>
											<option value="" disable selected>Select Transaction</option>
											<option value="receiving">RECEIVING</option>
											<option value="shipping">SHIPPING</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">									
									<div class="form-group">
										<input type="text" id="reservation1" name="tanggal" min="2018-01-01" max="2050-12-31">
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-warning" data-dismiss="modal">
                        			<i class="fa fa-remove"> Close</i>
                    			</button>
								<button type="submit" class="btn btn-success" id="add-row">
									<i class="fa fa-check"> Submit</i>
								</button>
							</div>
						</div>
					</div>
				</div>
			</form>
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
<script type="text/javascript">
	document.addEventListener("DOMContentLoaded", function () {
		const selectDataLength = document.getElementById("data-length");
		const searchData = document.getElementById("data-search");
		const startShowData = document.getElementById("start");
		const endShowData = document.getElementById("end");
		const totalData = document.getElementById("total");
		const filterData = document.getElementById("filter");
		const tableBody = document.getElementById("data-master");
		const pagination = document.getElementById("pagination");
		const tableHeaders = document.querySelectorAll("th");

		let page = 1;
		let dataLength = parseInt(selectDataLength.value);
		let searchTimeout;
		let sortColumn = "";
		let sortDirection = "";

		function createPageButton(pageNum) {
			const li = document.createElement("li");
			li.classList.toggle("active", pageNum === page);
			li.innerHTML = `<a href="#" style="font-size:14px;">${pageNum}</a>`;
			li.querySelector("a").addEventListener("click", (e) => {
				e.preventDefault();
				if (page !== pageNum) {
					page = pageNum;
					loadData(page, dataLength, false, searchData.value, sortColumn, sortDirection);
				}
			});
			pagination.appendChild(li);
		}

		function createDots() {
			const li = document.createElement("li");
			li.innerHTML = `<a href="javascript:void(0);" style="font-size:14px;">...</a>`;
			pagination.appendChild(li);
		}

		function renderTable(data) {
			const fragment = document.createDocumentFragment();
			data.forEach(row => {
				const tr = document.createElement("tr");
				tr.innerHTML = `
					<td>${row.original_barcode}</td>
					<td>${row.brand}</td>
					<td>${row.color}</td>
					<td>${row.size}</td>
					<td>${row.four_digit}</td>
					<td>${row.unit}</td>
					<td>${row.quantity}</td>
					<td>${row.production}</td>
					<td>${row.model}</td>
					<td>${row.model_code}</td>
					<td>${row.item}</td>
					<td>${row.username}</td>
					<td>${row.date_time}</td>
					<td>${row.username_update}</td>
					<td>${row.date_time_update}</td>
					<td>${row.stock}</td>
					<td>
						<a href="javascript:void(0);" class="edit_record btn btn-info btn-sm" data-barcode="${row.original_barcode}"><i class="fa fa-pencil"> Edit</i></a> 
						<a href="javascript:void(0);" class="delete_record btn btn-danger btn-sm" data-barcode="${row.original_barcode}"><i class="fa fa-trash-o"> Delete</i></a>
					</td>
				`;
				fragment.appendChild(tr);
			});
			tableBody.innerHTML = "";
			tableBody.appendChild(fragment);
		}

		function renderPagination(totalPage) {
			pagination.innerHTML = "";

			const btnPrev = document.createElement("li");
			btnPrev.innerHTML = `<a href="#" style="font-size:14px;">Previous</a>`;
			if (page === 1) btnPrev.classList.add("disabled");
			btnPrev.querySelector("a").addEventListener("click", (e) => {
				e.preventDefault();
				if (page > 1) {
					page--;
					loadData(page, dataLength, false, searchData.value, sortColumn, sortDirection);
				}
			});
			pagination.appendChild(btnPrev);

			if (totalPage <= 7) {
				for (let i = 1; i <= totalPage; i++) createPageButton(i);
			} else {
				if (page <= 4) {
					for (let i = 1; i <= 5; i++) createPageButton(i);
					createDots();
					createPageButton(totalPage);
				} else if (page > 4 && page < totalPage - 3) {
					createPageButton(1);
					createDots();
					for (let i = page - 1; i <= page + 1; i++) createPageButton(i);
					createDots();
					createPageButton(totalPage);
				} else {
					createPageButton(1);
					createDots();
					for (let i = totalPage - 4; i <= totalPage; i++) createPageButton(i);
				}
			}

			const btnNext = document.createElement("li");
			btnNext.innerHTML = `<a href="#" style="font-size:14px;">Next</a>`;
			if (page === totalPage) btnNext.classList.add("disabled");
			btnNext.querySelector("a").addEventListener("click", (e) => {
				e.preventDefault();
				if (page < totalPage) {
					page++;
					loadData(page, dataLength, false, searchData.value, sortColumn, sortDirection);
				}
			});
			pagination.appendChild(btnNext);
		}

		function setLoading(isLoading) {
			const loadingDiv = document.getElementById("mytable_processing");
			const controls = [selectDataLength, searchData];
			const paginationLinks = pagination.querySelectorAll("li a");
			if (loadingDiv) {
				loadingDiv.style.display = isLoading ? "block" : "none";
			}
			controls.forEach(el => el.disabled = isLoading);
			paginationLinks.forEach(link => {
				if (isLoading) {
					link.style.pointerEvents = "none";
					link.style.opacity = "0.5";
				} else {
					link.style.pointerEvents = "auto";
					link.style.opacity = "1";
				}
			});
		}


		function loadData(currentPage, dataLength, resetScroll = true, dataSearch = '', sortColumn = '', sortDirection = '', callback) {
			const currentScroll = window.scrollY;
			setLoading(true);
			fetch(`<?php echo base_url('controller_monitoring/get_master_database'); ?>?paginate=${currentPage}&data_length=${dataLength}&search=${encodeURIComponent(dataSearch || '')}&sort_column=${sortColumn}&sort_direction=${sortDirection}`)
				.then(res => res.json())
				.then(res => {
					setLoading(false);
					const totalPage = Math.ceil(res.total / dataLength) || 1;

					if (currentPage > totalPage) {
						page = totalPage;
						loadData(page, dataLength, resetScroll, dataSearch, sortColumn, sortDirection);
						return;
					}

					const start = dataLength * currentPage - dataLength + 1;
					let end = dataLength * currentPage;
					if (end > res.total) end = res.total;

					startShowData.textContent = start.toLocaleString();
					endShowData.textContent = end.toLocaleString();
					totalData.textContent = res.total.toLocaleString();

					if (res.data && res.data.length > 0) {
						renderTable(res.data);
					} else {
						tableBody.innerHTML = `<tr><td colspan="17" style="text-align:center;">No matching records found</td></tr>`;
					}

					renderPagination(totalPage);

					if (!resetScroll) window.scrollTo(0, currentScroll);
					if (typeof callback === 'function') callback(res);
				})
				.catch(error => {
					setLoading(false);
					console.error("Gagal mengambil data:", error);
				});
		}

		selectDataLength.addEventListener('change', function () {
			const oldDataLength = dataLength;
			const currentStart = (page - 1) * oldDataLength + 1;
			dataLength = parseInt(this.value);
			page = Math.ceil(currentStart / dataLength);
			loadData(page, dataLength, true, searchData.value, sortColumn, sortDirection);
		});

		searchData.addEventListener("input", function () {
			clearTimeout(searchTimeout);
			searchTimeout = setTimeout(() => {
				sortColumn = "";
				sortDirection = "";
				document.querySelectorAll("th .glyphicon").forEach(el => {
					el.classList.remove("glyphicon-sort-by-attributes", "glyphicon-sort-by-attributes-alt");
					el.classList.add("glyphicon-sort");
				});
				page = 1;
				loadData(page, dataLength, true, searchData.value, sortColumn, sortDirection, function(res){
					filterData.textContent = `(filtered from ${res.total_all_data} total entries)`;
				});
				loadData(page, dataLength, true, searchData.value, sortColumn, sortDirection);
			}, 500);
		});

		tableHeaders.forEach(header => {
			header.addEventListener("click", function () {
				const icon = this.querySelector(".glyphicon");
				const columnName = this.textContent.trim().toLowerCase().replace(/ /g, "_");

				document.querySelectorAll("th .glyphicon").forEach(el => {
					if (el !== icon) {
						el.classList.remove("glyphicon-sort-by-attributes", "glyphicon-sort-by-attributes-alt");
						el.classList.add("glyphicon-sort");
					}
				});

				if (sortColumn === columnName && sortDirection === "ASC") {
					sortDirection = "DESC";
					icon.classList.remove("glyphicon-sort", "glyphicon-sort-by-attributes");
					icon.classList.add("glyphicon-sort-by-attributes-alt");
				} else {
					sortColumn = columnName;
					sortDirection = "ASC";
					icon.classList.remove("glyphicon-sort", "glyphicon-sort-by-attributes-alt");
					icon.classList.add("glyphicon-sort-by-attributes");
				}

				page = 1;
				loadData(page, dataLength, true, searchData.value, sortColumn, sortDirection);
			});
		});

		loadData(page, dataLength);
	});
</script>