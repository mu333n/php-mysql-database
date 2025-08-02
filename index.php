<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple PHP-MySQL Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add Student</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="email" name="email" placeholder="Student Email" required>
        <button type="submit" name="submit">Add</button>
    </form>

    <h3>Student List</h3>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th></tr>
        <?php
        $result = $conn->query("SELECT * FROM students");
        while($row = $result->fetch_assoc()) {
            echo "<tr><td>".$row["id"]."</td><td>".$row["name"]."</td><td>".$row["email"]."</td></tr>";
        }

        if(isset($_POST['submit'])){
            $name = $_POST['name'];
            $email = $_POST['email'];
            $conn->query("INSERT INTO students (name, email) VALUES ('$name', '$email')");
            header("Location: index.php");
        }
        ?>
    </table>
</div>
</body>
</html>