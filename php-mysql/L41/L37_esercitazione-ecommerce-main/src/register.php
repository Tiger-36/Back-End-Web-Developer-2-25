<?php

include './layout.php';

$auth->requireGuest();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $auth->register($_POST);
}

ob_start();
?>
<div class="container">
<h1 class="text-center"> Registrati </h1>

    <form method="POST">
        <input class="form-control" type="text" name="nome" placeholder="Nome">
        <input class="form-control mt-2" type="text" name="cognome" placeholder="Cognome">
        <input class="form-control mt-2" type="email" name="email" placeholder="Email">
        <input class="form-control mt-2" type="password" name="password" placeholder="Password">
        <input class="form-control mt-2" type="text" name="indirizzo" placeholder="Indirizzo">
        <button class="btn btn-primary mt-2">Registrati</button>
    </form>
</div>


<?php

$content = ob_get_clean();
layout($content, 'Registrati');