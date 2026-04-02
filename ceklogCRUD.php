<?php
if ($_POST['username'] == "admin" && $_POST['password'] == "123") {
    header("Location: halCRUD.php");
} else {
    echo "Login gagal!";
}
?>