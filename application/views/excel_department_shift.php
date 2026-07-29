<html>
<head>
	<title>Department Shift Summary</title>
	<style>
		body {font-family:calibri}
		table {border-collapse: collapse}	
		
		td {
			padding: 7px 15px;
			color: black;
			font-size: 12px;
		}
		th {
			background: #D3D3D3;
			font-size: 15px;
		}
	</style>
</head>
<body>
<h3 align="center">SUMMARY SHIFT DEPARTMENT <?= strtoupper($department ?? '') ?> SHIFT <?= strtoupper($shift ?? '') ?></h3>
<strong>DATE: <?= date('d-m-Y') ?></strong><br>

<table border="2">
	<thead>
		<tr style="font-weight:bold">
			<th style="width:280px;">MODEL</th>
			<th style="width:230px;">COLOR</th>
			<th style="width:180px;">DESCRIPTION</th>
			<th style="width:50px;">10K</th>
			<th style="width:50px;">10TK</th>
			<th style="width:50px;">11K</th>
			<th style="width:50px;">11TK</th>
			<th style="width:50px;">12K</th>
			<th style="width:50px;">12TK</th>
			<th style="width:50px;">13K</th>
			<th style="width:50px;">13TK</th>
			<th style="width:50px;">1</th>
			<th style="width:50px;">1T</th>
			<th style="width:50px;">2</th>
			<th style="width:50px;">2T</th>
			<th style="width:50px;">3</th>
			<th style="width:50px;">3T</th>
			<th style="width:50px;">4</th>
			<th style="width:50px;">4T</th>
			<th style="width:50px;">5</th>
			<th style="width:50px;">5T</th>
			<th style="width:50px;">6</th>
			<th style="width:50px;">6T</th>
			<th style="width:50px;">7</th>
			<th style="width:50px;">7T</th>
			<th style="width:50px;">8</th>
			<th style="width:50px;">8T</th>
			<th style="width:50px;">9</th>
			<th style="width:50px;">9T</th>
			<th style="width:50px;">10</th>
			<th style="width:50px;">10T</th>
			<th style="width:50px;">11</th>
			<th style="width:50px;">11T</th>
			<th style="width:50px;">12</th>
			<th style="width:50px;">12T</th>
			<th style="width:50px;">13</th>
			<th style="width:50px;">13T</th>
			<th style="width:50px;">14</th>
			<th style="width:50px;">14T</th>
			<th style="width:50px;">15</th>
			<th style="width:50px;">15T</th>
			<th style="width:50px;">16</th>
			<th style="width:50px;">16T</th>
			<th style="width:50px;">17</th>
			<th style="width:50px;">17T</th>
			<th style="width:50px;">18</th>
			<th style="width:50px;">18T</th>
			<th style="width:70px;">TOTAL</th>
		</tr>
	</thead>
	<tbody>
		<?php 
		if (!empty($detail)) {
			foreach ($detail as $row) {
				echo '<tr>';
				echo '<td>' . $row['model'] . '</td>';
				echo '<td>' . $row['color'] . '</td>';
				echo '<td>' . $row['description'] . '</td>';

				$sizes = [
					'10K','10TK','11K','11TK','12K','12TK','13K','13TK',
					'1','1T','2','2T','3','3T','4','4T','5','5T','6','6T',
					'7','7T','8','8T','9','9T','10','10T','11','11T','12','12T',
					'13','13T','14','14T','15','15T','16','16T','17','17T','18','18T'
				];

				foreach ($sizes as $size) {
					$val = isset($row['sizes'][$size]) ? $row['sizes'][$size] : '';
					echo '<td align="center">'.($val == 0 ? '' : $val).'</td>';
				}

				echo '<td align="center"><strong>' . $row['total'] . '</strong></td>';
				echo '</tr>';
			}
		} else {
			echo '<tr><td colspan="48" align="center"><strong>No Data Available</strong></td></tr>';
		}
		?>
	</tbody>
</table>
</body>
</html>
