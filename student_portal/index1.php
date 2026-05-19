<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
</head>
<body>
    <form action="process.php" method="POST" enctype="multipart/form-data">
    <h3>Student Information</h3>
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="text" name="admission_no" placeholder="Admission No" required>
    <input type="text" name="roll_no" placeholder="Roll No">
    <input type="text" name="class_no" placeholder="Class (e.g. 10th)">
    <input type="text" name="session_year" placeholder="Session (e.g. 2025-26)">
    
    <label>Student Photo:</label>
    <input type="file" name="student_pic" accept="image/*">

    <h3>Academic Marks</h3>
    <!-- We use an array subjects[name] to make the PHP processing easier -->
    <input type="number" name="subjects[Mathematics]" placeholder="Math Marks" required>
    <input type="number" name="subjects[Science]" placeholder="Science Marks" required>
    <input type="number" name="subjects[English]" placeholder="English Marks" required>
    
    <label>Total Possible Marks per Subject:</label>
    <input type="number" name="total_per_subject" value="100">

    <button type="submit" name="submit">Register Student</button>
</form>
   <!-- <form method="POST" action="process.php" enctype="multipart/form-data">
    <label for="name">Student Name</label>
    <input id="name" type="text" name="studentname"><br>

    <label for="rollno">Roll No:</label>
    <input type="number" id="rollno" name="RollNo"><br>
    
    <label for="admission_no" >Admission No:</label>
    <input id="admission_no" name="admission_no" type="text"><br>

    <label for="class">Class</label>
    <input id="class" name="class_no" type="text"><br>

    <label for="sessionyear">Session Year</label>
    <input name="session_year" id="sessionyear" type="text"><br>

    <label for="profilepic">Profile Picture</label> 
    <input id="profilepic" name="student_pic" type="file"><br>
    <button type="submit">Submit Record</button>


    </form>
    --->
</body>
</html>

