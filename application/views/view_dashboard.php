<title>PT HANDAL SUKSES KARYA</title>
<section class="content-header">
    <h1>Stock Monitoring</h1>
</section>
<script>
function animateCount(el, start, end, duration) {
    const range = end - start;
    const startTime = performance.now();

    function step(currentTime) {
        const progress = Math.min((currentTime - startTime) / duration, 1);
        el.textContent = Math.floor(start + range * progress);
        if (progress < 1) {
            requestAnimationFrame(step);
        }
    }

    requestAnimationFrame(step);
}

function scheduleRefresh(targetHour, targetMinute, targetSecond) {
    setInterval(function() {
        const now = new Date();
        if (now.getHours() === targetHour && now.getMinutes() === targetMinute && now.getSeconds() === targetSecond) {
            location.reload();
        }
    }, 1000);
}

function updateData() {
    fetch('<?= site_url("controller_monitoring/update_data") ?>')
        .then(response => response.json())
        .then(data => {
            let hasChanged = [];
            for (const key in data) {
                const el = document.getElementById(`count_${key}`);
                if (el) {
                    const current = parseInt(el.textContent.trim()) || 0;
                    const newVal = parseInt(data[key]) || 0;
                    if (current !== newVal) {
                        animateCount(el, current, newVal, 800);
                        hasChanged.push(key);
                        console.log(`${key} diperbarui: ${newVal}`);
                    }
                }
            }

            // if (hasChanged.includes("receiving")) {
            //     const tbody = document.querySelector('#table_receiving tbody');
            //     tbody.innerHTML = "";
            //     data.result_receiving.forEach(row => {
            //         tbody.innerHTML += `
            //             <tr>
            //                 <td align="center">${row.date_time}</td>
            //                 <td align="center">${row.original_barcode}</td>
            //                 <td align="center">${row.model}</td>
            //                 <td align="center">${row.color}</td>
            //                 <td align="center">${row.size}</td>
            //                 <td align="center">${row.quantity}</td>
            //                 <td align="center">${row.username}</td>
            //                 <td align="center">${row.scan_no}</td>
            //             </tr>
            //         `;
            //     });
            // }

            // if (hasChanged.includes("shipping")) {
            //     const tbody = document.querySelector('#table_shipping tbody');
            //     tbody.innerHTML = "";
            //     data.result_shipping.forEach(row => {
            //         tbody.innerHTML += `
            //             <tr>
            //                 <td align="center">${row.date_time}</td>
            //                 <td align="center">${row.original_barcode}</td>
            //                 <td align="center">${row.model}</td>
            //                 <td align="center">${row.color}</td>
            //                 <td align="center">${row.size}</td>
            //                 <td align="center">${row.quantity}</td>
            //                 <td align="center">${row.username}</td>
            //                 <td align="center">${row.scan_no}</td>
            //             </tr>
            //         `;
            //     });
            // }

			if (data.data_warehouse) {
                data.data_warehouse.forEach(item => {
                    const totalEl = document.querySelector(`.info-box-number[data-item="${item.item}"]`);
					const progressEl = document.querySelector(`.progress-bar[data-item="${item.item}"]`);
					const statusEl = document.querySelector(`.progress-description[data-item="${item.item}"]`);

					if (totalEl && progressEl && statusEl) {
						const currentTotal = parseInt(totalEl.textContent.trim()) || 0;
						const newTotal = parseInt(item.total) || 0;

						if (currentTotal !== newTotal) {
							animateCount(totalEl, currentTotal, newTotal, 800);
						}

						progressEl.style.width = `${item.status}%`;
						statusEl.textContent = `${item.status}% of Stock in Warehouse`;
					}
				});
            }

			if (data.data_detail_shift) {
				data.data_detail_shift.forEach(item => {
					const totalEl   = document.querySelector(`.label.bg-primary[data-username="${item.username}"]`);
					const percentEl = document.querySelector(`.label.bg-teal[data-username="${item.username}"]`);
					const progressEl = document.querySelector(`.progress-bar[data-username="${item.username}"]`);

					if (totalEl && percentEl && progressEl) {

						const currentTotal = parseInt(totalEl.textContent.trim()) || 0;
						const newTotal = parseInt(item.total) || 0;

						if (currentTotal !== newTotal) {
							animateCount(totalEl, currentTotal, newTotal, 800);
						}

						percentEl.textContent = `${item.status} %`;
						progressEl.style.width = `${item.status}%`;

						progressEl.classList.remove(
							"progress-bar-danger",
							"progress-bar-yellow",
							"progress-bar-success",
							"progress-bar-info"
						);

						if (item.status > 25) {
							progressEl.classList.add("progress-bar-danger");
						} else if (item.status >= 10 && item.status <= 25) {
							progressEl.classList.add("progress-bar-yellow");
						} else if (item.status >= 5 && item.status < 10) {
							progressEl.classList.add("progress-bar-success");
						} else {
							progressEl.classList.add("progress-bar-info");
						}
					}
				});
			}

			if (data.data_detail_department_shift) {
				Object.entries(data.data_detail_department_shift).forEach(([department, shifts]) => {
					Object.entries(shifts).forEach(([shiftName, total]) => {
						const counterEl = document.querySelector(
							`h6[data-department="${department}"][data-shift="${shiftName}"]`
						);

						if (counterEl) {
							const currentVal = parseInt(counterEl.textContent.trim()) || 0;
							const newVal = parseInt(total) || 0;

							if (currentVal !== newVal) {
								animateCount(counterEl, currentVal, newVal, 800);
							}
						}
					});
				});
			}

			if (hasChanged.length > 0) {
				myChart.data.labels = data.chart.labels;
				
				data.chart.receiving.forEach((val, idx) => {
					if (myChart.data.datasets[0].data[idx] !== val) {
						myChart.data.datasets[0].data[idx] = val;
					}
				});

				data.chart.shipping.forEach((val, idx) => {
					if (myChart.data.datasets[1].data[idx] !== val) {
						myChart.data.datasets[1].data[idx] = val;
					}
				});

				myChart.update();
			}

        })
        .catch(err => console.error("Gagal update count:", err));
}

