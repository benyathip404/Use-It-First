<?php
require_once "config/database.php";

if (isset($_GET['type']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $type = ($_GET['type'] == 'used') ? 'Used' : 'Expired';
    $today = date('Y-m-d');

    $res_food = mysqli_query($connect, "SELECT name FROM foods WHERE id = $id");
    $food = mysqli_fetch_assoc($res_food);

    if ($food) {
        $food_name = mysqli_real_escape_string($connect, $food['name']);

        $sql_history = "INSERT INTO food_history (food_id, food_name, action, action_date)
                        VALUES ($id, '$food_name', '$type', '$today')";
        mysqli_query($connect, $sql_history);

        $sql_update = "UPDATE foods SET status = '$type' WHERE id = $id";
        mysqli_query($connect, $sql_update);
    }
}

header("Location: pantry.php");
exit();
?>