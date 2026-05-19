<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7fe; }
        .hero-section { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: white; padding: 60px 0; border-radius: 0 0 50px 50px; }
        .stat-card { border: none; border-radius: 15px; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .icon-box { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 15px; }
        .bg-soft-primary { background-color: #e0e7ff; color: #4e73df; }
        .bg-soft-success { background-color: #dcfce7; color: #16a34a; }
        .bg-soft-warning { background-color: #fef3c7; color: #d97706; }
    </style>
</head>
<body>

<div class="hero-section text-center mb-5">
    <div class="container">
        <i class="bi bi-mortarboard fs-1 mb-3"></i>
        <h1 class="display-5 fw-bold">Student Management System</h1>
        <p class="lead">Efficiently manage records, track grades, and generate report cards.</p>
    </div>
</div>

<div class="container">
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm h-100 p-4">
                <div class="icon-box bg-soft-primary">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h4>Add Student</h4>
                <p class="text-muted">Register a new student with their profile details and marks.</p>
                <a href="add_student.php" class="btn btn-primary mt-auto">Open Form</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm h-100 p-4">
                <div class="icon-box bg-soft-success">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h4>Student List</h4>
                <p class="text-muted">View, search, and manage existing student records.</p>
                <a href="dashboard.php" class="btn btn-success mt-auto">View Directory</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm h-100 p-4">
                <div class="icon-box bg-soft-warning">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                </div>
                <h4>Performance</h4>
                <p class="text-muted">Automatic grade conversion and percentage calculations.</p>
                <button class="btn btn-warning mt-auto text-white" disabled>Stats Coming Soon</button>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4 text-center bg-white">
                <h5 class="mb-0 text-muted">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> 
                    Database Connection: <span class="text-dark">Active (localhost)</span>
                </h5>
            </div>
        </div>
    </div>
</div>

<footer class="text-center mt-5 pb-4 text-muted">
    <small>&copy; 2026 Student Management System | Built with PHP & Bootstrap 5</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>