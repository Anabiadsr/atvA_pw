<?php
$titulo =$_POST["titulo"] ?? "sem titulo";
$data =$_POST["data"] ?? "sem data";
$local =$_POST["local"] ?? "sem local";

 $response =[
   "status"=> "sucesso",
   "metodo"=> "POST",
   "tema"=> "Agenda de Eventos da ETEC",
   "mensagem"=> "Evento cadastrado com sucesso.",
   "evento"=> [
      "id"=> 4,
      "titulo"=>"$titulo",
      "data"=>"$data",
      "local"=> "$local"
 ]
];
echo json_encode($response,JSON_PRETTY_PRINT);
?>
