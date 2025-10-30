<!--**********************************
        Sidebar start
    ***********************************-->
<div class="deznav">
    <div class="deznav-scroll">
        <div class="main-profile">
            <div class="image-bx">
                <img src="<?=base_url('images') . '/ic_admin.png'?>" alt="">
                <a href="javascript:void(0);"><i class="fa fa-cog" aria-hidden="true"></i></a>
            </div>
            <h5 class="name"><span class="font-w400">Hello,</span> <?=$this->session->userdata('nama_lengkap')?></h5>
            <p class="email"><?=$this->session->userdata('username');?></p>
        </div>
        <ul class="metismenu" id="menu">
            <li class="nav-label first">Main Menu</li>


            <li><a href="<?=base_url()?>" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-144-layout"></i>
                    <span class="nav-text ">Home</span>
                </a>
            </li>

            <!-- RK -->
            <?php if ($this->session->userdata('kd_user') == "x") {?>

            <li>
                <a href="<?=base_url()?>user" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-144-layout"></i>
                    <span class="nav-text">User Management</span>
                </a>
            </li>
            <!-- <li>
                <a href="<?=base_url()?>csm/laporan/page" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-144-layout"></i>
                    <span class="nav-text">Laporan</span>
                </a>
            </li> -->
            <?php }?>

            <li><a href="<?=base_url()?>logout" class="ai-icon" aria-expanded="false">
                    <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-danger" width="18" height="18"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span class="nav-text">Logout </span>
                </a>
            </li>
        </ul>

        <?php if ($this->session->userdata('kd_user') != "x") {?>
        <div class="main-profile contact-us p-1">
            <div class="">
                <img src="<?=base_url('images') . '/contact_us.png'?>" alt="" class="img-fluid w-75" />
            </div>
            <a href="https://wa.me/628117404761?text=Halo" target="_blank" class=" text-decoration-none">
                <p class="p-1 text-white bg-primary fw-600 mx-4 mt-0 rounded-2">Klik Disini</p>
            </a>
        </div>
        <?php }?>
    </div>
</div>
<!--********************************** Sidebar end ***********************************-->