<?php require_once "includes/header.php"; ?>
<?php require_once "includes/functions.php"; ?>

<?php
$students = getAllStudents();
if (empty($students)) {
    echo "No students registered yet.";
}
?>  
<h2>Registered Students</h2>
<table class="styled-table">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Gender</th>
        <th>Grade</th>
        <th>Phone Number</th>
        <th>Score</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php foreach($students as $student): ?>
    <tr>
        <td><?= $student["id"]; ?></td>
        <td><?= $student["name"]; ?></td>
        <td><?= $student["email"]; ?></td>
        <td><?= $student["age"]; ?></td>
        <td><?= $student["gender"]; ?></td>
        <td><?= $student["grade"]; ?></td>
        <td><?= $student["phone_number"]; ?></td>
        <td><?= $student["score"];?></td>
        <td><?= statusBadge($student["score"]); ?></td>
        <td><a href="edit.php?id=<?=$student["id"]?>">Edit</a>
        <br><a href="delete.php?id=<?=$student["id"]?>">Delete</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require_once "includes/footer.php"; ?>