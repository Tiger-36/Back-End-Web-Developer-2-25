<?php

include '../layout.php';

ob_start();
?>

<h1> Crea il prodotto </h1>


<form  method="POST">
    <input class="form-control" type="text" name="nome" placeholder="Scrivi il nome del prodotto...">
    <input class="form-control"type="number" name="prezzo" placeholder="Prezzo">
    <select class="form-control" name="categoria">
        <option value="software">Software</option>
        <option value="hardware">Hardware</option>
    </select>
    <select class="form-control" name="disponibile">
        <option value="1">Si</option>
        <option value="0">No</option>
    </select>

    <input class="form-control" type="text" name="img" placeholder="Link immagine">
    
    <textarea class="form-control" name="descrizione" placeholder="Scrivi la descrizione del prodotto"></textarea>

    <button class="btn btn-primary">Salva</button>
</form>


<?php

$campiAspettati = ['nome', 'prezzo', 'categoria', 'disponibile', 'img', 'descrizione']; 

$valori = verificaCampi($campiAspettati); //creo la variabile valori che conterrà l'array dei valori data dalla funzione

//destrutturazione dell'array valori così mi preparo già le variabili con i contenuti di $_POST da utilizzare nella query di inserimento del prodotto nel db
[$nome, $prezzo, $categoria, $disponibile, $img, $descrizione] = $valori;

var_dump($nome, $prezzo, $categoria, $disponibile, $img, $descrizione);




$content = ob_get_clean();
layout($content, 'Crea Prodotto');

