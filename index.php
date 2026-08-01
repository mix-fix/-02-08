<?php
session_start();

$data=[];

if(($f=fopen("wires.csv","r"))){

$h=fgetcsv($f);

while(($r=fgetcsv($f))!==false){

$data[trim($r[0])] = [
"box"=>trim($r[1] ?? ""),
"shelf"=>trim($r[2] ?? ""),
"row"=>trim($r[3] ?? "")
];

}

fclose($f);
}


$msg="";
$color="#222";


if(isset($_SESSION["done"])){
    $color="#008a00";
    $msg="✔ ВСЕ ПРАВИЛЬНО";
    unset($_SESSION["done"]);
}


if(!isset($_SESSION["step"]))
    $_SESSION["step"]="wire";


if($_SERVER["REQUEST_METHOD"]==="POST"){

    $v=trim($_POST["scan"]);


    if($_SESSION["step"]==="wire"){


        if(isset($data[$v])){


            $_SESSION["wire"]=$v;

            $_SESSION["box"]=$data[$v]["box"];


            $_SESSION["location"]=
            $data[$v]["shelf"]." ".
            $data[$v]["row"];


            $_SESSION["step"]="box";


            $msg="
            Przewód: <b>$v</b><br><br>

            lokalizacja pudełka:
            <h2>{$_SESSION["location"]}</h2>

            Pudełko:
            <b>{$_SESSION["box"]}</b>

            <br><br>

            Teraz proszę zeskanować pudełko
            ";


        }else{


            $color="#b30000";
            $msg="✖ Nie znaleziono przewodu";


        }


    }else{


        if(isset($_SESSION["box"]) && $v === $_SESSION["box"]){


            $color="#008a00";
            $msg="✔ Wszystko poprawnie";


        }else{


            $color="#b30000";

            $msg="
            ✖ Błąd skanowania<br>
            trzeba: ".$_SESSION["box"]."<br>
            Zeskanowano: ".$v;


        }


        $_SESSION["step"]="wire";


        unset(
            $_SESSION["wire"],
            $_SESSION["box"],
            $_SESSION["location"]
        );


    }

}

?>
<!doctype html><html><head><meta charset="utf-8">

<style>
body{margin:0;font-family:Arial;background:<?= $color ?>;color:#fff;display:flex;justify-content:center;align-items:center;height:100vh}
.box{background:#222;padding:30px;border-radius:12px;width:700px;text-align:center}
input{font-size:36px;width:90%;padding:15px;text-align:center}
h1{font-size:42px} .msg{font-size:34px;margin:20px}
</style></head><body><div class="box">
<h1><?= $_SESSION["step"]==="wire"?"Proszę zeskanować przewód":"Zeskanowany przewód:" ?></h1>
<div class="msg"><?= $msg ?></div>
<form method="post" id="scanForm">
<input autofocus id="scan" name="scan" autocomplete="off">
</form>

<script>

window.onload=function(){

    let scan=document.getElementById("scan");

    scan.focus();

};


// после сканирования снова ставим курсор в поле

document.getElementById("scan").addEventListener("blur",function(){

    setTimeout(()=>{

        document.getElementById("scan").focus();

    },100);

});


</script>
</div></body></html>