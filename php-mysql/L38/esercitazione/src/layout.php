<?php
include __DIR__ . '/config.php';
include BASE_PATH . '/includes/Connection.php';

function layout($content, $titoloPagina){

include BASE_PATH . '/includes/header.php';
include BASE_PATH . '/includes/navbar.php';




echo $content;

include BASE_PATH . '/includes/footer.php';



};


function verificaCampi(array $fields){
    
    $tuttiCampi = []; //creo l'array vuoto per contenere i valori che inserisco dopo con il foreach

foreach($fields as $campo){
    $campiMancanti = false;
    if(!isset($_POST[$campo])){
        $campiMancanti = true;
        echo "<div>Campo $campo non inviato!</div>";
    }

    if(empty($_POST[$campo]) && !$campiMancanti){

        echo "<div>Campo $campo non inviato!</div>";
    }

    $tuttiCampi[] = $_POST[$campo]; //dopo il controllo di ogni campo il suo contenuto deve essere aggiunto all'array
}

    return $tuttiCampi; //la funzione mi restituisce l'array popolato con tutti i contenuti
}