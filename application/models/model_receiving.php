<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class model_receiving extends CI_Model
{
    protected $table='receiving';

    public function get_receiving($search,$length,$page,$column,$direction){
        $this->db->select("CONVERT(VARCHAR, date_time, 120) AS date, original_barcode, brand, model, color, size, quantity, username, description, scan_no, four_digit, unit, production, model_code, item");
        $this->db->from($this->table);

        if(!empty($search)){
            $this->db->group_start();
            $this->db->like('date_time',$search);
            $this->db->or_like('original_barcode',$search);
            $this->db->or_like('brand',$search);
            $this->db->or_like('model',$search);
            $this->db->or_like('color',$search);
            $this->db->or_like('size',$search);
            $this->db->or_like('quantity',$search);
            $this->db->or_like('username',$search);
            $this->db->or_like('description',$search);
            $this->db->or_like('scan_no',$search);
            $this->db->group_end();
        }

        if($length!==null && $page!==null){
            $this->db->limit($length,($page-1)*$length);
        }

        $allowed_columns=['date_time','original_barcode','brand','model','color','size','quantity','username','scan_no'];

        if(!empty($column) && in_array($column,$allowed_columns)){
            $direction=strtolower($direction)==='asc'?'ASC':'DESC';
            $this->db->order_by($column,$direction);
        }else{
            $this->db->order_by('date_time','DESC');
        }

        return $this->db->get()->result();
    }

    public function get_receiving_by_department($department,$search,$length,$page,$column,$direction){
        $this->db->select("CONVERT(VARCHAR, date_time, 120) AS date, original_barcode, brand, model, color, size, quantity, username, description, scan_no");
        $this->db->from($this->table);

        $this->db->where("
            CASE 
                WHEN RIGHT(LEFT(username, LEN(username) - 3), 2) LIKE '_[A-Z]'
                    THEN LEFT(
                        LEFT(username, LEN(username) - 3),
                        LEN(LEFT(username, LEN(username) - 3)) - 2
                    )
                ELSE LEFT(username, LEN(username) - 3)
            END = 
        ", $department);

        if(!empty($search)){
            $this->db->group_start();
            $this->db->like('date_time',$search);
            $this->db->or_like('original_barcode',$search);
            $this->db->or_like('brand',$search);
            $this->db->or_like('model',$search);
            $this->db->or_like('color',$search);
            $this->db->or_like('size',$search);
            $this->db->or_like('quantity',$search);
            $this->db->or_like('username',$search);
            $this->db->or_like('description',$search);
            $this->db->or_like('scan_no',$search);
            $this->db->group_end();
        }

        if($length!==null && $page!==null){
            $this->db->limit($length,($page-1)*$length);
        }

        $allowed_columns=['date_time','original_barcode','brand','model','color','size','quantity','username','scan_no'];

        if(!empty($column) && in_array($column,$allowed_columns)){
            $direction=strtolower($direction)==='asc'?'ASC':'DESC';
            $this->db->order_by($column,$direction);
        }else{
            $this->db->order_by('date_time','DESC');
        }

        return $this->db->get()->result();
    }

    public function get_all_receiving()
    {
        return $this->db->get($this->table)->result_array();
    }

    public function get_receiving_information_table($search,$length,$page){
        $this->db->from($this->table);
        $this->db->group_start();
        $this->db->like('date_time',$search);
        $this->db->or_like('original_barcode',$search);
        $this->db->or_like('brand',$search);
        $this->db->or_like('model',$search);
        $this->db->or_like('color',$search);
        $this->db->or_like('size',$search);
        $this->db->or_like('quantity',$search);
        $this->db->or_like('username',$search);
        $this->db->or_like('description',$search);
        $this->db->or_like('scan_no',$search);
        $this->db->group_end();

        $total=$this->db->count_all_results();
        $search_total=$this->db->count_all($this->table);
        $start=($page-1)*$length+1;
        $end=min($start+$length-1,empty($search)?$search_total:$total);
        $total_page=($total>0 && $length>0)?ceil($total/$length):1;

        return ['start'=>$start,'end'=>$end,'total'=>$total,'search'=>$search_total,'total_page'=>$total_page];
    }

    public function get_receiving_by_department_information_table($department,$search,$length,$page){
        $this->db->from($this->table);
        $this->db->where("
            CASE
                WHEN RIGHT(LEFT(username, LEN(username) - 3), 2) LIKE '_[A-Z]'
                    THEN LEFT(
                        LEFT(username, LEN(username) - 3),
                        LEN(LEFT(username, LEN(username) - 3)) - 2
                    )
                ELSE LEFT(username, LEN(username) - 3)
            END = '{$department}'
        ", NULL, FALSE);

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('date_time',$search);
            $this->db->or_like('original_barcode',$search);
            $this->db->or_like('brand',$search);
            $this->db->or_like('model',$search);
            $this->db->or_like('color',$search);
            $this->db->or_like('size',$search);
            $this->db->or_like('quantity',$search);
            $this->db->or_like('username',$search);
            $this->db->or_like('description',$search);
            $this->db->or_like('scan_no',$search);
            $this->db->group_end();
        }

        $total=$this->db->count_all_results();
        $search_total=$this->db->count_all($this->table);
        $start=($page - 1) * $length + 1;
        $end=min($start + $length - 1, empty($search) ? $search_total : $total);
        $total_page=($total > 0 && $length > 0) ? ceil($total / $length) : 1;

        return [
            'start'=>$start,
            'end'=>$end,
            'total'=>$total,
            'search'=>$search_total,
            'total_page'=>$total_page
        ];
    }

    public function get_receiving_count_department($department){
        $sql="
            WITH base AS (
                SELECT
                    username,
                    quantity,
                    date_time,
                    CASE 
						WHEN username LIKE '%\_[A-Z]\_IN' ESCAPE '\' 
							THEN LEFT(username, LEN(username) - 5)
						WHEN username LIKE '%\_IN' ESCAPE '\' 
							THEN LEFT(username, LEN(username) - 3)
						ELSE username
					END AS department
                FROM {$this->table}
                WHERE production = 'PT HSK REMBANG'
            ),
            grouped AS (
                SELECT
                    department,
                    username,
                    SUM(quantity) AS quantity,
                    MIN(date_time) AS first_scan,
                    CASE 
                        WHEN CAST(MIN(date_time) AS TIME) BETWEEN '06:30:00' AND '11:59:59' THEN 'Pagi'
                        WHEN CAST(MIN(date_time) AS TIME) BETWEEN '14:30:00' AND '19:59:59' THEN 'Siang'
                        WHEN CAST(MIN(date_time) AS TIME) >= '22:30:00'
                        OR CAST(MIN(date_time) AS TIME) <= '04:00:00' THEN 'Malam'
                        ELSE 'Lainnya'
                    END AS shift
                FROM base
                WHERE department = ?
                GROUP BY department, username
            ),
            ranked AS (
                SELECT
                    shift,
                    quantity,
                    ROW_NUMBER() OVER (
                        PARTITION BY shift
                        ORDER BY quantity DESC
                    ) AS rn
                FROM grouped
            )
            SELECT
                shift,
                SUM(quantity) AS total_quantity
            FROM ranked
            WHERE rn = 1
            GROUP BY shift
            ORDER BY shift;
        ";

        $rows=$this->db->query($sql, [$department])->result_array();
        $shifts=['Pagi', 'Siang', 'Malam'];

        return array_map(function ($shift) use ($rows) {
            $match=array_filter($rows, fn($row) => $row['shift'] === $shift);
            return !empty($match) ? (int) array_values($match)[0]['total_quantity'] : 0;
        }, $shifts);
    }

    function get_chart_department_shift_by_department($department){
        $sql="
            SELECT
                u.username,
                u.department,
                MIN(r.date_time) AS datetime_start,
                MAX(r.date_time) AS datetime_end,
                ISNULL(SUM(r.quantity), 0) AS total_quantity
            FROM (
                SELECT DISTINCT
                    username,
                    CASE 
						WHEN username LIKE '%\_[A-Z]\_IN' ESCAPE '\' 
							THEN LEFT(username, LEN(username) - 5)
						WHEN username LIKE '%\_IN' ESCAPE '\' 
							THEN LEFT(username, LEN(username) - 3)
						ELSE username
					END AS department
                FROM data_receiving
            ) u
            LEFT JOIN receiving r
                ON r.username = u.username
                AND r.production = 'PT HSK REMBANG'
            WHERE u.department = ?
            GROUP BY u.username, u.department
            ORDER BY u.username
        ";

        $rows=$this->db->query($sql, [$department])->result_array();

        $start_rotation=new DateTime('2026-01-05');
        $today=new DateTime();

        $diff=$start_rotation->diff($today);
        $diff_days=$diff->days * ($diff->invert ? -1 : 1);
        $week_index=floor($diff_days / 7);

        $shift_map=['Pagi','Siang','Malam'];
        $default_group_offset=['A'=>2,'B'=>0,'C'=>1];
        $special_group_offset=['A'=>0,'B'=>1,'C'=>2];

        $excluded_departments=['GOODSOLE','RUBBER'];
        $is_excluded=in_array(strtoupper($department), $excluded_departments);

        $group_offset=$is_excluded ? $special_group_offset : $default_group_offset;

        $data[$department]=[
            'Pagi'=>[
                'total'=>0,
                'icon'=>'<i class="ion ion-cube"></i>',
                'color'=>'bg-red',
                'username'=>null
            ],
            'Siang'=>[
                'total'=>0,
                'icon'=>'<i class="ion ion-cube"></i>',
                'color'=>'bg-orange',
                'username'=>null
            ],
            'Malam'=>[
                'total'=>0,
                'icon'=>'<i class="ion ion-cube"></i>',
                'color'=>'bg-primary',
                'username'=>null
            ],
        ];

        $user_count=count($rows);
        $mode=$user_count == 1 ? 'single' : ($user_count == 2 ? 'double' : 'triple');

        foreach ($rows as $index => $row) {
            $username = $row['username'];

            if ($mode === 'single') {
                $shift='Pagi';
            } elseif ($mode === 'double') {
                $shift=$index === 0 ? 'Pagi' : 'Siang';
            } else {
                if ($is_excluded) {
                    $shift=$shift_map[$index];
                } else {
                    preg_match('/([A-C])_IN$/', $username, $match);
                    $group=$match[1] ?? 'A';
                    $shift=$shift_map[($week_index + $group_offset[$group]) % 3];
                }
            }

            $data[$department][$shift]['username']=$username;
        }

        foreach ($rows as $index => $row) {
            if (!$row['datetime_start']) continue;

            if ($mode === 'single') {
                $shift='Pagi';
            } elseif ($mode === 'double') {
                $shift=$index === 0 ? 'Pagi' : 'Siang';
            } else {
                preg_match('/([A-C])_IN$/', $row['username'], $match);
                $group = $match[1] ?? 'A';

                if ($is_excluded) {
                    $shift = $shift_map[$group_offset[$group]];
                } else {
                    $shift = $shift_map[($week_index + $group_offset[$group]) % 3];
                }
            }

            $data[$department][$shift]['total'] += (int)$row['total_quantity'];
            $data[$department][$shift]['datetime_start']=$row['datetime_start'];
            $data[$department][$shift]['datetime_end']=$row['datetime_end'];
        }

        return $data;
    }

    public function get_receiving_detail(){
        $sql="
            SELECT 
                scan_no,
                FORMAT(date_time,'dd/MM/yyyy HH:mm') AS date_time,
                production,
                brand,
                model,
                color,
                size,
                username,
                description,
                quantity
            FROM {$this->table}
            ORDER BY date_time DESC,scan_no ASC
        ";
        return $this->db->query($sql)->result();
    }

    public function get_receiving_size(){
        $sql="
            SELECT size
            FROM (
                SELECT DISTINCT size
                FROM {$this->table}
            ) AS size_table
            ORDER BY 
                TRY_CAST(LEFT(size,PATINDEX('%[^0-9]%',size+'X')-1) AS INT),
                size;
        ";
        $query=$this->db->query($sql);
        return array_column($query->result_array(),'size');
    }

    public function get_receiving_size_by_username($username){
        $sql = "
            SELECT 
                [original_barcode],
                [brand],
                [model],
                [color],
                [size],
                [quantity],
                [username],
                [date_time],
                [scan_no],
                [description]
            FROM {$this->table}
            WHERE [username] = ?
            ORDER BY [date_time] ASC
        ";

        $data = $this->db->query($sql, [$username])->result();

        if (empty($data)) return [];

        $grouped = [];
        foreach ($data as $row) {
            $key = $row->model . '|' . $row->color;

            if (!isset($grouped[$key])) {
                $grouped[$key]=[
                    'model'=>$row->model,
                    'color'=>$row->color,
                    'description'=>$row->description,
                    'sizes'=>[],
                    'total'=>0
                ];
            }

            $grouped[$key]['sizes'][$row->size]=($grouped[$key]['sizes'][$row->size] ?? 0) + $row->quantity;

            $grouped[$key]['total'] += $row->quantity;
        }

        return $grouped;
    }

    public function get_last_scan_no_today()
    {
        $this->db->select('scan_no');
        $this->db->from($this->table);
        $this->db->order_by('scan_no','DESC');
        $this->db->limit(1);
        $row=$this->db->get()->row();
        return $row?$row->scan_no:0;
    }

    public function update_receiving($scan_no,$date_time,$data_update)
    {
        $this->db->where('scan_no',$scan_no);
        $this->db->where('date_time',$date_time);
        return $this->db->update($this->table,$data_update);
    }

    public function delete_receiving($barcode,$date_time,$scan_no)
    {
        $this->db->where('original_barcode',$barcode);
        $this->db->where('date_time',$date_time);
        $this->db->where('scan_no',$scan_no);
        return $this->db->delete($this->table);
    }

    public function delete_all_receiving()
    {
        return $this->db->empty_table($this->table);
    }

    public function sum_all_receiving(){
        $row=$this->db->select_sum('quantity')->get($this->table)->row();
        return $row?(int)$row->quantity:0;
    }

    public function sum_all_size_model_color_receiving($pivot)
    {
        $pivot_column_array=array_map(fn($size)=>"[$size]",$pivot);
        $pivot_column_sql=implode(", ",$pivot_column_array);
        $sum_total_sql=implode(" + ",array_map(fn($size)=>"ISNULL([$size],0)",$pivot));

        $sql="
            WITH source AS (
                SELECT model,color,description,size,quantity
                FROM {$this->table}
            ),
            pivoted AS (
                SELECT 
                    model,
                    color,
                    description,
                    $pivot_column_sql,
                    ($sum_total_sql) AS total
                FROM source
                PIVOT (
                    SUM(quantity) FOR size IN ($pivot_column_sql)
                ) AS pivot_table
            )
            SELECT *
            FROM pivoted
            ORDER BY model,color;
        ";
        return $this->db->query($sql)->result_array();
    }
}