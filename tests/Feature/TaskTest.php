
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

// TESTE 1: Buscar uma tarefa existente
test('deve encontrar uma tarefa pelo ID', function () {
    global $pdo;

    // ARRANGE: preparar uma tarefa no banco
    $stmt = $pdo->prepare(
        'INSERT INTO tasks (titulo, descricao, realizada)
         VALUES (:titulo, :descricao, :realizada)'
    );

    $stmt->execute([
        'titulo' => 'Estudar Pest',
        'descricao' => 'Aprender testes automatizados',
        'realizada' => 0
    ]);

    $id = (int) $pdo->lastInsertId();

    // ACT: executar o método que queremos testar
    $task = Task::findById($id);

    // ASSERT: verificar o resultado
    expect($task)->toBeArray()
        ->and((int) $task['id'])->toBe($id)
        ->and($task['titulo'])->toBe('Estudar Pest')
        ->and($task['descricao'])->toBe('Aprender testes automatizados');
});

// TESTE 2: Buscar uma tarefa inexistente
test('deve retornar false quando a tarefa não existir', function () {

    // ACT
    $task = Task::findById(4294967295);

    // ASSERT
    expect($task)->toBeFalse();
});
