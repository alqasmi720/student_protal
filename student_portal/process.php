<?php


$conn = mysqli_connect("localhost", "root","", "myapp");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    
    
    $full_name    = mysqli_real_escape_string($conn, $_POST['full_name']);
    $admission_no = mysqli_real_escape_string($conn, $_POST['admission_no']);
    $roll_no      = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $class_no     = mysqli_real_escape_string($conn, $_POST['class_no']);
    $session_year = mysqli_real_escape_string($conn, $_POST['session_year']);

    
    $pic_name    = $_FILES['student_pic']['name'];
    $temp_name   = $_FILES['student_pic']['tmp_name'];
    $folder      = "uploads/";
    
    
    $upload_path = $folder . time() . "_" . $pic_name; 

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true); 
    }
    move_uploaded_file($temp_name, $upload_path);

    
    $student_sql = "INSERT INTO students (full_name, admission_no, roll_no, student_pic, class_no, session_year) 
                    VALUES ('$full_name', '$admission_no', '$roll_no', '$upload_path', '$class_no', '$session_year')";

    
    $query_run = mysqli_query($conn, $student_sql);

    if ($query_run) {
        
        $student_id = mysqli_insert_id($conn);
        
        $subjects = $_POST['subjects'];
        $total_per_subject = $_POST['total_per_subject'];

        
        foreach ($subjects as $subject_name => $marks_obtained) {
            $subject_name = mysqli_real_escape_string($conn, $subject_name);
            $marks_obtained = mysqli_real_escape_string($conn, $marks_obtained);
            
            $marks_sql = "INSERT INTO marks (student_id, subject_name, marks_obtained, total_marks) 
                          VALUES ('$student_id', '$subject_name', '$marks_obtained', '$total_per_subject')";
            
            mysqli_query($conn, $marks_sql);
        }

        
        header("Location: dashboard.php?status=success&name=" . urlencode($full_name));
        exit();

    } else {
        
        echo "Error: " . mysqli_error($conn);
    }
}
?>