<?php
$title = "View Records";
require_once './includes/header.php';
require_once './db/conn.php';
?>

<h1 class="text-center mb-4">Client Records</h1>

<?php
$sql = "SELECT * FROM client_info";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<table class='table table-bordered table-striped'>";
    echo "<thead class='table-dark'>";
    echo "<tr>";
    echo "<th>ID</th>";
    echo "<th>Email</th>";
    echo "<th>Address</th>";
    echo "<th>City</th>";
    echo "<th>Province</th>";
    echo "<th>Postal Code</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['client_id'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['address'] . "</td>";
        echo "<td>" . $row['city'] . "</td>";
        echo "<td>" . $row['province'] . "</td>";
        echo "<td>" . $row['postalcode'] . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "<div class='alert alert-warning'>No records found.</div>";
}
?>

<a href="index.php" class="btn btn-primary">Back to Form</a>

<?php
require_once './includes/footer.php';
?>