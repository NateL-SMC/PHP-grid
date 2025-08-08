<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Maker</title>
</head>
<body>
    
<?php

    $rows = 0;
    $columns = 0;
    $table = array();
    $nestTable = array();

    function createTable ($rows,$columns) {
        if ($columns == 0 && $rows == 0) {
            echo "<h1>Table doesn't exist</h1>";
        }
        else {
            // Creates a Nested loop
            for ($i=0; $i < $rows; $i++) {
                for($y=0; $y < $columns; $y++) {
                    $nestTable[$y] = "[".$y."][".$i."]"; 
                }
                $table[$i] = $nestTable;
            }
            // Display
            $counter = 1;
            foreach ($table as $a) {
                echo "<div>";
                echo "<p>Row".$counter."</p>";
                foreach ($nestTable as $b) {
                    //echo "<p>Column".$counter."</p>";
                    echo "<button id='tablegrid'>".$b."</button>";
                }
                echo "</div>";
                $counter++;
            }

        }
    }

    createTable(10,10);
?>

<style>
    div{
        display:flex;
        flex-direction:row;
        /*    display: grid;
        grid-template-rows: auto auto;
        grid-template-columns:auto auto; */
    }
	#tablegrid {
        display: flex;
    	height: 4vw;
        width: 4vw;
        padding: 1%;
        background-color: black;
        border-radius: 5%;
        color:white;
    }
</style>

</body>
</html>

