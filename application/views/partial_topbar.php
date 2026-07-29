<header class="main-header">
    <!-- Logo -->
    <a href="#" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini">HSK</span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><b>HSK</b>PRO</span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>
        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li class="dropdown messages-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa fa-calendar"></i>
                        <span><?php echo $day.' '.date('Y-m-d') ?></span>
                    </a>
                </li>
                <li class="dropdown messages-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
						<i class="fa fa-clock-o"></i>
                        <span id='time'></span>
                    </a>
                </li>
                <!-- Notifications: style can be found in dropdown.less -->
                <!-- User Account: style can be found in dropdown.less -->
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="<?php echo base_url();?>assets/dist/img/icon.png" class="user-image" alt="User Image">
                        <span class="hidden-xs"><?php echo $this->session->userdata('username'); ?></span>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- User image -->
                        <li class="user-header">
                            <img src="<?php echo base_url();?>assets/dist/img/icon.png" class="img-circle" alt="User Image">
                            <p><?php echo $this->session->userdata('username'); ?></p>
                        </li>
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <div class="pull-right">
                                <a href="<?= base_url('/') ?>" class="btn btn-default btn-flat">Sign out</a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
    <script>
        (function () {
            function updateTime() {
                const now=new Date();

                const hh=String(now.getHours()).padStart(2, '0');
                const mm=String(now.getMinutes()).padStart(2, '0');
                const ss=String(now.getSeconds()).padStart(2, '0');

                const timeEl=document.getElementById('time');
                if (timeEl) {
                    timeEl.textContent=hh + ':' + mm + ':' + ss;
                }
            }
            updateTime();
            setInterval(updateTime, 1000);
        })();
    </script>
</header>