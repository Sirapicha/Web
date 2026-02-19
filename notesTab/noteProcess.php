<?php 

session_start();
include("../db/config.php");

$type = $_POST['type'];

// Delete note
if ($type == 1) {
    $id = $_POST['val'];

    // Prepared statement to get the title of note to be deleted for alert info
    $stmtGetTitle = $conn->prepare("SELECT title from note WHERE userId = ? AND id = ?");
    $stmtGetTitle->bind_param("ii", $_SESSION['userId'], $id);
    $stmtGetTitle->execute();

    $getTitle = $stmtGetTitle->get_result();
    $data = $getTitle ->fetch_assoc();
    $title = $data['title']; // Title to be deleted

    $stmtGetTitle->close();

    // Prepared statement
    $stmt = $conn->prepare("DELETE FROM note WHERE userId = ? AND id = ?");
    $stmt->bind_param("ii", $_SESSION['userId'], $id);

    if ($stmt->execute()) {
        echo    '<script>
                    alertPopup("Success!","<i>';
        echo        $title;
        echo        '</i> has been removed.");

                    $("#noteDisplay").load(" #noteDisplayLoad");
                </script>';
    }
    else {
        $stmt->close();
        die(mysqli_error($conn));
    }
}
// Edit note
else if ($type == 2) {
    $id = $_POST['val1'];
    $title = $_POST['val2'];
    $content = $_POST['val3'];

    // Prepared statement
    $stmt = $conn->prepare("UPDATE note SET title = ?, content = ? WHERE userId = ? AND id = ?");
    $stmt->bind_param("ssii", $title, $content, $_SESSION['userId'], $id);

    if ($stmt->execute()) {
        echo    '<script>
                    alertPopup("Success!","<i>';
        echo        $title;
        echo        '</i> has been updated.");

                    $("#noteDisplay").load(" #noteDisplayLoad");
                </script>';

        $stmt->close();
        return;
    }
    else {
        $stmt->close();
        die(mysqli_error($conn));
    }
}

?>