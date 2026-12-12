<?php
$sidebarTenantId = (int) (session()->get('active_tenant_id') ?: session()->get('tenant_id'));
$sidebarTenant = $sidebarTenantId > 0
    ? \Config\Database::connect()->table('tenants')->select('company_name, logo_path')->where('id', $sidebarTenantId)->get()->getRowArray()
    : null;
$sidebarBrandName = $sidebarTenant['company_name'] ?? 'PMS Beta 1.0';
$sidebarBrandLogo = !empty($sidebarTenant['logo_path'])
    ? base_url('tenant-branding/logo')
    : base_url('public/images/jvc-logo.png');
?>
<!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="#" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="<?= esc($sidebarBrandLogo) ?>"
              alt="<?= esc($sidebarBrandName) ?>"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span
              class="brand-text fw-light text-truncate d-inline-block align-middle"
              title="<?= esc($sidebarBrandName) ?>"
              style="max-width: calc(100% - 3.5rem);"
            ><?= esc($sidebarBrandName) ?></span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >



            <li class="nav-header">FILE MAINTENANCE</li>
              


              <li class="nav-item open <?=($page_name=='Unit' || $page_name=='Brand' || $page_name=='Category' 
              || $page_name=='Item' || $page_name=='Model' || $page_name=='BOQ')?'menu-open':''?>  "> <!-- menu-open -->

                <a href="#" class="nav-link <?=($page_name=='Unit' || $page_name=='Brand' || $page_name=='Category' 
                || $page_name=='Item' || $page_name=='Model' || $page_name=='BOQ')?'active':''?>">
                  <!-- <i class="nav-icon bi bi-speedometer"></i> -->
                  <i class="bi nav-icon bi-boxes" ></i>
                  <p>
                    Item
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item <?=GotAccess('Items')?>">
                    <a href="<?=base_url('items/')?>" class="nav-link  <?=($page_name=='Item')?'active':''?>">
                      <!-- <i class="nav-icon bi bi-circle"></i> -->
                       <!-- <span class="nav-badge badge text-bg-secondary me-3">6</span> -->
                      <p>Items</p>
                    </a>
                  </li>
                  <li class="nav-item <?=GotAccess('BOQ')?>">
                    <a href="<?=base_url('boq/')?>" class="nav-link  <?=($page_name=='BOQ')?'active':''?>">
                      <!-- <i class="nav-icon bi bi-circle"></i> -->
                       <!-- <span class="nav-badge badge text-bg-secondary me-3">6</span> -->
                      <p>BOQ</p>
                    </a>
                  </li>
                  <li class="nav-item <?=GotAccess('Category')?>">
                    <a href="<?=base_url('categories/')?>" class="nav-link <?=($page_name=='Category')?'active':''?>">
                      <!-- <i class="nav-icon bi bi-circle"></i> -->
                      <p>Category</p>
                    </a>
                  </li>
                  <li class="nav-item <?=GotAccess('Brands')?>">
                    <a href="<?=base_url('brands/')?>" class="nav-link <?=($page_name=='Brand')?'active':''?>">
                      <!-- <i class="nav-icon bi bi-circle"></i> -->
                      <p>Brands</p>
                    </a>
                  </li>
                  <li class="nav-item <?=GotAccess('Models')?>">
                    <a href="<?=base_url('models/')?>" class="nav-link <?=($page_name=='Model')?'active':''?>">
                      <!-- <i class="nav-icon bi bi-circle"></i> -->
                      <p>Models</p>
                    </a>
                  </li>
                  <li class="nav-item <?=GotAccess('Units')?>">
                    <a href="<?=base_url('units/')?>" class="nav-link <?=($page_name=='Unit')?'active':''?>">
                      <!-- <i class="nav-icon bi bi-circle"></i> -->
                      <p>Units</p>
                    </a>
                  </li>
                  <!-- <li class="nav-item">
                    <a href="./index3.html" class="nav-link">
                      
                      <p>Pricing</p>
                    </a>
                  </li> -->
                </ul>
              </li>
            

                <!-- Supplier   -->
                 
                <li class="nav-item <?=GotAccess('Supplier')?>">
                    <a href="<?=base_url('suppliers/')?>" class="nav-link <?=($page_name=='Supplier')?'active':''?>">
                    
                    <i class="bi nav-icon bi-person"></i>
                    <p>
                        Supplier
                       
                    </p>
                    </a>
                    
                </li>
              
                <!-- Client   -->
                <li class="nav-item <?=GotAccess('Client')?>">
                    <a href="<?=base_url('clients/')?>" class="nav-link <?=($page_name=='Client')?'active':''?>">
                    
                    <i class="bi nav-icon bi-person"></i>
                    <p>
                        Client
                      
                    </p>
                    </a>                    
                </li>

                <!-- Contractor   -->
                <li class="nav-item <?=GotAccess('Contractor')?>">
                    <a href="<?=base_url('contractors/')?>" class="nav-link <?=($page_name=='Contractor')?'active':''?>">
                    
                    <i class="bi nav-icon bi-person"></i>
                    <p>
                        Contractor
                       
                    </p>
                    </a>                    
                </li>

                <li class="nav-item open <?=($page_name=='Equipment' || $page_name=='Equipment Operator' || $page_name=='Gas Station' )?'menu-open':''?>"> <!-- menu-open -->

                  <a href="#" class="nav-link <?=($page_name=='Equipment' || $page_name=='Equipment Operator' || $page_name=='Gas Station' )?'active':''?>">
                    
                    <i class="bi nav-icon bi-truck"></i>
                    <p>
                      Equipment
                      <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                  </a>
                  <ul class="nav nav-treeview">
                    <li class="nav-item <?=GotAccess('Equipments')?>">
                      <a href="<?=base_url('equipments/')?>" class="nav-link  <?=($page_name=='Equipment')?'active':''?>">
                       
                        <p>Equipment</p>
                      </a>
                    </li>
                    <li class="nav-item <?=GotAccess('Equipment Operators')?>">
                      <a href="<?=base_url('equipment-operators/')?>" class="nav-link <?=($page_name=='Equipment Operator')?'active':''?>">
                        
                        <p>Equipment Operators</p>
                      </a>
                    </li>                
                   
                  </ul>
                </li>


                <!-- Users   -->
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='User')?'active':''?>">
                  
                  <i class="bi nav-icon bi-people"></i>
                  <p>
                    Manage Users
                    
                  </p>
                </a>               
                </li>

                <li class="nav-header">TRANSACTIONS</li>
                  <!-- Project   -->
                  <li class="nav-item <?=GotAccess('Projects')?>">
                      <a href="<?=base_url('projects/')?>" class="nav-link <?=($page_name=='Project')?'active':''?>">
                      <!-- <i class="nav-icon bi bi-speedometer"></i> -->
                      <i class="bi nav-icon bi-cast"></i>
                      <p>
                          Projects
                          <!-- <i class="nav-arrow bi bi-chevron-right"></i> -->
                      </p>
                      </a>
                      
                  </li>

                  <li class="nav-item <?=GotAccess('Job Order')?>">
                    <a href="<?=base_url('jo/')?>" class="nav-link  <?=($page_name=='JO')?'active':''?>">
                   
                      <i class="nav-icon bi bi-list-ol"></i>
                       <!-- <span class="nav-badge badge text-bg-secondary me-3">6</span> -->
                      <p>Job Order</p>
                    </a>
                  </li>
              
                  <li class="nav-item <?=GotAccess('RS')?>">
                    <a href="<?=base_url('rs/')?>" class="nav-link  <?=($page_name=='RS')?'active':''?>">
                      <i class="nav-icon bi bi-card-list"></i>
                       <!-- <span class="nav-badge badge text-bg-secondary me-3">6</span> -->
                      <p>Requisition Slip</p>
                    </a>
                  </li>
                  
                  <li class="nav-item <?=GotAccess('PO')?>">
                    <a href="<?=base_url('po/')?>" class="nav-link   <?=($page_name=='PO')?'active':''?>">
                      <i class="nav-icon bi bi-cart2"></i>
                       <!-- <span class="nav-badge badge text-bg-secondary me-3">6</span> -->
                      <p>Purchase Order</p>
                    </a>
                  </li>
                 
                  <li class="nav-item <?=GotAccess('RIR')?>">
                    <a href="<?=base_url('rir/')?>" class="nav-link  <?=($page_name=='RIR')?'active':''?>">
                      <i class="nav-icon bi bi-card-checklist"></i>
                      <p>Receiving and Inspection Report</p>
                    </a>
                  </li>
                  <li class="nav-item <?=GotAccess('WRS')?>">
                    <a href="<?=base_url('wrs/')?>" class="nav-link <?=($page_name=='WRS')?'active':''?>">
                      <i class="nav-icon bi bi-journal-check"></i>
                      <p>Withdrawal Request Slip</p>
                    </a>
                  </li>
                  
                  
             
                <li class="nav-header">STOCKS</li>
                <!-- Inventory   -->
                <li class="nav-item <?=GotAccess('Stock Card')?>">
                    <a href="<?=base_url('stock-cards/')?>" class="nav-link <?=($page_name=='Stock Card')?'active':''?>">
                    <!-- <i class="nav-icon bi bi-speedometer"></i> -->
                    <i class="bi nav-icon bi-inboxes"></i>
                    <p>
                        Stock Cards
                        <!-- <i class="nav-arrow bi bi-chevron-right"></i> -->
                    </p>
                    </a>                    
                </li>

                <!-- Adjustments   -->
                <li class="nav-item <?=GotAccess('Adjustments')?>">
                    <a href="<?=base_url('manual/')?>" class="nav-link  <?=($page_name=='Adjustment')?'active':''?>">
                    <!-- <i class="nav-icon bi bi-speedometer"></i> -->
                    <i class="bi nav-icon bi-toggles"></i>
                    <p>
                        Adjustments
                        <!-- <i class="nav-arrow bi bi-chevron-right"></i> -->
                    </p>
                    </a>                    
                </li>

              <!-- Customer   -->
                <!-- <li class="nav-item ">
                <a href="<?=base_url('logout/')?>" class="nav-link ">
                  
                  <i class="bi nav-icon bi-file-text"></i>
                  <p>
                    Reports
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item <?=GotAccess('Monthly Project Report')?>">
                    <a href="<?=base_url('logout/')?>" class="nav-link">                      
                      <p>Monthly Project Report</p>
                    </a>
                  </li>
                  
                 
                </ul> 
              </li> -->

              <li class="nav-header">MISC</li>
                <li class="nav-item">
                    <a href="<?=base_url('help')?>" class="nav-link">
                    <i class="nav-icon bi bi-book"></i>
                    <p>User Manual</p>
                    </a>
                </li>
                <li class="nav-item <?=GotAccess('Labor')?>" id="labor">
                    <a href="<?=base_url('labor/')?>" class="nav-link <?=($page_name=='Labor')?'active':''?>">                    
                    <i class="nav-icon bi bi-wallet2"></i>
                    <p>Labor</p>
                    </a>                    
                </li>
                <li class="nav-item <?=GotAccess('Labor')?>">
                    <a href="<?=base_url('misc-cost/')?>" class="nav-link <?=($page_name=='Misc Cost')?'active':''?>">                    
                    <i class="nav-icon bi bi-wallet2"></i>
                    <p>Miscellaneous Cost</p>
                    </a>                    
                </li>
                <li class="nav-item" id="settings">
                    <a href="<?=base_url('settings')?>" class="nav-link <?=($page_name=='Settings')?'active':''?>">                    
                    <!-- <i class="nav-icon bi bi-wallet2"></i> -->
                    <i class="nav-icon bi bi-gear"></i>
                    <p>Settings</p>
                    </a>                    
                </li>
                <!-- <li class="nav-item">
                    <a href="<?=base_url('billing')?>" class="nav-link <?=($page_name=='Subscription & Billing')?'active':''?>">
                    <i class="nav-icon bi bi-credit-card"></i>
                    <p>Subscription &amp; Billing</p>
                    </a>
                </li> -->
                
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->
