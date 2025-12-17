@extends('admin.layouts.admin')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>

                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                
                {{-- Active Users --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('users.index', ['status' => 'active']) }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $activeuserscount ?? 0 }}</h3>
                                <p>Active Users</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            
                {{-- Inactive Users --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('users.index', ['status' => 'inactive']) }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $inactiveuserscount ?? 0 }}</h3>
                                <p>Inactive Users</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-times"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>

            
                {{-- Export Contacts --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('exportcontactform.index') }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $exportcontacts ?? 0 }}</h3>
                                <p>Export Contacts</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-file-export"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            
                {{-- Contact Submissions --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('contactform.index') }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $contacts ?? 0 }}</h3>
                                <p>Contacts</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-address-book"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            
                {{-- Approved TradeHub --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('tradehub-innersubcategories.index') }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3>{{ $approvedTradehubCount ?? 0 }}</h3>
                                <p>Approved TradeHub</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-store"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            
                {{-- Approved WarehouseHub --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('warehouse-sub-categories.index') }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-secondary">
                            <div class="inner">
                                <h3>{{ $approvedWarehousehubCount ?? 0 }}</h3>
                                <p>Approved Warehouse</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-warehouse"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            
                {{-- Approved Sub Events --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('sub-events.index') }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-pink">
                            <div class="inner">
                                <h3>{{ $approvedSubEventCount ?? 0 }}</h3>
                                <p>Approved Sub Events</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            
                {{-- Approved Crop Essentials --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('crop-essentials.index') }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-soft-orange text-dark">
                            <div class="inner">
                                <h3>{{ $approvedCropEssentialCount ?? 0 }}</h3>
                                <p>Approved Crop Essentials</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            
                <style>
                    .bg-soft-orange {
                        background-color: #800000 !important;
                        color: #fff !important;
                    }
                </style>
            
                {{-- Approved Agri Support --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('agri-support-subcategories.index') }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-teal">
                            <div class="inner">
                                <h3>{{ $approvedAgriSupportSubCategoryCount ?? 0 }}</h3>
                                <p>Approved Agri Support</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-hands-helping"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            
                {{-- Approved Agri News --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('agri-news.index') }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-indigo">
                            <div class="inner">
                                <h3>{{ $approvedAgriNewsCount ?? 0 }}</h3>
                                <p>Approved Agri News</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            
                {{-- Approved Agri Guide Videos --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('agriguide-videos.index') }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-cyan">
                            <div class="inner">
                                <h3>{{ $approvedAgriGuideVideoCount ?? 0 }}</h3>
                                <p>Approved Guide Videos</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-video"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            
                {{-- Approved Agri Guide PDFs --}}
                <div class="col-lg-3 col-6">
                    <a href="{{ route('agriguide-pdfs.index') }}" style="text-decoration:none; color:inherit; display:block;">
                        <div class="small-box bg-purple">
                            <div class="inner">
                                <h3>{{ $approvedAgriGuidePdfCount ?? 0 }}</h3>
                                <p>Approved Guide PDFs</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                        </div>
                    </a>
                </div>
            </div>


            <div class="row d-flex align-items-stretch">
                <!-- Left col -->
                <section class="col-lg-6 connectedSortable d-flex">
                    <div class="card flex-fill">
                        <div class="card-header">
                            <h3 class="card-title" style="color:#001f3f !important">
                                <i class="fas fa-chart-pie mr-1"></i>
                                User Status
                            </h3>
                            <div class="card-tools">
                                <ul class="nav nav-pills ml-auto">
                                    <li class="nav-item">
                                        <a class="nav-link active" href="#revenue-chart" data-toggle="tab">Area</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#sales-chart" data-toggle="tab">Donut</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="tab-content p-0">
                                <!-- Area Chart -->
                                <div class="chart tab-pane active" id="revenue-chart"
                                    style="position: relative; height: 300px;">
                                    <canvas id="revenue-chart-canvas" height="300" style="height: 300px;"></canvas>
                                </div>

                                <!-- Donut Chart -->
                                <div class="chart tab-pane" id="sales-chart"
                                    style="position: relative; height: 300px;">
                                    <canvas id="sales-chart-canvas" height="300" style="height: 300px;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Right col -->
                
                <section class="col-lg-6 connectedSortable d-flex">
                    <div class="card bg-white flex-fill">
                        <div class="card-header border-0">
                            <h3 class="card-title" style="color: black !important;">
                                <i class="fas fa-users mr-1"></i>
                                Active Users (Last 6 Months)
                            </h3>
                            <div class="card-tools">
                                @if($percentageIncrease >= 0)
                                    <span class="text-success">
                                        ↑ {{ $percentageIncrease }}% Since last month
                                    </span>
                                @else
                                    <span class="text-danger">
                                        ↓ {{ abs($percentageIncrease) }}% Since last month
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="users-bar-chart"
                                style="min-height: 308px; height: 250px; max-height: 250px; max-width: 100%;">
                            </canvas>
                        </div>
                    </div>
                </section>

            </div>
        </div><!-- /.container-fluid -->
        
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #2eaf23; color: #fff;">
                    <strong>Bar Graph Representing Approved Counts:</strong>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-center align-items-center flex-wrap mb-3">
                        <div class="form-inline mx-2">
                            <label class="mr-2"><b>Start Date :</b></label>
                            <input type="date" id="from_date" class="form-control">
                        </div>
                        
                        <div class="form-inline mx-2" id="toDateWrapper">
                            <label class="mr-2"><b>End Date :</b></label>
                            <input type="date" id="to_date" class="form-control">
                        </div>

                        <button id="applyFilter" class="btn btn-success mx-2">Apply Filter</button>
                        <button id="refresh" class="btn btn-danger mx-2">Refresh</button>
                        <button id="downloadChart" class="btn btn-warning mx-2">
                            <i class="fa fa-download"></i> Download
                        </button>
                    </div>

                    <canvas id="approvedChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="container-fluid mt-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #2eaf23; color: #fff;">
                    <strong>Bar Graph Representing Android vs iOS Users (by Country):</strong>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-center align-items-center flex-wrap mb-3">
                        <div class="form-inline mx-2">
                            <label class="mr-2"><b>Start Date :</b></label>
                            <input type="date" id="user_from_date" class="form-control">
                        </div>

                        <div class="form-inline mx-2" id="toUserDateWrapper">
                            <label class="mr-2"><b>End Date :</b></label>
                            <input type="date" id="user_to_date" class="form-control">
                        </div>

                        <button id="userApplyFilter" class="btn btn-success mx-2">Apply Filter</button>
                        <button id="userRefresh" class="btn btn-danger mx-2">Refresh</button>
                        <button id="userDownloadChart" class="btn btn-warning mx-2">
                            <i class="fa fa-download"></i> Download
                        </button>
                    </div>

                    <canvas id="userDeviceChart" height="120"></canvas>
                </div>
            </div>
        </div>


        <div class="container-fluid">
            <div class="row">
                <!-- Recent Notifications -->
                <div class="col-md-6">
                    <div class="card shadow">
                        <div class="card-header bg-success">
                            <span style="color:white">
                                <b>Recent Notifications</b>
                                <button onclick="getRecentNotifications()" 
                                        style="float:right;background:none;color:white;border:none;" 
                                        title="Refresh">
                                    <i class="fas fa-sync"></i>
                                </button>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="table">
                                <table class="table table-hover">
                                    <thead>
                                        <th>S.No</th>
                                        <th>Added By</th>
                                        <th>Title</th>
                                    </thead>
                                    <tbody id="recent_pro">
                                        <tr>
                                            <td colspan="4" class="text-center">
                                                <div class="spinner-border" role="status">
                                                    <span class="sr-only">Loading...</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            
                <!-- Recent Users -->
                <div class="col-md-6">
                    <div class="card shadow">
                        <div class="card-header bg-info">
                            <span style="color:white">
                                <b>Recently Registered Users</b>
                                <button onclick="getRecentUsers()" 
                                        style="float:right;background:none;color:white;border:none;cursor:pointer;" 
                                        title="Refresh">
                                    <i class="fas fa-sync"></i>
                                </button>
                            </span>
                        </div>
    
                        <div class="card-body">
                            <div class="table">
                                <table class="table table-hover">
                                    <thead>
                                        <th>S.No</th>
                                        <th>Name</th>
                                        <th>Mobile Number</th>
                                        <th>Country</th>
                                    </thead>
                                    <tbody id="reg_users">
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                <div class="spinner-border" role="status">
                                                    <span class="sr-only">Loading...</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <style>
    .small-box .icon {
        opacity: 0.8;
    }
</style>
        </style>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('users-bar-chart').getContext('2d');
    
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($months),
                datasets: [
                    {
                        label: 'Android',
                        data: @json($androidData),
                        backgroundColor: 'rgba(54, 162, 235, 0.8)'
                    },
                    {
                        label: 'iOS',
                        data: @json($iosData),
                        backgroundColor: 'rgba(255, 99, 132, 0.8)'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        // Area chart - User Status
        const revenueCtx = document.getElementById('revenue-chart-canvas').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['Active Users', 'Inactive Users'],
                datasets: [{
                    label: 'User Count',
                    backgroundColor: 'rgba(60,141,188,0.9)',
                    borderColor: 'rgba(60,141,188,0.8)',
                    pointRadius: false,
                    pointColor: '#3b8bba',
                    pointStrokeColor: 'rgba(60,141,188,1)',
                    pointHighlightFill: '#fff',
                    pointHighlightStroke: 'rgba(60,141,188,1)',
                    data: [{{ $activeuserscount }}, {{ $inactiveuserscount }}]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Donut chart - User Status
        const salesCtx = document.getElementById('sales-chart-canvas').getContext('2d');
        new Chart(salesCtx, {
            type: 'doughnut',
            data: {
                labels: ['Ios Users', 'Android Users'],
                datasets: [{
                    data: [{{ $activeIosUsersCount }}, {{ $activeAndroidUsersCount }}],
                    backgroundColor: ['#6f42c1', '#fd7e14']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Chart.js DataLabels Plugin -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let chartInstance;

    function loadChart(from_date = '', to_date = '') {
        fetch("{{ route('dashboard.approved.counts') }}?from_date=" + from_date + "&to_date=" + to_date)
            .then(res => res.json())
            .then(data => {
                let ctx = document.getElementById("approvedChart").getContext("2d");

                if (chartInstance) {
                    chartInstance.destroy();
                }

                chartInstance = new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: Object.keys(data),
                        datasets: [{
                            label: "Approved Counts",
                            data: Object.values(data),
                            backgroundColor: "rgba(54, 162, 235, 0.6)"
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false },
                            datalabels: {
                                display: false, // hide during normal view
                                color: "#000",
                                anchor: "end",
                                align: "top",
                                font: { weight: "bold", size: 12 },
                                formatter: (value) => value
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 50 }
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });
            });
    }

    loadChart();

    document.getElementById("applyFilter").addEventListener("click", function () {
        let from = document.getElementById("from_date").value;
        let to   = document.getElementById("to_date").value;
        loadChart(from, to);
    });

    document.getElementById("refresh").addEventListener("click", function () {
        document.getElementById("from_date").value = '';
        document.getElementById("to_date").value = '';
        loadChart();
    });

    document.getElementById("downloadChart").addEventListener("click", function () {
        // Enable counts before saving
        chartInstance.options.plugins.datalabels.display = true;
    
        // Wait until chart is updated with labels
        chartInstance.update();
    
        setTimeout(() => {
            let canvas = document.getElementById("approvedChart");
    
            // Create a temporary white background
            let tmpCanvas = document.createElement("canvas");
            tmpCanvas.width = canvas.width;
            tmpCanvas.height = canvas.height;
            let tmpCtx = tmpCanvas.getContext("2d");
    
            // Fill background with white
            tmpCtx.fillStyle = "#fff";
            tmpCtx.fillRect(0, 0, tmpCanvas.width, tmpCanvas.height);
    
            // Draw chart (with counts) on top
            tmpCtx.drawImage(canvas, 0, 0);
    
            // Download
            let a = document.createElement("a");
            a.href = tmpCanvas.toDataURL("image/png", 1.0);
            a.download = "approved_counts_chart.png";
            a.click();
    
            // Hide counts again after saving
            chartInstance.options.plugins.datalabels.display = false;
            chartInstance.update();
        }, 300); // give 300ms for Chart.js to render labels
    });
});

// Datepicker logic
const fromInput = document.getElementById("from_date");
const toInput = document.getElementById("to_date");
const toWrapper = document.getElementById("toDateWrapper");

toWrapper.style.display = "none";

fromInput.addEventListener("change", function () {
    if (this.value) {
        toWrapper.style.display = "inline-flex";  
        toInput.setAttribute("min", this.value);  
        if (toInput.value && toInput.value < this.value) {
            toInput.value = this.value; 
        }
    } else {
        toWrapper.style.display = "none"; 
        toInput.value = '';
    }
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    let userChartInstance;

    function loadUserChart(from_date = '', to_date = '') {
        fetch("{{ route('dashboard.device.counts') }}?from_date=" + from_date + "&to_date=" + to_date)
            .then(res => res.json())
            .then(data => {
                let ctx = document.getElementById("userDeviceChart").getContext("2d");

                if (userChartInstance) {
                    userChartInstance.destroy();
                }

                let countries = Object.keys(data);
                let androidCounts = countries.map(c => data[c].Android);
                let iosCounts = countries.map(c => data[c].iOS);

                userChartInstance = new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: countries,
                        datasets: [
                            {
                                label: "Android",
                                data: androidCounts,
                                backgroundColor: "rgba(18, 188, 188, 0.6)"
                            },
                            {
                                label: "iOS",
                                data: iosCounts,
                                backgroundColor: "rgba(248, 107, 107, 0.74)"
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true },
                            datalabels: {
                                display: false, // hide counts by default
                                color: "#000",
                                anchor: "end",
                                align: "top",
                                font: { weight: "bold" }
                            }
                        },
                        scales: {
                            x: {
                                ticks: {
                                    font: {
                                        weight: 'bold',
                                        size: 12
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 50 }
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });
            });
    }

    loadUserChart();

    document.getElementById("userApplyFilter").addEventListener("click", function () {
        let from = document.getElementById("user_from_date").value;
        let to   = document.getElementById("user_to_date").value;
        loadUserChart(from, to);
    });

    document.getElementById("userRefresh").addEventListener("click", function () {
        document.getElementById("user_from_date").value = '';
        document.getElementById("user_to_date").value = '';
        loadUserChart();
    });

    document.getElementById("userDownloadChart").addEventListener("click", function () {
        // Turn on datalabels
        userChartInstance.options.plugins.datalabels.display = true;
        userChartInstance.update();

        setTimeout(() => {
            let canvas = document.getElementById("userDeviceChart");

            // Create temp canvas with white background
            let tmpCanvas = document.createElement("canvas");
            tmpCanvas.width = canvas.width;
            tmpCanvas.height = canvas.height;
            let tmpCtx = tmpCanvas.getContext("2d");

            tmpCtx.fillStyle = "#fff"; // white background
            tmpCtx.fillRect(0, 0, tmpCanvas.width, tmpCanvas.height);
            tmpCtx.drawImage(canvas, 0, 0);

            // Download
            let a = document.createElement("a");
            a.href = tmpCanvas.toDataURL("image/png", 1.0);
            a.download = "user_device_counts_chart.png";
            a.click();

            // Turn datalabels back off
            userChartInstance.options.plugins.datalabels.display = false;
            userChartInstance.update();
        }, 300);
    });
});

const userfromInput = document.getElementById("user_from_date");
const usertoInput = document.getElementById("user_to_date");
const touserWrapper = document.getElementById("toUserDateWrapper");

touserWrapper.style.display = "none";

userfromInput.addEventListener("change", function () {
    if (this.value) {
        touserWrapper.style.display = "inline-flex";
        usertoInput.setAttribute("min", this.value);
        if (usertoInput.value && usertoInput.value < this.value) {
            usertoInput.value = this.value;
        }
    } else {
        touserWrapper.style.display = "none";
        usertoInput.value = '';
    }
});
</script>

<script>
    
    function getRecentNotifications() {
        let tbody = $("#recent_pro");
        tbody.html(`<tr><td colspan="4" class="text-center"><div class="spinner-border" role="status"></div></td></tr>`);

        $.get("{{ route('admin.recent.notifications') }}", function(data) {
            let rows = "";
            if (data.length > 0) {
                $.each(data, function(index, note) {
                    rows += `<tr>
                        <td>${index + 1}</td>
                        <td><span class="badge badge-success">${note.added_by}</span></td>
                        <td>${note.title ?? '-'}</td>
                    </tr>`;
                });
            } else {
                rows = `<tr><td colspan="4" class="text-center">No recent notifications</td></tr>`;
            }
            tbody.html(rows);
        });
    }

    // Load Users
    function getRecentUsers() {
        let tbody = $("#reg_users");
        tbody.html(`<tr><td colspan="5" class="text-center"><div class="spinner-border" role="status"></div></td></tr>`);

        $.get("{{ route('admin.recent.users') }}", function(data) {
            let rows = "";
            if (data.length > 0) {
                $.each(data, function(index, user) {
                    rows += `<tr>
                        <td>${index + 1}</td>
                        <td>${user.name ?? '-'}</td>
                        <td>${(user.country_code ?? '')} ${(user.number ?? '')}</td>
                        <td>${user.current_location ?? '-'}</td>
                    </tr>`;
                });
            } else {
                rows = `<tr><td colspan="5" class="text-center">No recent users</td></tr>`;
            }
            tbody.html(rows);
        });
    }

    // Load on page ready
    $(document).ready(function() {
        getRecentNotifications();
        getRecentUsers();
    });
</script>

@endpush
