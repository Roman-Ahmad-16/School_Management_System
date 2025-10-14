@php

    $colors = array("red", "20", "green");

    echo $colors[0] . "<br>";
    echo $colors[1] . "<br>";
    echo $colors[2] . "<br>";

    $colors = ["red", "20", "green"];

    echo $colors[0] . "<br>";
    echo $colors[1] . "<br>";
    echo $colors[2] . "<br>";

    echo "<pre>";
    print_r($colors);
    echo "</pre>";

    $colors[0] = "red";
    $colors[1] = "blue";
    $colors[2] = "green";

    echo $colors[0] . "<br>";
    echo $colors[1] . "<br>";
    echo $colors[2] . "<br>";

    echo "<pre>";
    print_r($colors);
    echo "</pre>";

    $cities = ["GRW", "LHR", "DEHLI"];

    echo "<ul>";
    for ($city = 0; $city < 3; $city++) {
        echo "<li> $cities[$city] </li>";
    }
    echo "</ul>";

    
@endphp