<style>
	#table-receiving,
	.table-responsive-wrapper {
		width: 100%;
		overflow-x: auto;
		overflow-y: hidden;
	}

	#table-receiving,
	.table-responsive-wrapper table {
		min-width: 1750px;
		table-layout: fixed;
	}

	#table-receiving th,
	#table-receiving td {
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
	}
	
</style>

<div class="<?= $table_size ?>">
    <!-- small box -->
    <div class="box">
        <div class="box-header">
            <i class="<?= $table_icon ?>"></i>
	    	<h3 class="box-title"><?= $table_title ?></h3>
		    <div class="pull-right box-tools">
				<?php if (!empty($table_extention_button)): ?>
					<?php foreach ($table_extention_button as $button): ?>
						<?php if (!empty($button['list'])): ?>
							<div class="btn-group">
								<button type="button" class="<?= !empty($button['class']) ? $button['class'] : 'btn btn-sm' ?>" data-toggle="dropdown"><i class="<?= $button['icon'] ?>"> <?= $button['name'] ?></i></button>
								<button type="button" class="<?= !empty($button['class']) ? $button['class'] : 'btn btn-sm' ?> dropdown-toggle" data-toggle="dropdown"><span class="caret"></span><span class="sr-only">Toggle Dropdown</span></button>
								<ul class="dropdown-menu" role="menu">
									<?php foreach($button['list'] as $list): ?>
										<?php if(!empty($list['type']) && $list['type'] == 'divider'): ?>
											<li class="divider"></li>
										<?php else: ?>
											<li id="<?= $table_id ?>-<?= $button['id'] ?>-<?= $list['id'] ?>">
												<a href="<?= !empty($list['url']) ? $list['url'] : '#' ?>"><?= $list['label'] ?></a>
											</li>
										<?php endif; ?>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php else: ?>
							<button type="<?= !empty($button['type']) ? $button['type'] : 'button' ?>" id="<?= $table_id ?>-<?= $button['id'] ?>" class="<?= !empty($button['class']) ? $button['class'] : 'btn btn-sm' ?>">
								<?php if (!empty($button['icon'])): ?>
									<i class="<?= $button['icon'] ?>" style="margin-right: 5px;"></i>
								<?php endif; ?>
								<?= !empty($button['name']) ? $button['name'] : '' ?>
							</button>
						<?php endif; ?>
					<?php endforeach; ?>
				<?php endif; ?>
				<?php if (!empty($table_minimize) && $table_minimize === true): ?>
					<button type="button" class="btn btn-sm" data-widget="collapse">
						<i class="fa fa-minus"></i>
					</button>
				<?php endif; ?>
			</div>
        </div>
        <div class="box-body">
			<div class="row" style="margin-bottom: 1%;">
				<div id="<?= $table_id ?>-length" class="form-inline col-sm-6">
					<span>Show</span>
					<select class="form-control input-sm" style="width: 75px;">
						<option value="10" selected>10</option>
						<option value="25">25</option>
						<option value="50">50</option>
						<option value="100">100</option>
					</select>
					<span>entries</span>
				</div>
				<div id="<?= $table_id ?>-search" class="form-inline text-right col-sm-6">
					<span>Search:</span>
					<input type="text" class="form-control input-sm">
				</div>
			</div>
			<div class="row">
				<div class="col-sm-12">
					<div class="table-responsive-wrapper">
						<table id="<?= $table_id ?>" class="table table-bordered table-hover" style="margin-bottom:1%">
							<thead>
								<tr id="<?= $table_id ?>-column" class="<?= !empty($table_column_class) ? $table_column_class : '' ?>">
									<?php if(isset($table_numbering) && $table_numbering === true): ?>
										<th>NO</th>
									<?php endif; ?>
									<?php foreach($table_column as $col): ?>
										<th style="<?= !empty($col['style']) ? $col['style'] : '' ?>" class="<?= (!empty($col['column']) && !empty($col['filter']) && $col['filter'] === true) ? 'sortable-column' : '' ?>"  <?= (!empty($col['filter']) && $col['filter'] === true && !empty($col['column'])) ? 'data-column="'.$col['column'].'"' : '' ?>>
											<div style="display: flex; justify-content: space-between; align-items: center; position: relative;">
												<?= $col['value'] ?>
												<?php if (!empty($col['column']) && !empty($col['filter']) && $col['filter'] === true): ?>
													<span class="glyphicon glyphicon-sort" style="opacity: 0.2; transition: opacity 0.2s;" data-column="<?= $col['column'] ?>"></span>
												<?php endif; ?>
											</div>
										</th>
									<?php endforeach; ?>
								</tr>
							</thead>
							<tbody id="<?= $table_id ?>_body"></tbody>
						</table>	
					</div>
    			</div>
			</div>
			<div class="row" style="display: flex; align-items: center;">
        		<div id="<?= $table_id ?>-information" class="col-sm-5">
           			<div>Showing <span id="start">0</span> to <span id="end">0</span> of <span id="total_search">0</span> entries <span id="search_information">(filtered from <span id="total">0</span> total entries)</span></div>
				</div>
				<div id="<?= $table_id ?>-pagination" class="col-sm-7 text-right">
					<ul class="pagination text-right" style="list-style: none; margin: 0; padding: 0;">
						<li class="page-item">
							<a href="#" class="page-link">Previous</a>
						</li>
						<li class="page-item active">
							<a href="#" class="page-link">1</a>
						</li>
						<li class="page-item">
							<a href="#" class="page-link">Next</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
    </div>
</div>
<!-- /.col -->