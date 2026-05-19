<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student | SMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; }
        .form-card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .section-title { border-left: 5px solid #0d6efd; padding-left: 15px; margin-bottom: 25px; color: #495057; font-weight: 700; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-arrow-left-circle me-2"></i>Back to Home</a>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card form-card">
                <div class="card-body p-5">
                    
                    <form action="process.php" method="POST" enctype="multipart/form-data">
                        
                        <h4 class="section-title">Student Information</h4>
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" name="full_name" class="form-control form-control-lg" placeholder="e.g. Atif Aslam" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Roll Number</label>
                                <input type="number" name="roll_no" class="form-control form-control-lg" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Admission Number</label>
                                <input type="text" name="admission_no" class="form-control" placeholder="SMS-26-01" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Class</label>
                                <input type="text" name="class_no" class="form-control" placeholder="9th-A" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Session</label>
                                <input type="text" name="session_year" class="form-control" placeholder="2026-27" required>
                            </div>
                        </div>

                        <h4 class="section-title">Student Picture</h4>
                        <div class="mb-5">
                            <label class="form-label fw-semibold">Upload Profile Picture</label>
                            <input type="file" name="student_pic" class="form-control" accept="image/*">
                            <div class="form-text text-muted">Recommended: Passport-Size.</div>
                        </div>

                        <h4 class="section-title">Academic Marks</h4>
                        <div class="bg-light p-4 rounded-3 mb-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-primary">Mathematics</label>
                                    <input type="number" name="subjects[Math]" class="form-control" placeholder="Marks out of 100" min="0" max="100" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-primary">Physics</label>
                                    <input type="number" name="subjects[Science]" class="form-control" placeholder="Marks out of 100" min="0" max="100" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-primary">Chemistry</label>
                                    <input type="number" name="subjects[English]" class="form-control" placeholder="Marks out of 100" min="0" max="100" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-primary">Biology</label>
                                    <input type="number" name="subjects[English]" class="form-control" placeholder="Marks out of 100" min="0" max="100" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-primary">Islamiyat</label>
                                    <input type="number" name="subjects[English]" class="form-control" placeholder="Marks out of 100" min="0" max="100" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-primary">English</label>
                                    <input type="number" name="subjects[English]" class="form-control" placeholder="Marks out of 100" min="0" max="100" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-primary">Pakistan Studies</label>
                                    <input type="number" name="subjects[English]" class="form-control" placeholder="Marks out of 100" min="0" max="100" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-primary">Quaranic Studies</label>
                                    <input type="number" name="subjects[English]" class="form-control" placeholder="Marks out of 100" min="0" max="100" required>
                                </div>
                                <input type="hidden" name="total_per_subject" value="100">
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="bi bi-cloud-arrow-up-fill me-2"></i> Register Student and Save Records
                            </button>
                            <a href="index.php" class="btn btn-link text-muted mt-2">Cancel and Go Back</a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>