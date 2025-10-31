<?php
    require_once "settings.php";
    $dbconnect = mysqli_connect($host, $user, $pwd, $sql_db);
    if ($dbconnect) {
        $query = "SELECT * FROM cars";
        $result = mysqli_query($dbconnect, $query);
        if ($result) {
            echo "<p>Successfully connected!</p>";
        }
        else {
            echo "<p>Failed to connect</p>";
            header("Refresh: 2");
        };
        mysqli_close($dbconnect);
    }
    else {
        echo "<p>Unable to connect to the database</p>";
    };

    if (mysqli_num_rows($result) > 0){
        echo "<table style='text-align: center; border: black solid 1px'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Make</th>";
        echo "<th>Model</th>";
        echo "<th>Price</th>";
        echo "<th>Year of Manufacture</th>";
        echo "</tr>";
        echo "</thead>";
        while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['car_id'] . "</td>";
        echo "<td>" . $row['make'] . "</td>";
        echo "<td>" . $row['model'] . "</td>";
        echo "<td>" . $row['price'] . "</td>";
        echo "<td>" . $row['yom'] . "</td>";
        echo "</tr>";
    };
    }
    else{
        echo "There are no cars to display";
    }
?>
