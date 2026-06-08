<?php
include 'includes/database.php';

$id = $_GET['id'];

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $course = $_POST['course'];
    $instructor = $_POST['instructor'];
    $credits = $_POST['credits'];

    $query = "UPDATE courses
              SET course_name = :course,
                  instructor = :instructor,
                  credits = :credits
              WHERE id = :id";

    $statement = $db->prepare($query);

    $statement->bindValue(':course', $course);
    $statement->bindValue(':instructor', $instructor);
    $statement->bindValue(':credits', $credits);
    $statement->bindValue(':id', $id);

    $statement->execute();

    header("Location: index.php");
}

$query = "SELECT * FROM courses WHERE id = :id";
$statement = $db->prepare($query);
$statement->bindValue(':id', $id);
$statement->execute();
$course = $statement->fetch();
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<form method="post">

<input type="text"
name="course"
value="<?= $course['course_name']; ?>">

<input type="text"
name="instructor"
value="<?= $course['instructor']; ?>">

<input type="number"
name="credits"
value="<?= $course['credits']; ?>">

<button type="submit">Update</button>

</form>

<?php include 'includes/footer.php'; ?>