<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Freelancer Hub Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="reports.css">
</head>
<body>
    <!-- Main Site Header -->
    <header>
        <div class="container">
            <div class="top-bar">
                <div class="logo">
                    <span><span class="logo-symbol">&lt;/&gt;</span>Freelancer<span class="hub">Hub</span></span>
                </div>
                <div class="nav-links">
                    <a href="home.html">Home</a>
                    <a href="job-listings.html">Job Listings</a>
                    <a href="post-job.html">Post Job</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="container">
            <div class="reports-wrapper">
                <h1 class="page-title">User Reports Management</h1>
                


                <div class="reports-grid">
                    <!-- Statistics Cards -->
                    <div class="report-card">
                        <div class="card-header">
                            <h3>Unread Reports</h3>
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="card-value">
                            <span class="number">28</span>
                            <span class="trend down"><i class="fas fa-arrow-down"></i> 5%</span>
                        </div>
                    </div>

                    <div class="report-card">
                        <div class="card-header">
                            <h3>Resolved Reports</h3>
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="card-value">
                            <span class="number">85</span>
                            <span class="trend up"><i class="fas fa-arrow-up"></i> 15%</span>
                        </div>
                    </div>
                </div>

                <!-- Reports List -->
                <div class="reports-list">
                    <div class="report-item">
                        <div class="report-header">
                            <div class="report-info">
                                <h3>Payment Issue</h3>
                                <span class="reporter">John Doe</span>
                            </div>
                            <div class="report-meta">
                                <span class="status unread">Unread</span>
                                <span class="date">2 hours ago</span>
                            </div>
                        </div>
                        <div class="report-details">
                            <p>I'm having trouble with my payment. The system shows my payment was successful but I haven't received any confirmation email...</p>
                            <div class="report-actions">
                                <button class="btn read"><i class="fas fa-eye"></i> Mark as Read</button>
                                <button class="btn reply"><i class="fas fa-reply"></i> Reply</button>
                                <button class="btn resolve"><i class="fas fa-check"></i> Mark as Resolved</button>
                                <button class="btn close"><i class="fas fa-times"></i> Close Report</button>
                            </div>
                        </div>
                    </div>

                    <div class="report-item">
                        <div class="report-header">
                            <div class="report-info">
                                <h3>Job Listing Issue</h3>
                                <span class="reporter">Jane Smith</span>
                            </div>
                            <div class="report-meta">
                                <span class="status in-progress">In Progress</span>
                                <span class="date">1 day ago</span>
                            </div>
                        </div>
                        <div class="report-details">
                            <p>I can't find the job I posted yesterday. It was a senior developer position...</p>
                            <div class="report-actions">
                                <button class="btn reply"><i class="fas fa-reply"></i> Reply</button>
                                <button class="btn resolve"><i class="fas fa-check"></i> Mark as Resolved</button>
                                <button class="btn close"><i class="fas fa-times"></i> Close Report</button>
                            </div>
                        </div>
                    </div>

                    <div class="report-item">
                        <div class="report-header">
                            <div class="report-info">
                                <h3>Profile Issue</h3>
                                <span class="reporter">Mike Johnson</span>
                            </div>
                            <div class="report-meta">
                                <span class="status resolved">Resolved</span>
                                <span class="date">3 days ago</span>
                            </div>
                        </div>
                        <div class="report-details">
                            <p>My profile picture isn't showing up after uploading...</p>
                            <div class="report-actions">
                                <button class="btn close"><i class="fas fa-times"></i> Close Report</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        // Reports page functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Chart initialization
            const initCharts = () => {
                // Get chart containers
                const jobStatsChart = document.querySelector('#job-stats-chart');
                const earningsChart = document.querySelector('#earnings-chart');
                const userStatsChart = document.querySelector('#user-stats-chart');

                if (jobStatsChart) {
                    // Job statistics chart
                    const ctx = jobStatsChart.getContext('2d');
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                            datasets: [{
                                label: 'Jobs Posted',
                                data: [120, 190, 150, 180, 160, 200],
                                backgroundColor: '#4CAF50',
                                borderColor: '#45a049',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }

                if (earningsChart) {
                    // Earnings chart
                    const ctx = earningsChart.getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                            datasets: [{
                                label: 'Total Earnings',
                                data: [50000, 75000, 60000, 85000, 90000, 100000],
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: '#2196F3',
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return '$' + value.toLocaleString();
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                if (userStatsChart) {
                    // User statistics chart
                    const ctx = userStatsChart.getContext('2d');
                    new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Freelancers', 'Employers', 'Total Users'],
                            datasets: [{
                                data: [450, 350, 800],
                                backgroundColor: ['#4CAF50', '#2196F3', '#FF9800']
                            }]
                        },
                        options: {
                            responsive: true
                        }
                    });
                }
            };

            // Date range filter
            const dateRangeFilter = document.querySelector('.date-range-filter');
            if (dateRangeFilter) {
                const startDateInput = dateRangeFilter.querySelector('#start-date');
                const endDateInput = dateRangeFilter.querySelector('#end-date');
                const filterButton = dateRangeFilter.querySelector('.filter-btn');

                filterButton.addEventListener('click', function() {
                    const startDate = startDateInput.value;
                    const endDate = endDateInput.value;

                    if (startDate && endDate) {
                        // Update charts with filtered data
                        updateChartsWithDateRange(startDate, endDate);
                    }
                });
            }

            // Export functionality
            const exportButtons = document.querySelectorAll('.export-btn');
            exportButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const format = this.dataset.format;
                    const reportType = this.dataset.reportType;
                    
                    // Simulate export
                    console.log(`Exporting ${reportType} report in ${format} format`);
                    
                    // Show success message
                    const successDiv = document.querySelector('.export-success');
                    if (successDiv) {
                        successDiv.style.display = 'block';
                        setTimeout(() => {
                            successDiv.style.display = 'none';
                        }, 3000);
                    }
                });
            });

            // Dashboard refresh
            const refreshBtn = document.querySelector('.refresh-btn');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', function() {
                    // Show loading state
                    this.classList.add('loading');
                    
                    // Simulate data refresh
                    setTimeout(() => {
                        this.classList.remove('loading');
                        updateCharts();
                        updateStats();
                    }, 2000);
                });
            }

            // Initialize charts
            initCharts();

            // Update stats
            updateStats();

            // Update stats every 5 minutes
            setInterval(updateStats, 300000);
        });

        // Helper functions
        function updateChartsWithDateRange(startDate, endDate) {
            // Simulate chart data update based on date range
            console.log(`Updating charts for date range: ${startDate} to ${endDate}`);
        }

        function updateCharts() {
            // Simulate chart data update
            console.log('Updating all charts with latest data');
        }

        function updateStats() {
            // Update statistics numbers
            const statsElements = document.querySelectorAll('.stat-number');
            statsElements.forEach(element => {
                const currentValue = parseInt(element.textContent);
                const newValue = currentValue + Math.floor(Math.random() * 100);
                element.textContent = newValue.toLocaleString();
            });
        }
    </script>
</body>
</html>
