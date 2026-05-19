<?php
// 1. Connection
$conn = mysqli_connect("localhost", "root", "", "myapp");

// 2. Fetch Students
$sql = "SELECT id, full_name, roll_no, admission_no, class_no, student_pic FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$total_students = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Student List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7fe; font-family: 'Segoe UI', sans-serif; }
        .table-card { border: none; border-radius: 15px; overflow: hidden; box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.05); }
        .student-img { width: 45px; height: 45px; object-fit: cover; border-radius: 10px; }
        .btn-action { border-radius: 8px; padding: 5px 12px; }
    </style>
</head>
<body>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        <i class="bi bi-check-circle-fill me-2"></i>
        Student <strong><?php echo $_GET['name'] ?? ''; ?></strong> has been successfully created!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toastLiveExample = document.getElementById('liveToast');
        var toast = new bootstrap.Toast(toastLiveExample);
        toast.show();
    });
</script>
<?php endif; ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">SMS PRO</a>
        <div class="ms-auto">
            <a href="add_student.php" class="btn btn-light btn-sm fw-bold"><i class="bi bi-plus-lg"></i> Add New Student</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-white p-3 border-0 shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary text-white rounded-3 p-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-0">Total Students</h6>
                        <h4 class="mb-0 fw-bold"><?php echo $total_students; ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Student Records</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4">Profile</th>
                            <th>Full Name</th>
                            <th>Roll No</th>
                            <th>Admission No</th>
                            <th>Class</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4">
                                <img src="<?php echo $row['student_pic']; ?>" class="student-img border" alt="Student">
                            </td>
                            <td>
                                <div class="fw-bold"><?php echo $row['full_name']; ?></div>
                                <small class="text-muted">Student ID #<?php echo $row['id']; ?></small>
                            </td>
                            <td><span class="badge bg-soft-primary text-primary px-3"><?php echo $row['roll_no']; ?></span></td>
                            <td><?php echo $row['admission_no']; ?></td>
                            <td><?php echo $row['class_no']; ?></td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="view_student.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                                        <i class="bi bi-file-earmark-text"></i> Report
                                    </a>
                                    <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger btn-action ms-2" onclick="return confirm('Permanently delete this record?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>