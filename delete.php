<?php

$id=(int)($_GET["id"] ?? 0);


$rows=[];


$f=fopen("wires.csv","r");

$header=fgetcsv($f);


while(($r=fgetcsv($f))!==false){

    if(count($r)>=4){
        $rows[]=$r;
    }

}


fclose($f);



if(isset($rows[$id])){

    unset($rows[$id]);

}



$f=fopen("wires.csv","w");


fputcsv($f,$header);


foreach($rows as $r){

    fputcsv($f,$r);

}


fclose($f);



header("Location: admin.php");
exit;

?>