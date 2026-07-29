<title>PT HANDAL SUKSES KARYA</title>
	<?php $array_hari=array(1=>'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday');$hari=$array_hari[date('N')];?>
	<?php $hari1=date('Y-m-d') ?>
	<?php $jam=date('G:i:s') ?>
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
			<?php $this->load->view('tamplate_table', [
				'headers' => [
					'ORIGINAL BARCODE', 'BRAND', 'COLOR', 'SIZE', 'FOUR DIGIT', 'UNIT', 'QUANTITY', 'PRODUCTION', 'MODEL', 'MODEL CODE', 'ITEM', 
					'USERNAME', 'DATE TIME', 'UPDATED USERNAME', 'UPDATED AT', 'STOCK'
				],
				'controller' => 'controller_monitoring/get_master_database',
				'params' => '?paginate=${currentPage}&data_length=${dataLength}&search=${encodeURIComponent(dataSearch || "")}&sort_column=${sortColumn}&sort_direction=${sortDirection}',
				'action' => false
			]); ?>
				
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