<!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="<?=base_url('/')?>" class="nav-link">Home</a>
            </li>
            <li class="nav-item d-none d-md-block">
              <!-- <a href="#" class="nav-link">Contact</a> -->
              <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#developerModal">
                  Contact Us
              </a>
            </li>


            <li class="nav-item d-none d-md-block">
            


              <?php if (
                  (int) session()->get('is_super_admin') === 1 &&
                  (int) session()->get('active_tenant_id') > 0
              ): ?>
                  <span class="badge bg-info text-dark">
                      Managing: <?= esc(session()->get('active_tenant_name')) ?>
                  </span>
              <?php endif; ?>
            </li>
          </ul>
          <!--end::Start Navbar Links-->

          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">

          <li class="nav-item">
              <?php if (
                  (int) session()->get('is_super_admin') === 1 &&
                  (int) session()->get('active_tenant_id') > 0
              ): ?>
                  <form action="<?= base_url('superadmin/tenants/exit-manage') ?>"
                        method="POST"
                        class="d-inline">

                      <?= csrf_field() ?>

                      <!-- <button type="submit" class="btn btn-warning btn-sm">
                          <i class="fas fa-sign-out-alt"></i>
                          Exit Workspace
                      </button> -->
                      <button type="submit" class="btn btn-warning btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Exit Workspace
                    </button>
                  </form>
              <?php endif; ?>
            </li>

            <!--begin::Navbar Search-->
            <li class="nav-item">
              <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="bi bi-search"></i>
              </a>
            </li>
            <!--end::Navbar Search-->

            

            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="<?=base_url('public/images/placeholder-profile-icon-8qmjk1094ijhbem9.png')?>"
                  class="user-image rounded-circle shadow"
                  alt="User Image"
                />
                <span class="d-none d-md-inline"><?=session()->get('fullname');?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!--begin::User Image-->
                <li class="user-header text-bg-primary">
                  <img
                    src="<?=base_url('public/images/placeholder-profile-icon-8qmjk1094ijhbem9.png')?>"
                    class="rounded-circle shadow"
                    alt="User Image"
                  />
                  <?php
                        $role= ((session()->get('role')==1))?"Admin":"User";

                    ?>
                  <p>
                    <?=session()->get('fullname');?> - <?=$role;?>
                    <small>Member Since&nbsp;<?=session()->get('created_at');?></small>
                  </p>
                </li>
                <!--end::User Image-->
               
                <!--begin::Menu Footer-->
                <li class="user-footer">
                  <a href="<?=base_url('users/edit/'.session()->get('user_id'))?>" class="btn btn-default btn-flat">Profile</a>
                  <a href="<?=base_url('logout')?>" class="btn btn-default btn-flat float-end">Sign out</a>
                </li>
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->