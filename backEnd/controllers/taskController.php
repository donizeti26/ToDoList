<?php


require_once __DIR__ . '/../models/TaskModel.php';


class taskController
{
  public function list()
  {
    $task = Task::all();
    echo json_encode($task);
  }

  public function show($id)
  {
    $task = Task::findById($id);

    echo json_encode($task);
  }

  public function update($id, $titulo, $descricao, $realizada)
  {
    $task = Task::updateTask($id, $titulo, $descricao, $realizada);

    echo json_encode($task);
  }
}
