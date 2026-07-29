<title>PT HANDAL SUKSES KARYA</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<!-- Main content -->
<section class="content">
	<div class="box">
		<div class="box-header">
			<i class="fa fa-file-excel-o"></i>
			<h3 class="box-title">Add Barcode By Excel</h3>
		</div>
		<div class="box-body">
			<div class="body table-responsive">
				<form method="post" action="<?php echo base_url('controller_monitoring/import_add_barcode'); ?>" enctype="multipart/form-data">
					<div class="form-group">
						<div class="form-line">
							<input type="file" id="upload_excel" name="upload_excel" class="form-control" placeholder="masukkan file excel" required>
						</div>
					</div>
					<div class="table-responsive" style="max-height:400px; overflow:auto; margin-top:15px;">
						<table class="table table-bordered table-striped table-hover">
							<thead>
								<th>ORIGINAL BARCODE</th>
								<th>BRAND</th>
								<th>COLOR</th>
								<th>SIZE</th>
								<th>FOUR DIGIT</th>
								<th>UNIT</th>
								<th>QUANTITY</th>
								<th>PRODUCTION</th>
								<th>MODEL</th>
								<th>MODEL CODE</th>
								<th>ITEM</th>
								<th>USER</th>
								<th>DATE</th>
								<th>STOCK</th>
							</thead>
							<tbody id="preview_excel"></tbody>
						</table>
					</div>
					<div id="preview_excel" style="margin-top:20px;"></div>
					<button type="button" class="btn btn-warning" style="margin-left:87%" onclick="javascript:history.go(-1)">
                       	<i class="fa fa-remove"> Cancel</i>
                   	</button>
					<button type='submit' class='btn btn-info' name='import' style='margin-left:5px'>
						<i class='fa fa-upload'> Import</i>
					</button>
				</form>
			</div>
		</div>
	</div>
</section>
<script>
document.getElementById('upload_excel').addEventListener('change', function(event) {
    const file = event.target.files[0];

    if (!file) {
        console.log("Belum ada file yang dipilih.");
        return;
    }

    const allowedTypes = [
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-excel'
    ];
    if (!allowedTypes.includes(file.type)) {
        alert("Hanya file Excel (.xls / .xlsx) yang diperbolehkan!");
        event.target.value = "";
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, { type: 'array' });
        const firstSheetName = workbook.SheetNames[0];
        const worksheet = workbook.Sheets[firstSheetName];
        const jsonData = XLSX.utils.sheet_to_json(worksheet, { header: 1 });

        let html = "";

        if (jsonData.length > 1) {
            for (let i = 1; i < jsonData.length; i++) {
                html += "<tr>";
                jsonData[i].forEach((cell) => {
                    html += `<td>${cell !== undefined && cell !== "" ? cell : "-"}</td>`;
                });
				if (jsonData[i].length < 14) {
                    for (let j = jsonData[i].length; j < 14; j++) {
                        html += `<td>-</td>`;
                    }
                }
                html += "</tr>";
            }
        } else {
            html = `
                <tr>
                    <td colspan="14" class="text-center text-danger">
                        <strong>Perhatian!</strong> File Excel kosong atau tidak memiliki data.
                    </td>
                </tr>
            `;
        }
        document.getElementById("preview_excel").innerHTML = html;
    };

    reader.readAsArrayBuffer(file);
});
</script>