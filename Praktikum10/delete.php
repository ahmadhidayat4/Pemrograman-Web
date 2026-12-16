<?php
include 'koneksi.php';

$id = (int) $_GET['id'];
$query = "DELETE FROM users WHERE id=$id";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil dihapus!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>