<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .kpi-card .card-body { display: flex; align-items: center; }
        .kpi-card i { font-size: 2.5rem; opacity: 0.3; margin-right: 1rem; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Analytics Dashboard</h1>
            </div>

            <div class="row" id="kpi-cards">
                </div>
            
            <div class="row mt-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">Borrowing Trends (Last 12 Months)</div>
                        <div class="card-body">
                            <canvas id="borrowsChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">Top 5 Genres</div>
                        <div class="card-body">
                            <canvas id="genresChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">Most Borrowed Books</div>
                        <ul class="list-group list-group-flush" id="most-borrowed-list"></ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">Highest Rated Books</div>
                        <ul class="list-group list-group-flush" id="highest-rated-list"></ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">Most Wishlisted Books</div>
                        <ul class="list-group list-group-flush" id="most-wishlisted-list"></ul>
                    </div>
                </div>
            </div>
            
             <div class="row mt-4 mb-5">
                <div class="col-md-6">
                     <div class="card">
                        <div class="card-header">Most Active Members</div>
                        <ul class="list-group list-group-flush" id="most-active-list"></ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header text-white bg-danger">Overdue Books</div>
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead><tr><th>User</th><th>Book Title</th><th>Due Date</th></tr></thead>
                                <tbody id="overdue-books-table"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fetch data from the backend
    fetch('/TownLibrary/server/controllers/admin/analytics_data.php')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error('Error fetching analytics:', data.error);
                return;
            }

            // Populate KPI Cards
            const kpiContainer = document.getElementById('kpi-cards');
            kpiContainer.innerHTML = `
                <div class="col-md-3 mb-3">
                    <div class="card kpi-card bg-light">
                        <div class="card-body"><i class="bi bi-book"></i>
                            <div><h4 class="card-title mb-0">${data.kpis.total_books}</h4><p class="card-text text-muted">Total Books</p></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card kpi-card bg-light">
                        <div class="card-body"><i class="bi bi-people"></i>
                             <div><h4 class="card-title mb-0">${data.kpis.total_users}</h4><p class="card-text text-muted">Total Users</p></div>
                        </div>
                    </div>
                </div>
                 <div class="col-md-3 mb-3">
                    <div class="card kpi-card bg-light">
                        <div class="card-body"><i class="bi bi-journal-arrow-up"></i>
                            <div><h4 class="card-title mb-0">${data.kpis.total_borrows}</h4><p class="card-text text-muted">Total Borrows</p></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card kpi-card bg-light">
                        <div class="card-body"><i class="bi bi-journal-arrow-down"></i>
                             <div><h4 class="card-title mb-0">${data.kpis.currently_borrowed}</h4><p class="card-text text-muted">Currently Out</p></div>
                        </div>
                    </div>
                </div>
            `;

            // Populate Lists
            populateList('most-borrowed-list', data.most_borrowed, 'title', 'borrow_count');
            populateList('highest-rated-list', data.highest_rated, 'title', 'avg_rating', '★');
            populateList('most-wishlisted-list', data.most_wishlisted, 'title', 'wishlist_count');
            populateList('most-active-list', data.most_active_members, 'user_name', 'borrow_count');
            
            // Populate Overdue Table
            const overdueTable = document.getElementById('overdue-books-table');
            data.overdue_books.forEach(item => {
                overdueTable.innerHTML += `<tr><td>${item.user_name}</td><td>${item.title}</td><td>${item.due_date}</td></tr>`;
            });

            // Create Borrows Chart
            new Chart(document.getElementById('borrowsChart'), {
                type: 'bar',
                data: {
                    labels: data.borrow_trends.labels,
                    datasets: [{
                        label: 'Borrows',
                        data: data.borrow_trends.data,
                        backgroundColor: 'rgba(0, 123, 255, 0.5)'
                    }]
                },
                options: { responsive: true, scales: { y: { beginAtZero: true } } }
            });

            // Create Genres Chart
            new Chart(document.getElementById('genresChart'), {
                type: 'doughnut',
                data: {
                    labels: data.top_genres.labels,
                    datasets: [{
                        data: data.top_genres.data,
                        backgroundColor: ['#0d6efd', '#6c757d', '#198754', '#ffc107', '#dc3545']
                    }]
                },
                options: { responsive: true, plugins: { legend: { position: 'top' } } }
            });
        });

    function populateList(elementId, data, titleKey, valueKey, valueSuffix = '') {
        const list = document.getElementById(elementId);
        if(data.length === 0) {
            list.innerHTML = '<li class="list-group-item">No data available.</li>';
            return;
        }
        data.forEach(item => {
            const value = parseFloat(item[valueKey]).toFixed(1);
            list.innerHTML += `
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    ${item[titleKey]}
                    <span class="badge bg-secondary rounded-pill">${(valueSuffix === '★' ? value : parseInt(item[valueKey]))} ${valueSuffix}</span>
                </li>`;
        });
    }
});
</script>
</body>
</html>