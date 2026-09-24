<?php

require_once __DIR__ . '/controllers/taskController.php';


$controller = new taskController();


//Capturando dados vindos da URL
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;




if ($action === 'list') {
  $controller->list();
  exit;
} else if ($action === 'show' && isset($id)) {
  $controller->show($id);
  exit;
} else if ($action === 'update') {
  $dados =  json_decode(
    file_get_contents("php://input"),
    true
  );


  $id = $dados['id'];
  $titulo = $dados['titulo'];
  $descricao = $dados['descricao'];
  $realizada = $dados['realizada'];
  $controller->update(
    $id,
    $titulo,
    $descricao,
    $realizada
  );
  exit;
};

http_response_code(400);

echo json_encode(['error' => 'Ação inválida']);