setInterval(updateData, 10000);
scheduleRefresh(7, 0, 0);
</script>

<!-- Main content -->
<section class="content">
	<!-- Small boxes (Stat box) -->
	<div class="row">
        <div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-aqua">
				<div class="inner">
					<span id="count_first_stock" class="info-box-number" style="font-size:40px" data-counter="<?php
						$nol = '0';
						if ($stock_awal == '') {
							echo $nol;
						} else {
							echo $stock_awal; 
						}?>">0
					</span>
					<h4>First Stock</h4>
				</div>
				<div class="icon">
					<i class="ion ion-cube"></i>
				</div>
			</div>
        </div>
        <!-- /.col -->
		
		<div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-green">
				<div class="inner">
					<span id="count_receiving" class="info-box-number" style="font-size:40px" data-counter="<?php
						$nol = '0';
						if ($receiving == '') {
							echo $nol;
						} else {
							echo $receiving; 
						}?>">0
					</span>
					<h4>Receiving</h4>
				</div>
				<div class="icon">
					<i class="ion ion-arrow-down-c"></i>
				</div>
			</div>
        </div>
        <!-- ./col -->
		
        <div class="col-lg-3 col-xs-6">
			<!-- small box -->
			<div class="small-box bg-yellow">
				<div class="inner">
					<span id="count_shipping" class="info-box-number" style="font-size:40px" data-counter="<?php
						$nol = '0';
						if ($shipping == '') {
							echo $nol;
						} else {
							echo $shipping; 
						}?>">0
					</span>
					<h4>Shipping</h4>
				</div>
				<div class="icon">
					<i class="ion ion-arrow-up-c"></i>
				</div>
			</div>
        </div>
		<!-- ./col -->
		
        <div class="col-lg-3 col-xs-6">
          	<!-- small box -->
			<div class="small-box bg-red">
				<div class="inner">
					<span id="count_stock_akhir" class="info-box-number" style="font-size:40px" data-counter="<?php
						$nol = '0';
						if ($stock_akhir == '') {
							echo $nol;
						} else {
							echo $stock_akhir; 
						}?>">0
					</span>
					<h4>Warehouse Stock</h4>
				</div>
				<div class="icon">
					<i class="ion ion-cube"></i>
				</div>
			</div>
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
	
	<!-- Small boxes (Stat box) -->
	<div class="row">
        <div class="col-md-5 col-sm-5 col-xs-12">
			<!-- small box -->
			<div class="box">
				<div class="box-header">
					<i class="fa fa-area-chart"></i>
					<h3 class="box-title">Chart Daily</h3>
					<div class="pull-right box-tools">
						<button type="button" class="btn btn-sm" data-widget="collapse"><i class="fa fa-minus"></i></button>
					</div>
				</div>
				<div class="box-body" style="position:relative;height:530px;">
					<div class="chart">
						<canvas id="canvas_daily" style="height:510px;"></canvas>
					</div>
				</div>
			</div>
        </div>
        <!-- /.col -->
		
		<div class="col-md-4 col-sm-4 col-xs-12">
			<!-- small box -->
			<div class="box">
				<div class="box-header">
					<i class="fa fa-area-chart"></i>
					<h3 class="box-title">Scan by Shift on <?php echo $kemarin; ?></h3>
					<div class="pull-right box-tools">
						<button type="button" class="btn btn-sm" data-widget="collapse"><i class="fa fa-minus"></i></button>
					</div>
				</div>
				<div class="box-body" style="position:relative;height:530px;">
					<table id="example2" class="table table-bordered table-hover">
						<thead>
							<th style="width:10px">NO</th>
							<th>SHIFT</th>
							<th>STATUS</th>
							<th>PERCENT</th>
							<th style="width:10px">TOTAL</th>
						</thead>
						<tbody>
							<?php $no=1; 
								foreach($detail_shift as $data) { ?>
							<tr>
								<td><?php echo $no++; ?></td>
								<td><?php echo $data->username; ?></td>
								<?php if ($data->status > "25") { ?>
								<td>
									<div class="progress progress-sm">
										<div class="progress-bar progress-bar-danger" style="width:<?php echo $data->status; ?>%" data-username="<?php echo $data->username; ?>"></div>
									</div>
								</td>
								<?php } else if ($data->status >= "10" and $data->status <= "25") { ?>
								<td>
									<div class="progress progress-sm">
										<div class="progress-bar progress-bar-yellow" style="width:<?php echo $data->status; ?>%" data-username="<?php echo $data->username; ?>"></div>
									</div>
								</td>
								<?php } else if ($data->status >= "5" and $data->status <= "10") { ?>
								<td>
									<div class="progress progress-sm">
										<div class="progress-bar progress-bar-success" style="width:<?php echo $data->status; ?>%" data-username="<?php echo $data->username; ?>"></div>
									</div>
								</td>
								<?php } else if ($data->status >= "0" and $data->status <= "5") { ?>
								<td>
									<div class="progress progress-sm">
										<div class="progress-bar progress-bar-info" style="width:<?php echo $data->status; ?>%" data-username="<?php echo $data->username; ?>"></div>
									</div>
								</td>
								<?php } ?>
								<td><span class="label bg-teal" data-username="<?php echo $data->username; ?>"><?php echo $data->percent; ?> %</td>
								<td><span class="label bg-primary" data-username="<?php echo $data->username; ?>"><?php echo $data->total; ?></span></td>								
							</tr>
							<?php }	?>
						</tbody>
					</table>
				</div>
			</div>
        </div>
        <!-- /.col -->
		
        <div class="col-md-3 col-sm-3 col-xs-12">
			<!-- small box -->
			<div class="box">
				<div class="box-header">
					<i class="fa fa-area-chart"></i>
					<h3 class="box-title">Chart Warehouse</h3>
					<div class="pull-right box-tools">
						<button type="button" class="btn btn-sm" data-widget="collapse"><i class="fa fa-minus"></i></button>
					</div>
				</div>
				<div class="box-body" style="position:relative;height:530px;overflow-y:auto;">
					<?php 
						foreach($detail_warehouse as $data) { ?>
						<?php if ($data->item == "IP") { ?>
						<div class="info-box bg-red">
							<span class="info-box-icon"><i class="ion ion-ios-box-outline"></i></span>
							<div class="info-box-content">
								<span class="info-box-text" style="font-size:15px" data-item="<?php echo $data->item; ?>"><?php echo $data->item; ?></span>
								<span class="info-box-number" style="font-size:20px" data-item="<?php echo $data->item; ?>" data-counter="<?php echo $data->total; ?>">0</span>
								<div class="progress">
									<div class="progress-bar" data-item="<?php echo $data->item; ?>" style="width:<?php echo $data->status; ?>%" ></div>
								</div>
								<span class="progress-description" style="font-size:12px" data-item="<?php echo $data->item; ?>">
									<?php echo $data->status; ?>% of Stock in Warehouse
								</span>
							</div>
						</div>
						<?php } else if ($data->item == "PHYLON") { ?>
						<div class="info-box bg-orange">
							<span class="info-box-icon"><i class="ion ion-ios-box-outline"></i></span>
							<div class="info-box-content">
								<span class="info-box-text" style="font-size:15px" data-item="<?php echo $data->item; ?>"><?php echo $data->item; ?></span>
								<span class="info-box-number" style="font-size:20px" data-item="<?php echo $data->item; ?>" data-counter="<?php echo $data->total; ?>">0</span>
								<div class="progress">
									<div class="progress-bar" data-item="<?php echo $data->item; ?>" style="width:<?php echo $data->status; ?>%" ></div>
								</div>
								<span class="progress-description" style="font-size:12px" data-item="<?php echo $data->item; ?>">
									<?php echo $data->status; ?>% of Stock in Warehouse
								</span>
							</div>
						</div>
						<?php } else if ($data->item == "BLOKER") { ?>
						<div class="info-box bg-green">
							<span class="info-box-icon"><i class="ion ion-ios-box-outline"></i></span>
							<div class="info-box-content">
								<span class="info-box-text" style="font-size:15px" data-item="<?php echo $data->item; ?>"><?php echo $data->item; ?></span>
								<span class="info-box-number" style="font-size:20px" data-item="<?php echo $data->item; ?>" data-counter="<?php echo $data->total; ?>">0</span>
								<div class="progress">
									<div class="progress-bar" data-item="<?php echo $data->item; ?>" style="width:<?php echo $data->status; ?>%" ></div>
								</div>
								<span class="progress-description" style="font-size:12px" data-item="<?php echo $data->item; ?>">
									<?php echo $data->status; ?>% of Stock in Warehouse
								</span>
							</div>
						</div>
						<?php } else if ($data->item == "PAINT") { ?>
						<div class="info-box bg-light-blue">
							<span class="info-box-icon"><i class="ion ion-ios-box-outline"></i></span>
							<div class="info-box-content">
								<span class="info-box-text" style="font-size:15px" data-item="<?php echo $data->item; ?>"><?php echo $data->item; ?></span>
								<span class="info-box-number" style="font-size:20px" data-item="<?php echo $data->item; ?>" data-counter="<?php echo $data->total; ?>">0</span>
								<div class="progress">
									<div class="progress-bar" data-item="<?php echo $data->item; ?>" style="width:<?php echo $data->status; ?>%" ></div>
								</div>
								<span class="progress-description" style="font-size:12px" data-item="<?php echo $data->item; ?>">
									<?php echo $data->status; ?>% of Stock in Warehouse
								</span>
							</div>
						</div>
						<?php } else if ($data->item == "RUBBER") { ?>
						<div class="info-box bg-yellow">
							<span class="info-box-icon"><i class="ion ion-ios-box-outline"></i></span>
							<div class="info-box-content">
								<span class="info-box-text" style="font-size:15px" data-item="<?php echo $data->item; ?>"><?php echo $data->item; ?></span>
								<span class="info-box-number" style="font-size:20px" data-item="<?php echo $data->item; ?>" data-counter="<?php echo $data->total; ?>">0</span>
								<div class="progress">
									<div class="progress-bar" data-item="<?php echo $data->item; ?>" style="width:<?php echo $data->status; ?>%" ></div>
								</div>
								<span class="progress-description" style="font-size:12px" data-item="<?php echo $data->item; ?>">
									<?php echo $data->status; ?>% of Stock in Warehouse
								</span>
							</div>
						</div>
						<?php } else if ($data->item == "GOOD SOLE") { ?>
						<div class="info-box bg-purple">
							<span class="info-box-icon"><i class="ion ion-ios-box-outline"></i></span>
							<div class="info-box-content">
								<span class="info-box-text" style="font-size:15px" data-item="<?php echo $data->item; ?>"><?php echo $data->item; ?></span>
								<span class="info-box-number" style="font-size:20px" data-item="<?php echo $data->item; ?>" data-counter="<?php echo $data->total; ?>">0</span>
								<div class="progress">
									<div class="progress-bar" data-item="<?php echo $data->item; ?>" style="width:<?php echo $data->status; ?>%" ></div>
								</div>
								<span class="progress-description" style="font-size:12px" data-item="<?php echo $data->item; ?>">
									<?php echo $data->status; ?>% of Stock in Warehouse
								</span>
							</div>
						</div>
						<?php } else { ?>
						<div class="info-box bg-gray">
							<span class="info-box-icon"><i class="ion ion-ios-box-outline"></i></span>
							<div class="info-box-content">
								<span class="info-box-text" style="font-size:15px" data-item="<?php echo $data->item; ?>"><?php echo $data->item; ?></span>
								<span class="info-box-number" style="font-size:20px" data-item="<?php echo $data->item; ?>" data-counter="<?php echo $data->total; ?>">0</span>
								<div class="progress">
									<div class="progress-bar" data-item="<?php echo $data->item; ?>" style="width:<?php echo $data->status; ?>%" ></div>
								</div>
								<span class="progress-description" style="font-size:12px" data-item="<?php echo $data->item; ?>">
									<?php echo $data->status; ?>% of Stock in Warehouse
								</span>
							</div>
						</div>
						<?php } ?>
					<?php }	?>
				</div>
			</div>
        </div>
        <!-- /.col -->

		<div class="col-lg-3 col-md-6 col-sm-12" style="margin-bottom:15px;">
			<div class="bg-red" style="color: #fff; padding: 15px; box-shadow: 0 6px 16px rgba(0,0,0,0.25); transition: transform 0.2s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.35)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 6px 16px rgba(0,0,0,0.25)';">
				<div style="text-align:center; margin-bottom:10px;">
					<span style="font-size:26px; font-weight:700; letter-spacing:1px; display:inline-block;" data-item="<?php echo $data->item; ?>">CMP</span>
				</div>
				<div style="height:3px; background:rgba(255,255,255,0.25); border-radius:2px; margin-bottom:10px; overflow:hidden;">
					<div style="height:100%; background-color:#ffc107; width:<?php echo $data->status; ?>%; transition:width 0.6s ease;"></div>
				</div>
				<div style="display:flex; justify-content:space-between; text-align:center; background:rgba(255,255,255,0.1); border-radius:10px; padding:10px 0;">
					<div style="flex:1;">
						<p style="font-size:14px; margin-bottom:4px; font-weight:500; opacity:0.9;">Shift Pagi</p>
						<h6 data-department="CMP" data-shift="Pagi" style="font-size:18px; font-weight:700; margin:0;" data-counter="<?= $detail_department_shift['CMP']['Pagi'] ?? 0; ?>">0</h6>
					</div>
					<div style="flex:1; border-left:1px solid rgba(255,255,255,0.4); border-right:1px solid rgba(255,255,255,0.4);">
						<p style="font-size:14px; margin-bottom:4px; font-weight:500; opacity:0.9;">Shift Siang</p>
						<h6 data-department="CMP" data-shift="Siang" style="font-size:18px; font-weight:700; margin:0;" data-counter="<?= $detail_department_shift['CMP']['Siang'] ?? 0; ?>>">0</h6>
					</div>
					<div style="flex:1;">
						<p style="font-size:14px; margin-bottom:4px; font-weight:500; opacity:0.9;">Shift Malam</p>
						<h6 data-department="CMP" data-shift="Malam" style="font-size:18px; font-weight:700; margin:0;" data-counter="<?= $detail_department_shift['CMP']['Malam'] ?? 0; ?>">0</h6>
					</div>
				</div>
			</div>
		</div>
		<!-- /.col -->

		<div class="col-lg-3 col-md-6 col-sm-12" style="margin-bottom:15px;">
			<div class="bg-yellow" style="color: #fff; padding: 15px; box-shadow: 0 6px 16px rgba(0,0,0,0.25); transition: transform 0.2s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.35)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 6px 16px rgba(0,0,0,0.25)';">
				<div style="text-align:center; margin-bottom:10px;">
					<span style="font-size:26px; font-weight:700; letter-spacing:1px; display:inline-block;" data-item="<?php echo $data->item; ?>">IP</span>
				</div>
				<div style="height:3px; background:rgba(255,255,255,0.25); border-radius:2px; margin-bottom:10px; overflow:hidden;">
					<div style="height:100%; background-color:#ffc107; width:<?php echo $data->status; ?>%; transition:width 0.6s ease;"></div>
				</div>
				<div style="display:flex; justify-content:space-between; text-align:center; background:rgba(255,255,255,0.1); border-radius:10px; padding:10px 0;">
					<div style="flex:1;">
						<p style="font-size:14px; margin-bottom:4px; font-weight:500; opacity:0.9;">Shift Pagi</p>
						<h6 data-department="IP" data-shift="Pagi" style="font-size:18px; font-weight:700; margin:0;" data-counter="<?= $detail_department_shift['IP']['Pagi'] ?? 0; ?>">0</h6>
					</div>
					<div style="flex:1; border-left:1px solid rgba(255,255,255,0.4); border-right:1px solid rgba(255,255,255,0.4);">
						<p style="font-size:14px; margin-bottom:4px; font-weight:500; opacity:0.9;">Shift Siang</p>
						<h6 data-department="IP" data-shift="Siang" style="font-size:18px; font-weight:700; margin:0;" data-counter="<?= $detail_department_shift['IP']['Siang'] ?? 0; ?>">0</h6>
					</div>
					<div style="flex:1;">
						<p style="font-size:14px; margin-bottom:4px; font-weight:500; opacity:0.9;">Shift Malam</p>
						<h6 data-department="IP" data-shift="Malam" style="font-size:18px; font-weight:700; margin:0;" data-counter="<?= $detail_department_shift['IP']['Malam'] ?? 0; ?>">0</h6>
					</div>
				</div>
			</div>
		</div>
        <!-- /.col -->

		<div class="col-lg-3 col-md-6 col-sm-12"style="margin-bottom:15px;">
			<div class="bg-light-blue" style="color: #fff; padding: 15px; box-shadow: 0 6px 16px rgba(0,0,0,0.25); transition: transform 0.2s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.35)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 6px 16px rgba(0,0,0,0.25)';">
				<div style="text-align:center; margin-bottom:10px;">
					<span style="font-size:26px; font-weight:700; letter-spacing:1px; display:inline-block;" data-item="<?php echo $data->item; ?>">PAINT</span>
				</div>
				<div style="height:3px; background:rgba(255,255,255,0.25); border-radius:2px; margin-bottom:10px; overflow:hidden;">
					<div style="height:100%; background-color:#ffc107; width:<?php echo $data->status; ?>%; transition:width 0.6s ease;"></div>
				</div>
				<div style="display:flex; justify-content:space-between; text-align:center; background:rgba(255,255,255,0.1); border-radius:10px; padding:10px 0;">
					<div style="flex:1;">
						<p style="font-size:14px; margin-bottom:4px; font-weight:500; opacity:0.9;">Shift Pagi</p>
						<h6 data-department="PAIN" data-shift="Pagi" style="font-size:18px; font-weight:700; margin:0;" data-counter="<?= $detail_department_shift['PAIN']['Pagi'] ?? 0; ?>">0</h6>
					</div>
				</div>
			</div>
		</div>
        <!-- /.col -->

		<div class="col-lg-3 col-md-6 col-sm-12" zz>
			<div class="bg-green" style="color: #fff; padding: 15px; box-shadow: 0 6px 16px rgba(0,0,0,0.25); transition: transform 0.2s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.35)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 6px 16px rgba(0,0,0,0.25)';">
				<div style="text-align:center; margin-bottom:10px;">
					<span style="font-size:26px; font-weight:700; letter-spacing:1px; display:inline-block;" data-item="<?php echo $data->item; ?>">PHYLON</span>
				</div>
				<div style="height:3px; background:rgba(255,255,255,0.25); border-radius:2px; margin-bottom:10px; overflow:hidden;">
					<div style="height:100%; background-color:#ffc107; width:<?php echo $data->status; ?>%; transition:width 0.6s ease;"></div>
				</div>
				<div style="display:flex; justify-content:space-between; text-align:center; background:rgba(255,255,255,0.1); border-radius:10px; padding:10px 0;">
					<div style="flex:1;">
						<p style="font-size:14px; margin-bottom:4px; font-weight:500; opacity:0.9;">Shift Pagi</p>
						<h6 data-department="PHYLON" data-shift="Pagi" style="font-size:18px; font-weight:700; margin:0;" data-counter="<?= $detail_department_shift['PHYLON']['Pagi'] ?? 0; ?>">0</h6>
					</div>
					<div style="flex:1; border-left:1px solid rgba(255,255,255,0.4); border-right:1px solid rgba(255,255,255,0.4);">
						<p style="font-size:14px; margin-bottom:4px; font-weight:500; opacity:0.9;">Shift Siang</p>
						<h6 data-department="PHYLON" data-shift="Siang" style="font-size:18px; font-weight:700; margin:0;" data-counter="<?= $detail_department_shift['PHYLON']['Siang'] ?? 0; ?>">0</h6>
					</div>
					<div style="flex:1;">
						<p style="font-size:14px; margin-bottom:4px; font-weight:500; opacity:0.9;">Shift Malam</p>
						<h6 data-department="PHYLON" data-shift="Malam" style="font-size:18px; font-weight:700; margin:0;" data-counter="<?= $detail_department_shift['PHYLON']['Malam'] ?? 0; ?>">0</h6>
					</div>
				</div>
			</div>
		</div>
        <!-- /.col -->

    </div>
	<!-- /.row -->
	
	<!-- Small boxes (Stat box) -->
	<!-- <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12"> -->
			<!-- small box -->
			<!-- <div class="box">
				<div class="box-header">
					<i class="fa fa-th-large"></i>
					<h3 class="box-title">Scan Receiving</h3>
					<div class="pull-right box-tools">
						<button type="button" class="btn btn-sm" data-widget="collapse"><i class="fa fa-minus"></i></button>
					</div>
				</div>
				<div class="box-body">
					<table id="table_receiving" class="table table-condensed table-bordered">
						<thead>
							<tr class="bg-green">
								<td align="center"><label>DATE/TIME</label></td>
								<td align="center"><label>ORIGINAL BARCODE</label></td>
								<td align="center"><label>MODEL</label></td>
								<td align="center"><label>COLOR</label></td>
								<td align="center"><label>SIZE</label></td>
								<td align="center"><label>QUANTITY</label></td>
								<td align="center"><label>USERNAME</label></td>
								<td align="center"><label>SCAN NO</label></td>    
							</tr>
						</thead>
						<tbody>
						<?php foreach ($result_receiving->result() as $row) { ?>                                            
							<tr>
								<td align="center"><?php echo $row->date_time; ?></td>
								<td align="center"><?php echo $row->original_barcode; ?></td>
								<td align="center"><?php echo $row->model; ?></td>
								<td align="center"><?php echo $row->color; ?></td> 
								<td align="center"><?php echo $row->size; ?></td>
								<td align="center"><?php echo $row->quantity; ?></td>
								<td align="center"><?php echo $row->username; ?></td>
								<td align="center"><?php echo $row->scan_no; ?></td>                                       
							</tr>
						<?php } ?>                                      
						</tbody>
					</table>
				</div>
			</div>
        </div> -->
        <!-- /.col -->
		
        <div class="col-md-6 col-sm-6 col-xs-12">
			<!-- small box -->
			<!-- <div class="box">
				<div class="box-header">
					<i class="fa fa-th-large"></i>
					<h3 class="box-title">Scan Shipping</h3>
					<div class="pull-right box-tools">
						<button type="button" class="btn btn-sm" data-widget="collapse"><i class="fa fa-minus"></i></button>
					</div>
				</div>
				<div class="box-body">
					<table id="table_shipping" class="table table-condensed table-bordered">
						<thead>
							<tr class="bg-orange">
								<td align="center"><label>DATE/TIME</label></td>
								<td align="center"><label>ORIGINAL BARCODE</label></td>
								<td align="center"><label>MODEL</label></td>
								<td align="center"><label>COLOR</label></td>
								<td align="center"><label>SIZE</label></td>
								<td align="center"><label>QUANTITY</label></td>
								<td align="center"><label>USERNAME</label></td>
								<td align="center"><label>SCAN NO</label></td>   
							</tr>
						</thead>
						<tbody style="border-color: green">
						<?php foreach ($result_shipping->result() as $row) { ?>                                         
							<tr>
								<td align="center"><?php echo $row->date_time; ?></td>
								<td align="center"><?php echo $row->original_barcode; ?></td>
								<td align="center"><?php echo $row->model; ?></td>
								<td align="center"><?php echo $row->color; ?></td> 
								<td align="center"><?php echo $row->size; ?></td>
								<td align="center"><?php echo $row->quantity; ?></td>
								<td align="center"><?php echo $row->username; ?></td>
								<td align="center"><?php echo $row->scan_no; ?></td>                                           
							</tr>
						<?php } ?>                                    
						</tbody>
					</table>
				</div>
			</div>
        </div> -->
        <!-- /.col -->
    <!-- </div> -->
	<!-- /.row -->
</section>