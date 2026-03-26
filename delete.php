<?php
$title = "Delete Record";
require_once './includes/header.php';
require_once './db/conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_id = $_POST['client_id'];
    $client_id = mysqli_real_escape_string($conn, $client_id);

    $sql = "DELETE FROM client_info WHERE client_id = '$client_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<div class='alert alert-success'>Record deleted successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error deleting record: " . mysqli_error($conn) . "</div>";
    }
}
?>

<a href="index.php" class="btn btn-primary mt-3">Back to Form</a>
<a href="viewrecords.php" class="btn btn-info mt-3">Back to View Records</a>

<?php
require_once './includes/footer.php';
?>