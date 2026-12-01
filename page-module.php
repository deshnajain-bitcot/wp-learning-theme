<?php
    echo "converting array into object <br>";
        $info=array(
            'name'=>'disha',
            'age'=>13,
        );
        // print_r($info);
        $obj=(object)$info;
        print_r($obj);
        echo "<br>";


    echo "std class <br>";

    $obj2=new stdclass;
    $obj2->name="disha sahu";
    $obj2 ->role="engineer";

    print_r($obj2);

?>