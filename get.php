<?php
header("content-Type: application/json; charset=utf-8");
$response =[  
   "status" =>"sucesso",
   "metodo"=> "GET",
   "tema"=> "Agenda de Eventos da ETEC",
   "dados"=> [
      "turma"=> "3DS",
      "periodo"=> "Diurno",
      "eventos"=> [
         [
            "id"=> 1,
            "titulo"=> "Feira Tecnológica",
            "data"=> "2026-04-10",
            "local"=> "Patio Principal"
         ],
         [
            "id"=> 2,
            "titulo"=> "Semana da Programação",
            "data"=> "2026-05-18",
            "local"=>"Laboratório 2"
         ],
         [
            "id"=> 3,
            "titulo"=> "Mostra de TCC",
            "data"=> "2026-06-22",
            "local"=>"Auditório"
         ]
      ]
]

         ];
   

http_response_code(200); 
echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);