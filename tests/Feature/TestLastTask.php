
<?php

require_once __DIR__ . '/../../backEnd/models/TaskModel.php';
// Disponibiliza a conexão PDO no escopo global
$GLOBALS['pdo'] = $pdo;



// Executa antes de cada teste
beforeEach(function () {
    global $pdo;

    $pdo->beginTransaction();
});

// Executa depois de cada teste
afterEach(function () {
    global $pdo;

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
});
test('deve encontrar a tarefa correta quando existem várias', function () {
    global $pdo;
    // ARRANGE: duas tarefas diferentes
    $stmt = $pdo->prepare(
        'INSERT INTO tasks (titulo, descricao, realizada)
VALUES (:titulo, :descricao, :realizada)'
    );
    $stmt->execute([
        'titulo' => 'Tarefa A',
        'descricao' => 'Primeira',
        'realizada' => 0
    ]);
    $idA = (int) $pdo->lastInsertId();
    $stmt->execute([
        'titulo' => 'Tarefa B',
        'descricao' => 'Segunda',
        'realizada' => 1
    ]);
    $idB = (int) $pdo->lastInsertId();
    // ACT
    $task = Task::findById($idB);
    // ASSERT
    expect($task['titulo'])->toBe('Tarefa B')
        ->and((int) $task['realizada'])->toBe(1)
        ->and((int) $task['id'])->not->toBe($idA);
});
