<?php 

session_start();
include("../db/config.php");

$title = $_POST['val1'];
$content = $_POST['val2'];

// Prepared statement
$stmt = $conn->prepare("INSERT INTO note (userId, title, content) VALUES (?,?,?)");
$stmt->bind_param("iss", $_SESSION['userId'], $title, $content);

if ($stmt->execute()) {
    echo    '<script>
                alertPopup("Success!","<i>';
    echo    $title;
    echo        '</i> has been added.");
     
                $("#noteDisplay").load(" #noteDisplayLoad");
            </script>';

    $stmt->close();
    return;
} 
else {
    $stmt->close();
    die(mysqli_error($conn));
}
    
?>

