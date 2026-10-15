<?php
include 'db.php';

if (isset($_POST['search'])) {
    $name = $_POST['name'];

    $sql = "SELECT * FROM students WHERE name LIKE '%$name%'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "ID: " . $row['id'] . "<br>";
            echo "Name: " . $row['name'] . "<br>";
            echo "Age: " . $row['age'] . "<br><br>";
        }
    } else {
        echo "No student found";
    }
}
?>

<form method="post">
    Enter name:
    <input type="text" name="name" required>
    <input type="submit" name="search" value="Search">
</form>