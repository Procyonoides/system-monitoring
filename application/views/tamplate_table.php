<style>
	#mytable {
		table-layout: auto;
		width: 100%;
		border-collapse: collapse;
	}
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
							<?php foreach($headers as $row): ?>
								<th><div class="th-container"><?= $row ?> <span class="glyphicon glyphicon-sort"></span></div></th>
							<?php endforeach; ?>
							<?php if (isset($action)): if ($action === true): ?>
								<th width="200">ACTION</th>
							<?php endif; endif; ?>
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
                <ul id="pagination" class="pagination pagination-sm" style="margin: 0;"></ul>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	document.addEventListener("DOMContentLoaded", function () {
		const selectDataLength = document.getElementById("data-length");
		window.searchData = document.getElementById("data-search");
		const startShowData = document.getElementById("start");
		const endShowData = document.getElementById("end");
		const totalData = document.getElementById("total");
		const filterData = document.getElementById("filter");
		const tableBody = document.getElementById("data-master");
		const pagination = document.getElementById("pagination");
		const tableHeaders = document.querySelectorAll("th");

		window.page = 1;
		window.dataLength = parseInt(selectDataLength.value);
		window.searchTimeout = null;
		window.sortColumn = "";
		window.sortDirection = "";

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
				<?= json_encode($headers); ?>.forEach(header => {
					const key = header.toLowerCase().replace(/\s+/g, "_");
					const td = document.createElement("td");
					if (typeof row[key] === "string" && row[key].includes("<span")) {
						td.innerHTML = row[key];
					} else {
						td.textContent = row[key] !== undefined ? row[key] : "-";
					}
					tr.appendChild(td);
				});
				const actionTd = document.createElement("td");
				<?php if (isset($action)): if ($action === true): ?>
					actionTd.innerHTML = `
						<a href="javascript:void(0);" class="edit_record btn btn-info btn-sm" 
						data-barcode="${row.original_barcode}">
							<i class="fa fa-pencil"></i> Edit
						</a>
						<a href="javascript:void(0);" class="delete_record btn btn-danger btn-sm" 
						data-barcode="${row.original_barcode}">
							<i class="fa fa-trash-o"></i> Delete
						</a>
					`;
				<?php endif; endif; ?>
				tr.appendChild(actionTd);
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

		function adjustTableColumnWidth() {
			const table = document.getElementById("mytable");
			const headers = table.querySelectorAll("th");
			const rows = table.querySelectorAll("tbody tr");

			headers.forEach((header, colIndex) => {
				let maxWidth = header.offsetWidth;

				rows.forEach(row => {
					const cell = row.cells[colIndex];
					if (cell) {
						const cellWidth = cell.scrollWidth;
						if (cellWidth > maxWidth) {
							maxWidth = cellWidth;
						}
					}
				});

				header.style.minWidth = `${maxWidth}px`;
				header.style.maxWidth = `${maxWidth}px`;
				rows.forEach(row => {
					if (row.cells[colIndex]) {
						row.cells[colIndex].style.minWidth = `${maxWidth}px`;
						row.cells[colIndex].style.maxWidth = `${maxWidth}px`;
					}
				});
			});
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
			fetch(`<?php echo base_url($controller); ?>` + `<?= $params ?>`)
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
						adjustTableColumnWidth();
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

		searchData.addEventListener( "input", function () {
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