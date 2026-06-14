<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<div class="row g-4 mb-4">
    <!-- Stat Cards -->
    <div class="col-md-3">
        <div class="card-p d-flex align-items-center gap-3">
            <div class="icon-box-p" style="background: rgba(79, 70, 229, 0.1); color: #4F46E5;">
                <i class="fas fa-wallet"></i>
            </div>
            <div>
                <div class="text-muted small fw-700 uppercase">Total Revenue</div>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-800 m-0">P2,450,000</h3>
                </div>
                <div class="text-success small fw-700">
                    <i class="fas fa-arrow-up me-1"></i> 15.8% <span class="text-muted fw-500 small">vs last month</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-p d-flex align-items-center gap-3">
            <div class="icon-box-p" style="background: rgba(16, 185, 129, 0.1); color: #10B981;">
                <i class="fas fa-project-diagram"></i>
            </div>
            <div>
                <div class="text-muted small fw-700 uppercase">Active Projects</div>
                <h3 class="fw-800 m-0"><?php echo $stats['active_projects'] ?? '86'; ?></h3>
                <div class="text-success small fw-700">
                    <i class="fas fa-arrow-up me-1"></i> 8.1%
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-p d-flex align-items-center gap-3">
            <div class="icon-box-p" style="background: rgba(239, 68, 68, 0.1); color: #EF4444;">
                <i class="fas fa-ticket-alt"></i>
            </div>
            <div>
                <div class="text-muted small fw-700 uppercase">Open Tickets</div>
                <h3 class="fw-800 m-0"><?php echo $stats['open_tickets'] ?? '34'; ?></h3>
                <div class="text-danger small fw-700">
                    <i class="fas fa-arrow-up me-1"></i> 4.2%
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-p d-flex align-items-center gap-3">
            <div class="icon-box-p" style="background: rgba(45, 212, 191, 0.1); color: #2DD4BF;">
                <i class="fas fa-th-large"></i>
            </div>
            <div>
                <div class="text-muted small fw-700 uppercase">New Leads</div>
                <h3 class="fw-800 m-0">56</h3>
                <div class="text-success small fw-700">
                    <i class="fas fa-arrow-up me-1"></i> 10.7%
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Revenue Overview -->
    <div class="col-lg-8">
        <div class="card-p h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-800 m-0">Revenue Overview</h5>
                <select class="form-select form-select-sm w-auto border-0 bg-light fw-600">
                    <option>Last 12 Months</option>
                </select>
            </div>
            <div id="revenueChart" style="min-height: 300px;"></div>
        </div>
    </div>

    <!-- Leads Funnel -->
    <div class="col-lg-4">
        <div class="card-p h-100">
            <h5 class="fw-800 mb-4">Leads Funnel</h5>
            <div class="funnel-container mt-4">
                <div class="funnel-stage" style="width: 100%; background: #4F46E5;">
                    <span>New Lead</span>
                    <span class="fw-800">100</span>
                </div>
                <div class="funnel-stage" style="width: 80%; background: #2DD4BF;">
                    <span>Contacted</span>
                    <span class="fw-800">80</span>
                </div>
                <div class="funnel-stage" style="width: 60%; background: #FBBF24;">
                    <span>Proposal</span>
                    <span class="fw-800">45</span>
                </div>
                <div class="funnel-stage" style="width: 40%; background: #F87171;">
                    <span>Negotiation</span>
                    <span class="fw-800">30</span>
                </div>
                <div class="funnel-stage" style="width: 25%; background: #6366F1;">
                    <span>Won</span>
                    <span class="fw-800">15</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Top Services -->
    <div class="col-lg-7">
        <div class="card-p h-100">
            <h5 class="fw-800 mb-4">Top Services</h5>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div id="servicesChart"></div>
                </div>
                <div class="col-md-6">
                    <div class="service-list">
                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="dot" style="background: #4F46E5;"></div>
                                <span class="fw-600">Web Development</span>
                            </div>
                            <span class="fw-600">60%</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="dot" style="background: #2DD4BF;"></div>
                                <span class="fw-600">Mobile App</span>
                            </div>
                            <span class="fw-600">20%</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="dot" style="background: #C084FC;"></div>
                                <span class="fw-600">IT Support</span>
                            </div>
                            <span class="fw-600">10%</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="dot" style="background: #64748B;"></div>
                                <span class="fw-600">Others</span>
                            </div>
                            <span class="fw-600">5%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="col-lg-5">
        <div class="card-p h-100">
            <h5 class="fw-800 mb-4">Recent Activities</h5>
            <div class="activity-timeline">
                <div class="activity-item">
                    <div class="activity-marker" style="background: #2DD4BF;"><i class="fas fa-plus"></i></div>
                    <div class="activity-info">
                        <div class="fw-700">New client registered - ABC Center</div>
                        <div class="small text-muted">10 mins ago</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-marker" style="background: #4F46E5;"><i class="fas fa-receipt"></i></div>
                    <div class="activity-info">
                        <div class="fw-700">Invoice #INV-2024-001 paid</div>
                        <div class="small text-muted">1 hour ago</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-marker" style="background: #EF4444;"><i class="fas fa-headset"></i></div>
                    <div class="activity-info">
                        <div class="fw-700">New ticket created by Juan Dela Cruz</div>
                        <div class="small text-muted">2 hours ago</div>
                    </div>
                </div>
                <div class="activity-item border-0 pb-0">
                    <div class="activity-marker" style="background: #94A3B8;"><i class="fas fa-check"></i></div>
                    <div class="activity-info">
                        <div class="fw-700">Project "School IMS" completed</div>
                        <div class="small text-muted">1 day ago</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .icon-box-p {
        width: 54px; height: 54px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem;
    }

    .funnel-stage {
        height: 48px;
        border-radius: 8px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 1.5rem;
        color: white;
        font-size: 0.9rem;
        margin-left: auto; margin-right: auto;
    }

    .dot { width: 10px; height: 10px; border-radius: 50%; }

    .activity-timeline { position: relative; padding-left: 20px; }
    .activity-item {
        position: relative;
        padding-left: 30px;
        padding-bottom: 25px;
        border-left: 2px solid #F1F5F9;
    }
    .activity-marker {
        position: absolute;
        left: -16px;
        width: 32px; height: 32px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 0.8rem;
        border: 4px solid #FFF;
    }
    .activity-info { margin-top: -2px; }
