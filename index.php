<?php
$name = "Ali Raza";
$skills = ["PHP", "Docker", "MySQL", "Linux"];
echo '<html>
<body style="background:#192a56;color:white;
font-family:Verdana;text-align:center">
<h1 style="color:#f8c291;margin-top:80px">'. $name .'</h1>
<h3>My Skills:</h3>
<ul style="list-style:none">';
foreach($skills as $skill){
    echo '<li style="font-size:18px;color:#f8c291">✔ '.$skill.'</li>';
}
echo '</ul>
<p>Dockerized PHP App by Ali Raza</p>
</body></html>';
?>
