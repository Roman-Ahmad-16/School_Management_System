@php
//Associative Array//


    echo "Associative Array" . "<br>";

    $age = array(

        "bill" => 25,
        "steve" => 45,
        "elon" => 56
    );

    echo $age["bill"] . "<br>";
    echo $age["steve"] . "<br>";
    echo $age["elon"] . "<br>";

    echo "<pre>";
    print_r($age);
    echo "</pre>";

    $age = [

        "bill" => 25,
        "steve" => 45,
        "elon" => 56
    ];

    $age["elon"] = "romi";

    echo $age["bill"] . "<br>";
    echo $age["steve"] . "<br>";
    echo $age["elon"] . "<br>";

    echo "<pre>";
    var_dump($age);
    echo "</pre>";

    $age = [

        100 => 25,
        5.5 => 45,
        "45" => 56
    ];


    echo $age[100] . "<br>";
    echo $age[5.5] . "<br>";
    echo $age["45"] . "<br>";


@endphp