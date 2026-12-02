

<!-- Developer Contact Modal -->
<div class="modal fade" id="developerModal" tabindex="-1" aria-labelledby="developerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="developerModalLabel">
                    Contact Information
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            <div class="modal-body">

                <h5>Alexis Dichosa</h5>
                <p class="text-muted">Founder | Full-Stack Web Developer</p>

                <hr>

                <p>
                    <strong>Email:</strong><br>
                    <a href="mailto:developer@example.com">
                        adichosa@gmail.com
                    </a>
                </p>

                <p>
                    <strong>Phone:</strong><br>
                    <a href="tel:+639123456789">
                        +63 956 036 3381
                    </a>
                </p>

                <p>
                    <strong>Website:</strong><br>
                    <a href="https://tickageek.store" target="_blank">
                        Tick@Geek
                    </a>
                </p>

                <p>
                    <strong>Facebook:</strong><br>
                    <a href="https://web.facebook.com/profile.php?id=61591817316799" target="_blank">
                        Tick@Geek
                    </a>
                </p>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>

<footer class="app-footer">
        
          <!--begin::To the end-->
          <div class="float-end d-none d-sm-inline">Project Management and Cost Monitoring System Beta 1.0</div>
          <!--end::To the end-->
          <!--begin::Copyright-->
          <strong>
              Powered by:&nbsp;
              <a href="https://tickageek.store/" class="text-decoration-none">Tick@Geek</a>
          </strong>

          <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
  <!--end::App Wrapper-->

  <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
     <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->

    <!-- <script type="text/javascript" src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.js"></script> -->
     <script src="<?=base_url('public/js/jquery/jquery-3.7.1.min.js')?>"></script>
    <script src="<?=base_url('public/js/adminlte.js')?>"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"></script> -->


   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
      

    <!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->
    <script src="<?=base_url('public/js/select2.min.js')?>"></script>

    <?= $this->renderSection('scripts') ?>

    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });


    function formatMoney(value) {
        return Number(value).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function parseMoney(value) {
      if (!value) return 0;

      return parseFloat(
          value.toString().replace(/[^0-9.-]/g, '')
      ) || 0;
    }



    </script>
    <!--end::OverlayScrollbars Configure-->

    <!-- OPTIONAL SCRIPTS -->

   
      
      <script
        src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
        crossorigin="anonymous"
      ></script>

   


      <script
        src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
        integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
        crossorigin="anonymous"
      ></script>

      <script src="<?=base_url('public/js/custom.js')?>"></script>


      
  </body>
  <!--end::Body-->
</html>
