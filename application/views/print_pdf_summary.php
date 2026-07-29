<!DOCTYPE html>
<html>
<head>
	<title><?php echo date('d-m-Y')."_PDF Summary Daily"; ?></title>
	<style>
		body {
			font-family: calibri;
			margin-left: 3%;
			margin-right: 3%;
		}
		table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 7px 15px;
            color: black;
            font-size: 12px;
        }
        th {
            font-size: 15px;
            font-weight: bold;
            background-color: #f2f2f2;
        }
        .ttd-table {
            border-collapse: collapse;
            width: 60%;
            margin-top: 50px;
            float: right;
            text-align: center;
        }
        .ttd-table td {
            border: 1px solid black;
            height: 70px;
            font-weight: bold;
            vertical-align: bottom;
        }
	</style>
	<script>
		window.onload = function () {
			window.print();
			window.onafterprint = function () {
				window.close();
				window.history.go(-1);
			};
		};
	</script>
</head>
<body>
    <h3 align="center">
        SUMMARY <?php echo strtoupper($tipe) ?> DATE <?php echo $tanggal ?> TIME <?php echo $jam ?>
    </h3>
    <strong>USERNAME: <?php echo $username ?></strong><br>

    <table>
        <thead>
            <tr>
                <th style="width:280px;">MODEL</th>
                <th style="width:230px;">COLOR</th>
                <th style="width:180px;">DESCRIPTION</th>
                <th style="width:490px;">SIZE/QUANTITY</th>
                <th style="width:70px;">TOTAL</th>
            </tr>
        </thead>
        <tbody>
			<?php foreach($detail as $array): ?>
				<tr align="center">
					<td><?= $array->model ?></td>
					<td><?= $array->color ?></td>
					<td><?= $array->description ?></td>
					<td><?= $array->size_quantity ?></td>
					<td><?= $array->total_quantity ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
    </table>	

    <table class="ttd-table">
		<tr>
			<td style="height:50px;"></td>
			<td style="height:50px;"></td>
			<td style="height:50px;"></td>
		</tr>
		<tr>
			<td style="height:15px; font-size:12px; font-weight:bold;">TTD ADMIN</td>
			<td style="height:15px; font-size:12px; font-weight:bold;">TTD GUDANG</td>
			<td style="height:15px; font-size:12px; font-weight:bold;">TTD PACKING</td>
		</tr>
	</table>
</body>
</html>
