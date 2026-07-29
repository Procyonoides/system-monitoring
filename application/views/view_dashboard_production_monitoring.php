<?php $this->load->view('template_header') ?>

<?php $this->load->view('script_common_animation') ?>
<?php $this->load->view('script_component_table') ?>

<section class="content-header text-center">
    <h1 style="font-size: 36px;"><?= $title ?> Production Monitoring</h1>
</section>

<!-- Main content -->
<section class="content">
	
    <!-- First Section -->
	<div class="row">
        <?php foreach ($detail_production_department_shift as $department => $shifts) : ?>
            <?php foreach ($shifts as $shift_name => $shift) : ?>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="small-box <?= $shift['color'] ?? 'bg-orange' ?>" style="color: #ffffff; min-height: 500px; border-radius: 10px; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: center; position: relative;">
                        <div class="inner" style="padding: 25px;">
                            <h3 class="info-box-number" id="count_<?= strtolower($department) ?>_<?= strtolower($shift_name) ?>" style="font-size: 100px; font-weight: 800; line-height: 1; margin-bottom: 15px; color: inherit;"><?= $shift['total'] ?></h3>
                            <h2 id="shift-<?= strtolower($department) ?>-<?= strtolower($shift_name) ?>" style="font-size: 40px; font-weight: 700; margin: 10px 0; color: inherit;"><?= $shift_name ?></h4>
                            <p id="username-<?= strtolower($department) ?>-<?= strtolower($shift_name) ?>"><?= $shift['username'] ?></p>
							<p style="font-size: 24px; opacity: 0.9; margin-top: 10px;"><?= strtoupper($department) ?> DEPARTMENT</p>
                        </div>
                        <div class="icon"><?= $shift['icon'] ?></div>	
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>

        <?php $this->load->view('component_table', [
            'table_id'=>'table-receiving',
            'table_size'=>'col-sm-12',
            'table_icon'=>'fa fa-table',
            'table_title'=>'History Scan Receiving',
            'table_extention_button'=>[
                [
                    'id'=>'button-print-shift-pagi',
                    'type'=>'button',
                    'name'=>'Print Shift Pagi',
                    'icon'=>'fa fa-print',
                    'class'=>'btn btn-sm bg-primary'
                ],
                [
                    'id'=>'button-print-shift-siang',
                    'type'=>'button',
                    'name'=>'Print Shift Siang',
                    'icon'=>'fa fa-print',
                    'class'=>'btn btn-sm bg-primary'
                ],
                [
                    'id'=>'button-print-shift-malam',
                    'type'=>'button',
                    'name'=>'Print Shift Malam',
                    'icon'=>'fa fa-print',
                    'class'=>'btn btn-sm bg-primary'
                ]
            ],
            'table_column_class'=>'bg-primary',
            'table_column'=>[
                ['column'=>'date_time', 'value'=>'DATE', 'filter'=>true],
                ['column'=>'original_barcode', 'value'=>'ORIGINAL BARCODE', 'filter'=>true],
                ['column'=>'brand', 'value'=>'BRAND', 'filter'=>true],
                ['column'=>'model', 'value'=>'MODEL', 'filter'=>true],
                ['column'=>'color', 'value'=>'COLOR', 'filter'=>true],
                ['column'=>'size', 'value'=>'SIZE', 'filter'=>true],
                ['column'=>'quantity', 'value'=>'QUANTITY', 'filter'=>true],
                ['column'=>'username', 'value'=>'USERNAME', 'filter'=>true],
                ['value'=>'DESCRIPTION'],
                ['column'=>'scan_no', 'value'=>'SCAN NO', 'filter'=>true]
            ]
        ]) ?>
    </div>
	
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const element_table_department_receiving=document.querySelector('#table-receiving tbody');
        const element_table_department_receiving_select_length=document.querySelector('#table-receiving-length select');
        const element_table_department_receiving_search=document.querySelector('#table-receiving-search input');
        const element_table_department_receiving_information=document.getElementById('table-receiving-information');
        const element_table_department_receiving_pagination=document.getElementById('table-receiving-pagination');
        const element_table_department_receiving_column=document.getElementById('table-receiving-column');

        let data_department_length=10;
        let data_department_search='';
        let data_department_page=1;
        let data_department_filter_column='';
        let data_department_filter_direction='';
        let count_department_shift=[];
        let data_department_receiving=[];
        let referesh_interval=null;

        function startInterval() {
            if (referesh_interval) clearInterval(referesh_interval);
            referesh_interval=setInterval(fetchData, 10000);
        }

        function fetchData() {
            const params=new URLSearchParams();

            if (data_department_length !== 10) params.append('data-receiving-length', data_department_length);
            if (data_department_search !== '') params.append('data-receiving-search', data_department_search);
            if (data_department_page !== 1) params.append('data-receiving-page', data_department_page);
            if (data_department_filter_column !== '') params.append('data-receiving-filter-column', data_department_filter_column);
            if (data_department_filter_direction !== '') params.append('data-receiving-filter-direction', data_department_filter_direction);

            const path_segments=window.location.pathname
                .split('/')
                .filter(Boolean);
            const last_segment=path_segments[path_segments.length - 1];

            const url="<?= base_url('controller_production_monitoring/get_data_department') ?>/" + last_segment + (params.toString() ? `?${params.toString()}` : '');

            fetch(url, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    count_department_shift:count_department_shift,
                })
            })
            .then(response => {
                if (!response.ok) {
                    return null;
                }

                return response.text().then(text => {
                    if (!text) return null;

                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        return null;
                    }
                });
            })
            .then(data => {
                if (!data) return;

                count_department_shift=data.count_department_shift ?? count_department_shift;

                if (data.count_department_shift) {
                    document.querySelectorAll('[id^="count_"]').forEach(target_element => {
                        const raw=target_element.id.replace('count_', '');
                        const parts=raw.split('_');
                        const department=parts[0].toLowerCase().replace(/\b\w/g, c => c.toUpperCase());
                        const shift=parts[1].toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
                        const shift_data=data.count_department_shift?.[department]?.[shift];
                        const current_value=Number(target_element.innerHTML.replace(/,/g, '')) || 0;
                        const target_value=Number(data.count_department_shift?.[department]?.[shift.charAt(0).toUpperCase() + shift.slice(1)]?.total) || 0;

                        window.animateCount(target_element, current_value, target_value, 1000);

                        const element_username=document.getElementById(`username_${parts[0].toLowerCase()}_${shift}`);
                        
                        if (element_username) {
                            element_username.textContent=shift_data?.username ?? '';
                        }
                    })
                }

                if (data.data_department_receiving) {
                    data_department_receiving=data.data_department_receiving;
                    renderTableBody(element_table_department_receiving, data.data_department_receiving);
                }

                if (data.data_department_receiving_information_table) {
                    data_department_receiving_information_table=data.data_department_receiving_information_table;
                    renderTableInformation(element_table_department_receiving_information, data_department_receiving_information_table);
                    renderTablePagination(element_table_department_receiving_pagination, data_department_receiving_information_table, data_department_page, function(selected_page) {
                        data_department_page=selected_page;
                        console.log(data_department_page);
                        fetchData();
                        startInterval();
                    });
                }
            })
            .catch(err => console.error("Fetch monitoring data failed:", err));
        }

        actionFilter(element_table_department_receiving_column, function(selected_column, direction) {
            data_department_filter_column=selected_column;
            data_department_filter_direction=direction;
            fetchData();
            startInterval();
        });
        actionSelectLength(element_table_department_receiving_select_length, function(selected_value) {
            data_department_length=selected_value;
            data_department_page=Math.ceil(data_department_receiving_information_table.start / data_department_length);
            fetchData();
            startInterval();
        });
        actionSearch(element_table_department_receiving_search, function(search_value) {
            data_department_search=search_value;
            data_department_page=1;
            fetchData();
            startInterval();
        });

        fetchData();
        setInterval(fetchData, 10000);

        document.addEventListener('click', function(e) {
            const element_card_count_username=document.getElementById('username-<?= strtolower($department) ?>-pagi');
            const element_card_count_shift=document.getElementById('shift-<?= strtolower($department) ?>-pagi');
            const element_table_department_receiving_button_shift_pagi=e.target.closest('#table-receiving-button-print-shift-pagi');

            if (!element_table_department_receiving_button_shift_pagi) return;
            if (!element_card_count_username) return;

            username=element_card_count_username.textContent.trim();
            shift=element_card_count_shift.textContent.trim();

            window.location.href="<?= base_url('controller_production_monitoring/print_department_shift/') ?>" + username + '?shift=' + shift + '&department=' + '<?= $department ?>';
        });

        document.addEventListener('click', function(e) {
            const element_card_count_username=document.getElementById('username-<?= strtolower($department) ?>-siang');
            const element_card_count_shift=document.getElementById('shift-<?= strtolower($department) ?>-siang');
            const element_table_department_receiving_button_shift_siang=e.target.closest('#table-receiving-button-print-shift-siang');

            if (!element_table_department_receiving_button_shift_siang) return;
            if (!element_card_count_username) return;

            username=element_card_count_username.textContent.trim();
            shift=element_card_count_shift.textContent.trim();

            window.location.href="<?= base_url('controller_production_monitoring/print_department_shift/') ?>" + username + '?shift=' + shift + '&department=' + '<?= $department ?>';
        });

        document.addEventListener('click', function(e) {
            const element_card_count_username=document.getElementById('username-<?= strtolower($department) ?>-malam');
            const element_card_count_shift=document.getElementById('shift-<?= strtolower($department) ?>-malam');
            const element_table_department_receiving_button_shift_malam=e.target.closest('#table-receiving-button-print-shift-malam');

            if (!element_table_department_receiving_button_shift_malam) return;
            if (!element_card_count_username) return;

            username=element_card_count_username.textContent.trim();
            shift=element_card_count_shift.textContent.trim();

            window.location.href="<?= base_url('controller_production_monitoring/print_department_shift/') ?>" + username + '?shift=' + shift + '&department=' + '<?= $department ?>';
        });
    });
</script>

<?php $this->load->view('template_footer') ?>