<?php 
include "./controller/controlador.php";


$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
echo $url;

if($url == "/04-02-26/"){
    mainpage();
}
else if ($url == "/04-02-26/gatos"){
   gatospage();
}
else if ($url == "/04-02-26/cachorros"){
    cachorrospage();
}
else if ($url == "/04-02-26/peixes"){
    peixespage();
}
else if ($url == "/04-02-26/coelhos"){
    coelhospage();
}
else if ($url == "/04-02-26/pesquisa"){
    pesquisapage();
}
else {
    echo "404 not found";
}
?>