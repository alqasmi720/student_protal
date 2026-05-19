<?php
$conn = mysqli_connect("localhost", "root", "", "myapp");
$id = $_GET['id'];


$sql = "SELECT students.*, marks.* FROM students 
        JOIN marks ON students.id = marks.student_id 
        WHERE students.id = $id";
$result = mysqli_query($conn, $sql);

$marks = [];
while ($row = mysqli_fetch_assoc($result)) {
    $marks[] = $row;
}
$student = $marks[0];


$total_obtained = 0;
$total_possible = 0;
foreach ($marks as $m) {
    $total_obtained += $m['marks_obtained'];
    $total_possible += $m['total_marks'];
}
$percentage = ($total_obtained / $total_possible) * 100;
switch (true) {
    case ($percentage >= 80):
        $grade = "A+";
       
        break;
    case ($percentage >= 70):
        $grade = "A";
       
        break;
    case ($percentage >= 60):
        $grade = "B";
        
        break;
    case ($percentage >= 50):
        $grade = "C";
       
        break;
    default:
        $grade = "F";
        
        break;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Card - <?php echo $student['full_name']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; padding: 50px 0; }
        .report-card { background: white; border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); overflow: hidden; }
        .card-header-custom { background: #1a237e; color: white; padding: 40px; text-align: center; }
        .student-photo { width: 120px; height: 120px; object-fit: cover; border: 5px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .grade-box { background: #f8f9fa; border-radius: 15px; padding: 20px; text-align: center; border: 2px dashed #dee2e6; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="report-card">
                <div class="card-header-custom">
                    <img src="<?php echo $student['student_pic']; ?>" class="student-photo rounded-circle mb-3">
                    <h2 class="mb-0"><?php echo $student['full_name']; ?></h2>
                    <p class="opacity-75">Admission: <?php echo $student['admission_no']; ?> | Class: <?php echo $student['class_no']; ?></p>
                </div>
                
                <div class="card-body p-5">
                    <table class="table table-bordered text-center mb-4">
                        <thead class="table-light">
                            <tr>
                                <th>Subject</th>
                                <th>Marks Obtained</th>
                                <th>Total Marks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($marks as $m): ?>
                            <tr>
                                <td><?php echo $m['subject_name']; ?></td>
                                <td class="fw-bold"><?php echo $m['marks_obtained']; ?></td>
                                <td><?php echo $m['total_marks']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="grade-box">
                                <small class="text-muted d-block text-uppercase">Final Percentage</small>
                                <h3 class="text-primary mb-0"><?php echo number_format($percentage, 2); ?>%</h3>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="grade-box">
                                <small class="text-muted d-block text-uppercase">Letter Grade</small>
                                <h2 class="text-success mb-0"><?php echo $grade; ?></h2>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5 no-print">
                        <button onclick="window.print()" class="btn btn-outline-dark px-4 me-2">Print Report</button>
                        <a href="dashboard.php" class="btn btn-primary px-4">Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>