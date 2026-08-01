<?php

$msg="";


if($_SERVER["REQUEST_METHOD"]=="POST"){


    $wire=trim($_POST["wire"]);
    $box=trim($_POST["box"]);
    $shelf=trim($_POST["shelf"]);
    $row=trim($_POST["row"]);


    $f=fopen("wires.csv","a");


    if(filesize("wires.csv") > 0){
        fwrite($f,"\n");
    }


    fputcsv($f,[
        $wire,
        $box,
        $shelf,
        $row
    ]);


    fclose($f);


    header("Location: admin.php");
    exit;

}



// чтение CSV

$wires=[];


if(file_exists("wires.csv")){


    $f=fopen("wires.csv","r");


    $header=fgetcsv($f);


    while(($r=fgetcsv($f))!==false){


        if(count($r)>=4){

            $wires[]=$r;

        }


    }


    fclose($f);

}

?>


<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<meta charset="utf-8">

<title>Управление проводами</title>


<style>

body{
font-family:Arial;
background:#eee;
padding:30px;
}


.box{

background:white;
padding:25px;
border-radius:10px;
max-width:900px;
margin:auto;

}


input{

font-size:20px;
padding:8px;
width:300px;

}


button{

font-size:20px;
padding:10px 30px;
background:#008000;
color:white;
border:0;
border-radius:5px;

}


table{

width:100%;
border-collapse:collapse;
margin-top:30px;

}


td,th{

border:1px solid #aaa;
padding:10px;
text-align:center;

}


th{

background:#333;
color:white;

}


.ok{

color:green;
font-size:22px;

}
/* ===== ADMIN PANEL ===== */


.admin-header{

    background:#222;
    color:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    margin-bottom:20px;

}


.admin-header h1{

    margin:0;
    font-size:clamp(30px,5vw,50px);

}



.form-grid{

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;

}



.field{

    display:flex;
    flex-direction:column;

}


.field label{

    font-size:20px;
    margin-bottom:5px;
    font-weight:bold;

}



.save-btn{

    background:#008a00;
    margin-top:20px;

}


.save-btn:hover{

    background:#006600;

}



.table-box{

    overflow-x:auto;

}



.admin-table{

    background:white;
    border-radius:10px;
    overflow:hidden;

}



.edit-btn{

    background:#0066cc;
    color:white;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
    display:inline-block;

}



.delete-btn{

    background:#cc0000;
    color:white;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
    display:inline-block;

}



.edit-btn:hover{

    background:#004999;

}



.delete-btn:hover{

    background:#990000;

}

</style>


</head>


<body>


<div class="container">


<div class="admin-header">

<h1>
 ⚙ PANEL ADMINISTRATORA
</h1>

</div>


<div class="card">


<h2>➕ Dodaj nowy przewód</h2>


<form method="post">


<div class="form-grid">


<div class="field">

<label>
Przewód
</label>

<input name="wire" placeholder="KB415645252" required>

</div>



<div class="field">

<label>
Pudełko
</label>

<input name="box" placeholder="KNB498949138" required>

</div>



<div class="field">

<label>
Regał
</label>

<input name="shelf" placeholder="R43" required>

</div>



<div class="field">

<label>
Rząd
</label>

<input name="row" placeholder="S5" required>

</div>


</div>



<button class="save-btn">

💾 Zapisać

</button>


</form>


</div>


<p class="ok">
<?= $msg ?>
</p>



<h1>Dodane przewody</h1>


<div class="card table-box">

<h2>
📦 Wpisane przewody
</h2>


<table class="admin-table">



<tr>

<th>Przewód</th>
<th>Pudełko</th>
<th>Regał</th>
<th>Rząd</th>

</tr>



<?php foreach($wires as $id=>$w): ?>

<tr>

<td><?=htmlspecialchars($w[0])?></td>

<td><?=htmlspecialchars($w[1])?></td>

<td><?=htmlspecialchars($w[2])?></td>

<td><?=htmlspecialchars($w[3])?></td>


<td>

<a class="edit-btn" href="edit.php?id=<?=$id?>">
✏️ Изменить
</a>


<a class="delete-btn" 
href="delete.php?id=<?=$id?>"
onclick="return confirm('Удалить этот провод?')">

🗑 Удалить

</a>


</td>


</tr>


<?php endforeach; ?>


</table>


</div>


</body>
</html>