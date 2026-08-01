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


if($_SERVER["REQUEST_METHOD"]=="POST"){


    $rows[$id]=[
        $_POST["wire"],
        $_POST["box"],
        $_POST["shelf"],
        $_POST["row"]
    ];


    $f=fopen("wires.csv","w");


    fputcsv($f,$header);


    foreach($rows as $r){

        fputcsv($f,$r);

    }


    fclose($f);


    header("Location: admin.php");
    exit;

}


$w=$rows[$id];


?>


<h1>Изменить провод</h1>


<form method="post">


Провод:<br>
<input name="wire" value="<?=$w[0]?>">
<br><br>


Ящик:<br>
<input name="box" value="<?=$w[1]?>">
<br><br>


Полка:<br>
<input name="shelf" value="<?=$w[2]?>">
<br><br>


Ряд:<br>
<input name="row" value="<?=$w[3]?>">
<br><br>


<button>
Сохранить
</button>


</form>