<!DOCTYPE html>
<html>
<body class="theme-red">
<div class="body table-responsive">
<table class="table">
<tr>     
            <!-- Widgets -->
            <div class="row clearfix">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <div class="body table-responsive">
            <table class="table">
            <thead>
                <tr>
                    <td>
                        <div class="info-box bg-pink hover-expand-effect">
                            <div class="icon">
                                <i class="material-icons"><img src="../../assets/images/logo/ICON-01.png" width="100%"></i>
                            </div>
                            <div class="content">
                                <div class="text">STOK AWAL</div>
                                <div class="number count-to" data-from="0" data-to="<?= $stock_awal;?>" data-speed="15" data-fresh-interval="20" align="right"></div>
                            </div>
                            
                        </div>
                    </td>
                    <td align="center" style="vertical-align:middle;"><i class="material-icons">fast_forward</i></td>
                    <td><div class="info-box bg-light-green hover-expand-effect">
                        <div class="icon">
                            <i class="material-icons"><img src="../../assets/images/logo/ICON-01.png" width="100%"></i>
                        </div>
                        <div class="content">
                            <div class="text">RECEIVING STOCK</div>
                            <div class="number count-to" data-from="0" data-to="<?= $receiving ?>" data-speed="1000" data-fresh-interval="20" align="right"></div>
                        </div>                        
                        </div>
                    </td>
                    <td align="center" style="vertical-align:middle;"><i class="material-icons">fast_forward</i></td>
                    <td><div class="info-box bg-blue hover-expand-effect">
                        <div class="icon">
                            <i class="material-icons"><img src="../../assets/images/logo/ICON-02.png" width="100%"></i>
                        </div>
                        <div class="content">
                            <div class="text">STOCK ACTUAL</div>
                            <div class="number count-to" data-from="0" data-to="<?= $actual; ?>" data-speed="1000" data-fresh-interval="20" align="right"></div>
                        </div>                       
                    </div></td>
                    <td align="center" style="vertical-align:middle;"><i class="material-icons">fast_forward</i></td>
                    <td> <div class="info-box bg-orange hover-expand-effect">
                            <div class="icon">
                                <i class="material-icons"><img src="../../assets/images/logo/ICON-01.png" width="100%"></i>
                            </div>
                            <div class="content">
                                <div class="text">SHIPPING QTY</div>
                                <div class="number count-to" data-from="0" data-to="<?= $shipping; ?>" data-speed="1000" data-fresh-interval="20" align="right"></div>
                            </div>                            
                        </div>
                    </td>
                    <td align="center" style="vertical-align:middle;"><i class="material-icons">fast_forward</i></td>
                    <td>      <div class="info-box bg-pink hover-expand-effect">
                        <div class="icon">
                            <i class="material-icons"><img src="../../assets/images/logo/ICON-01.png" width="100%"></i>
                        </div>
                        <div class="content">
                            <div class="text">STOCK TERAKHIR</div>
                            <div class="number count-to" data-from="0" data-to="<?= $stock_akhir ?>" data-speed="1000" data-fresh-interval="20" align="right"></div>
                        </div>
                    </div></td>
                </tr>
            </thead>               
            </table>
            </div>
            </div>        
            </div>
            <!-- #END# Widgets -->
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="card">
                        <!-- <div class="header">
                            <h2>TASK INFOS</h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">more_vert</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="javascript:void(0);">Action</a></li>
                                        <li><a href="javascript:void(0);">Another action</a></li>
                                        <li><a href="javascript:void(0);">Something else here</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div> -->
                        <div class="body">
                            <div class="body table-responsive">
                            <table class="table"  >
                                <thead >
                                    <tr class="bg-light-green">
                                        <th>DATE/TIME</th>
                                        <th>BRAND</th>
                                        <th>MODEL</th>
                                        <th>COLOR</th>
                                        <th>SIZE</th>
                                        <th>QUANTITY</th>
                                        <th>SCAN NO</th>    
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($result_receiving->result() as $row) {?>                                            
                                    <tr>
                                        <td><?php echo $row->date_time; ?></td>
                                        <td><?php echo $row->brand; ?></td>
                                        <td><?php echo $row->cust_model; ?></td>
                                        <td><?php echo $row->color; ?></td> 
                                        <td><?php echo $row->size; ?></td>
                                        <td><?php echo $row->quantity; ?></td>
                                        <td><?php echo $row->scan_no; ?></td>                                       
                                    </tr>
                                <?php } ?>                                      
                                </tbody>
                            </table>
                           
                            <table class="table table-condensed table-bordered">
                                <thead>
                                    <tr class="bg-orange">
                                        <th>DATE/TIME</th>
                                        <th>BRAND</th>
                                        <th>MODEL</th>
                                        <th>COLOR</th>
                                        <th>SIZE</th>
                                        <th>QUANTITY</th>
                                        <th>SCAN NO</th>    
                                    </tr>
                                </thead>
                                <tbody style="border-color: green">
                                    <?php foreach ($result_shipping->result() as $row) {?>                                         
                                    <tr>
                                        <td><?php echo $row->date_time; ?></td>
                                        <td><?php echo $row->brand; ?></td>
                                        <td><?php echo $row->cust_model; ?></td>
                                        <td><?php echo $row->color; ?></td> 
                                        <td><?php echo $row->size; ?></td>
                                        <td><?php echo $row->quantity; ?></td>
                                        <td><?php echo $row->scan_no; ?></td>                                       
                                    </tr>
                                <?php } ?>                                    
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- #END# Task Info -->
            </div>
</tr>   
</table>
   </div>   
</body>

</html>
