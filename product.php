<!DOCTYPE html>
<html>
<body>

<?php
session_start();

// Database connect
$db = mysqli_connect('localhost', 'root', '', 'project');

// Check connection
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

// ✅ Select only the columns that exist
$sql = "SELECT id, username, password, email FROM users";  
$result = mysqli_query($db, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($db));
}

// Display results
if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Username</th><th>Password</th><th>Email</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["username"] . "</td>";
        echo "<td>" . $row["password"] . "</td>";
        echo "<td>" . $row["email"] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "0 results";
}

// Close connection
mysqli_close($db);
?> 

</body>
</html>





