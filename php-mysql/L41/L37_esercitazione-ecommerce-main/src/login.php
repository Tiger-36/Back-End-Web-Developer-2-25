<?php

include './layout.php';



$auth->requireGuest();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $auth->login($_POST);
    }
    
ob_start();
?>

<div class="container">
<h1 class="text-center"> Accedi </h1>

    <form method="POST">
        <input class="form-control" type="email" name="email" placeholder="Inserisci la tua mail">
        <input class="form-control mt-2" type="password" name="password" placeholder="Password">
        <button class="btn btn-primary mt-2">Accedi</button>
    </form>
</div>


<?php

$content = ob_get_clean();
layout($content, 'Accedi');

