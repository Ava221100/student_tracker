<?php
include 'includes/database.php';
include 'includes/header.php';
include 'includes/nav.php';

$stmt = $db->query("SELECT * FROM courses");
$courses = $stmt->fetchAll();
?>

<h2>Course List</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Course</th>
    <th>Instructor</th>
    <th>Credits</th>
    <th>Actions</th>
</tr>

<?php foreach($courses as $course): ?>
<tr>
    <td><?= $course['id']; ?></td>
    <td><?= $course['course_name']; ?></td>
    <td><?= $course['instructor']; ?></td>
    <td><?= $course['credits']; ?></td>
    <td>
        <a href="edit.php?id=<?= $course['id']; ?>">Edit</a>
        <a href="delete.php?id=<?= $course['id']; ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<?php include 'includes/footer.php'; ?>