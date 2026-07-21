<?php require_once 'includes/header.php'; ?>
<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $errors = [];

    $student_name = isset($_POST["student_name"])?$_POST["student_name"]:"";
    $email = isset($_POST["email"])?$_POST["email"]:"";
    $age = isset($_POST["age"])?$_POST["age"]:"";
    $gender = isset($_POST["gender"])?$_POST["gender"]:"";
    $grade = isset($_POST["grade"])?$_POST["grade"]:"";
    $phone_number = isset($_POST["phone_number"])?$_POST["phone_number"]:"";
    $score = isset($_POST["score"])?$_POST["score"]:"";
    
    if (strlen($student_name) >= 3){
        $student_name = htmlspecialchars($student_name);
    }
    else{
        $errors['student_name'] = "Student name must be at least 3 characters long";
    }

    if(filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $email = htmlspecialchars($email);
    }
    else{
        $errors['email'] = "please enter a valid email";
    }
    if(filter_var($age, FILTER_VALIDATE_INT))
    {
        if ($age >= 5 && $age <= 100){
    $age = htmlspecialchars($age);
    }
    else{
        $errors['age'] = "Age must be between 5 and 100";
    }
    }
    else{
        $age = "Invalid age";
    }
    $valid_grades = ["A", "B", "C", "D", "F"];
    if (in_array($grade, $valid_grades)){
        $grade = htmlspecialchars($grade);
    }
    else{
        $errors['grade'] = "Please select a valid grade";
    }

    if (strlen($phone_number) === 11){
        $phone_number = htmlspecialchars($phone_number);
    }
    else{
        $errors['phone_number'] = "Please enter a valid 11 digits phone number";
    }
    if (filter_var($score, FILTER_VALIDATE_INT)){
        if($score > 100 || $score < 0){
            $errors['score'] = "Score must be between 0 and 100";
        }
        else{
            $score = htmlspecialchars($score);
        }
    }
    else{
        $errors['score'] = "Please enter a valid score";
    }
    if (empty($errors)){
        $student = [
    "id" => uniqid(),
    "name" => $student_name,
    "email" => $email,
    "age" => $age,
    "gender" => $gender,
    "grade" => $grade,
    "phone_number" => $phone_number,
    "score" => $score
    ];
    $_SESSION["students"][] = $student;
    echo "<p style='color:green'>Student registered successfully</p><br><br>";
    }
    else{
        foreach($errors as $key => $error){
            echo "<p style='color:red'>".$error . "</p>";
        }
        echo "<br><br>";
    }   
}
?>

<form action="register.php" method="post">
    <input type="text" name="student_name" id="" placeholder="Enter your name" required>
    <input type="email" name="email" id="" placeholder="Enter your email" required>
    <input type="number" name="age" id="" placeholder="Enter your age" required>
    <div class="radio-group">
        <label><input type="radio" name="gender" value="Male" required> Male</label>
        <label><input type="radio" name="gender" value="Female" required> Female</label>
        <label><input type="radio" name="gender" value="Other" required> Other</label>
    </div>

    <select name="grade" id="" required>
        <option value="">Select your grade</option>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
        <option value="D">D</option>
        <option value="F">F</option>
    </select>
    <input type="text" name="phone_number" id="" placeholder="Enter your phone number" required>
    <input type="number" name="score" id="" placeholder="Enter your score" min="0" max="100" required>
    <button type="submit">Submit</button>
</form>
<?php require_once 'includes/footer.php'; ?>