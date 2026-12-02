<?= $this->extend('main') ?>
<?= $this->section('content') ?>
 

            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 1-->
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3><?=$new_projects;?></h3>
                    <p>New Projects</p>
                  </div>
                  <svg class="small-box-icon"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true">
                  <path d="M9 2a2 2 0 0 0-2 2H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-1a2 2 0 0 0-2-2h-4z"/>
                  <path d="M9 4h6v2H9z"/>
                  <path d="M8 10h8v1.5H8zM8 13h8v1.5H8zM8 16h6v1.5H8z"/>
                  <path d="M6.5 11.5l1.2 1.2 2.3-2.3-1-1-1.3 1.3-.7-.7z"/>
                </svg>

                
                  <a
                    href="<?=base_url('projects/')?>"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 1-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 2-->
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3><?=$new_rs;?></h3>


                    <p>New RS</p>
                  </div>
                  <svg class="small-box-icon"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-hidden="true">
                    <path d="M6 2h8l4 4v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/>
                    <path d="M14 2v4h4"/>
                    <path d="M7 10h10v1.5H7zM7 13h10v1.5H7z"/>
                    <path d="M7.5 17.5l1.8 1.8 3.7-3.7-1.1-1.1-2.6 2.6-.7-.7z"/>
                  </svg>
                  <a
                    href="<?=base_url('rs/')?>"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 2-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 3-->
                <div class="small-box text-bg-warning">
                  <div class="inner">
                    <h3><?=$new_rir?></h3>

                    <p>New Deliveries</p>
                  </div>
                   <svg class="small-box-icon"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-hidden="true">
                    <path d="M3 7h11v8H3z"/>
                    <path d="M14 9h4l3 3v3h-7z"/>
                    <circle cx="7" cy="18" r="2"/>
                    <circle cx="17" cy="18" r="2"/>
                    <path d="M1 10h2M1 13h2" stroke="currentColor" stroke-width="1.5"/>
                  </svg>
                  <a
                    href="<?=base_url('rir/')?>"
                    class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 3-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 4-->
                <div class="small-box text-bg-danger">
                  <div class="inner">
                    <h3><?=$new_po?></h3>

                    <p>New PO</p>
                  </div>
                  <svg class="small-box-icon"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-hidden="true">
                    <path d="M3 7l9-5 9 5-9 5-9-5z"/>
                    <path d="M3 7v10l9 5 9-5V7"/>
                    <path d="M12 9l3.5 6h-7L12 9z"/>
                    <rect x="11.25" y="11" width="1.5" height="3" rx=".75"/>
                    <circle cx="12" cy="15.5" r="1"/>
                  </svg>
                  <a
                    href="<?=base_url('po/')?>"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 4-->
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->

            <!-- <div class="row">
              <div class="col col-md-8">
                  <div class="card h-100">
                    <div class="card-header">
                        <h4>Monthly Project Cost Comparison</h4>
                    </div>

                    <div class="card-body">
                        <canvas id="projectCostChart" height="100"></canvas>
                    </div>
                  </div>
              </div>

              <div class="col col-md-4">
                <div class="card h-100">
                  <div class="card-header">
                      <h4>Project Cost Distribution</h4>
                  </div>

                  <div class="card-body">
                      <canvas id="projectPieChart"></canvas>
                  </div>
              </div>
              </div>
            </div> -->
            
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('projectCostChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($projects['months']) ?>,
        datasets: [
            {
                label: 'Villamonte Gym',
                data: <?= json_encode($projects['villamonteGym']) ?>,
                borderWidth: 3,
                tension: .3
            },
            {
                label: '6310OG52',
                data: <?= json_encode($projects['project6310OG52']) ?>,
                borderWidth: 3,
                tension: .3
            }
        ]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false
        },
        plugins: {
            title: {
                display: true,
                text: 'Project Cost (Jan - Jun)'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ₱' +
                            Number(context.raw).toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + Number(value).toLocaleString();
                    }
                }
            }
        }
    }
});


const ctx2 = document.getElementById('projectPieChart');

new Chart(ctx2, {
    type: 'pie',
    data: {
        labels: [
            'Villamonte Gym',
            '6310OG52'
        ],
        datasets: [{
            data: [
                17200000,
                12700000
            ],
            backgroundColor: [
                '#36A2EB',
                '#FF6384'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Project Cost Distribution'
            },
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let value = context.raw;
                        let total = context.dataset.data.reduce((a, b) => a + b, 0);
                        let percentage = ((value / total) * 100).toFixed(1);

                        return context.label + ': ₱' +
                            value.toLocaleString() +
                            ' (' + percentage + '%)';
                    }
                }
            }
        }
    }
}); -->
</script>
<?= $this->endSection() ?>
