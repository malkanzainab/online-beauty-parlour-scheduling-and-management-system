<?php
include 'config.php';
$sql = "ALTER TABLE orders ADD COLUMN status varchar(50) DEFAULT 'Processing'";
if ($conn->query($sql) === TRUE) {
    echo "Column 'status' added successfully";
} else {
    echo "Error modifying table: " . $conn->error;
}
?>