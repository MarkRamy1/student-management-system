<?php require_once 'includes/header.php'; ?>

<form action="register.php" method="post">
<input type="text" name="name" id="" placeholder="Enter your name">
<input type="email" name="email" id="" placeholder="Enter your email">
<input type="number" name="age" id="" placeholder="Enter your age">
<input type="radio" name="gender" id="" value="Male">Male
<input type="radio" name="gender" id="" value="Female">Female
<input type="radio" name="gender" id="" value="Other">Other
<select name="grade" id="">
    <option value="">Select your grade</option>
    <option value="A">A</option>
    <option value="B">B</option>
    <option value="C">C</option>
    <option value="D">D</option>
    <option value="F">F</option>
</select>
<input type="text" name="phone_number" id="" placeholder="Enter your phone number">
<input type="number" name="score" id="" placeholder="Enter your score" min="0" max="100" value="0">
<button type="submit">Submit</button>
</form>
<?php?>
<?php require_once 'includes/footer.php'; ?>