</style>

<script>
    // Revenue Line Chart
    var revenueOptions = {
        series: [{
            name: 'Revenue',
            data: [450, 600, 480, 750, 620, 900, 780, 1100, 950, 1300, 1150, 1500]
        }],
        chart: {
            height: 350,
            type: 'area',
            toolbar: { show: false },
            fontFamily: 'Plus Jakarta Sans'
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 3, colors: ['#4F46E5'] },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.45,
                opacityTo: 0.05,
                stops: [20, 100, 100, 100]
            }
        },
        xaxis: {
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        grid: { borderColor: '#F1F5F9' },
        yaxis: { labels: { formatter: function (val) { return "P" + val + "k" } } }
    };
    var revenueChart = new ApexCharts(document.querySelector("#revenueChart"), revenueOptions);
    revenueChart.render();

    // Top Services Donut
    var servicesOptions = {
        series: [60, 20, 10, 5],
        chart: { type: 'donut', height: 250 },
        colors: ['#4F46E5', '#2DD4BF', '#C084FC', '#64748B'],
        labels: ['Web Dev', 'Mobile', 'IT', 'Others'],
        legend: { show: false },
        dataLabels: { enabled: false },
        plotOptions: {
            pie: {
                donut: {
                    size: '75%',
                    labels: {
                        show: true,
                        total: { show: true, label: 'Total', formatter: () => '2,450' }
                    }
                }
            }
        }
    };
    var servicesChart = new ApexCharts(document.querySelector("#servicesChart"), servicesOptions);
    servicesChart.render();
</script>
