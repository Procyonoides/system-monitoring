<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?php echo base_url();?>assets/dist/img/icon.png" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                <p><?php echo $this->session->userdata('username'); ?></p>
                <a href="#"><i class="fa fa-circle text-success"></i>Online</a>
            </div>
        </div>
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MENU</li>
            <?php $role=$this->session->userdata('position');?>
            <?php if (in_array($role, ['SERVER','IT','MANAGEMENT'])): ?>
                <li><a href="<?= base_url('dashboard') ?>"><i class="fa fa-television"></i><span>Stock Monitoring</span></a></li>
                <li><a href="<?= base_url('scan-receiving') ?>"><i class="fa fa-arrow-down"></i><span>Scan Receiving</span></a></li>
                <li><a href="<?= base_url('scan-shipping') ?>"><i class="fa fa-arrow-up"></i><span>Scan Shipping</span></a></li>
                <li><a href="<?= base_url('report') ?>"><i class="fa fa-file-text"></i><span>Report</span></a></li>
                <li><a href="<?= base_url('masterdata') ?>"><i class="fa fa-cloud"></i><span>Master Data</span></a></li>
                <li><a href="<?= base_url('transaction') ?>"><i class="fa fa-bar-chart"></i><span>Transaction</span></a></li>
                <li><a href="<?= base_url('stock') ?>"><i class="fa fa-archive"></i><span>Stock</span></a></li>
                <li><a href="<?= base_url('user') ?>"><i class="fa fa-user"></i><span>User</span></a></li>
            <?php endif; ?>
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>