<?php require_once 'includes/header.php'; 
require_once 'includes/functions.php';
?>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $updated_student = [
        "name" => htmlspecialchars($_POST["student_name"]),
        "email" => htmlspecialchars($_POST["email"]),
        "age" => htmlspecialchars($_POST["age"]),
        "gender" => htmlspecialchars($_POST["gender"]),
        "grade" => htmlspecialchars($_POST["grade"]),
        "phone_number" => htmlspecialchars($_POST["phone_number"]),
        "score" => htmlspecialchars($_POST["score"]),
        "id" => htmlspecialchars($_POST["student_id"]),
    ];
    updateStudent($_POST['student_id'], $updated_student);
    header("Location: students.php");
    exit;
}

if(!isset($_GET['id'])){
    echo "No student ID";
    exit;
}
?>
<?php 
$id_to_edit = $_GET['id'];
$student_to_edit = null;
$student_index = null;
foreach($_SESSION['students'] as $index => $student){
    if($student['id'] == $id_to_edit){
        $student_to_edit = $student;
        $student_index = $index;
        break;
    }
}
if(!$student_to_edit){
    echo "Student not found";
    exit;
}
?>
<form action="edit.php" method="post">
    <input type="text" name="student_name" id="" value="<?= $student_to_edit['name']; ?>" placeholder="Enter your name" required>
    <input type="email" name="email" id="" value="<?= $student_to_edit['email']; ?>" placeholder="Enter your email" required>
    <input type="number" name="age" id="" value="<?= $student_to_edit['age']; ?>" placeholder="Enter your age" required>
    <div class="radio-group">
        <label><input type="radio" name="gender" value="Male" <?php if($student_to_edit['gender'] == 'Male') echo 'checked'; ?>> Male</label>
        <label><input type="radio" name="gender" value="Female" <?php if($student_to_edit['gender'] == 'Female') echo 'checked'; ?>> Female</label>
        <label><input type="radio" name="gender" value="Other" <?php if($student_to_edit['gender'] == 'Other') echo 'checked'; ?>> Other</label>
    </div>

    <select name="grade" required>
        <option value="">Select your grade</option>
        <option value="A" <?php if($student_to_edit['grade'] == 'A') echo 'selected'; ?>>A</option>
        <option value="B" <?php if($student_to_edit['grade'] == 'B') echo 'selected'; ?>>B</option>
        <option value="C" <?php if($student_to_edit['grade'] == 'C') echo 'selected'; ?>>C</option>
        <option value="D" <?php if($student_to_edit['grade'] == 'D') echo 'selected'; ?>>D</option>
        <option value="F" <?php if($student_to_edit['grade'] == 'F') echo 'selected'; ?>>F</option>
    </select>
    <input type="text" name="phone_number" id="" value="<?= $student_to_edit['phone_number']; ?>" placeholder="Enter your phone number" required>
    <input type="number" name="score" id="" value="<?= $student_to_edit['score']; ?>" placeholder="Enter your score" min="0" max="100" required>
    <input type="hidden" name="student_id" value="<?= $student_to_edit['id']; ?>">
    <button type="submit">Submit</button>
</form>
<?php require_once 'includes/footer.php'; ?>