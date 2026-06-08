<?php
include 'includes/database.php';

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $course = $_POST['course'];
    $instructor = $_POST['instructor'];
    $credits = $_POST['credits'];

    $query = "INSERT INTO courses
              (course_name, instructor, credits)
              VALUES
              (:course, :instructor, :credits)";

    $statement = $db->prepare($query);

    $statement->bindValue(':course', $course);
    $statement->bindValue(':instructor', $instructor);
    $statement->bindValue(':credits', $credits);

    $statement->execute();

    header("Location: index.php");
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<h2>Add Course</h2>

<form method="post">

<label>Course Name</label>
<input type="text" name="course" required>

<label>Instructor</label>
<input type="text" name="instructor" required>

<label>Credits</label>
<input type="number" name="credits" required>

<button type="submit">Add Course</button>

</form>

<?php include 'includes/footer.php'; ?>