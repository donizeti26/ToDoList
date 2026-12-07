<?php

function sacar($valor, $saldo){

if($saldo<0){
    throw new InvalidArgumentException("O valor do saldo não pode ser negativo");
};
    if($valor<=0){
        throw new InvalidArgumentException("O valor do saque deve ser maior que zero");
    };

    if($valor>$saldo){
        throw new InvalidArgumentException("Saldo insulficiente");
        
    };

    return $saldo - $valor;
};




dataset('saques_invalidos',[
    'saque negativo' => [-500,600, 'O valor do saque deve ser maior que zero'],
    'saque zerado' => [0,600,"O valor do saque deve ser maior que zero"],
    'saque insulficiente' => [500,100, "Saldo insulficiente"],
    'saldo negativo' => [500,-600, "O valor do saldo não pode ser negativo"],
]);



dataset('saques_validos',[
    'saque parcial' => [100,500,400],
    'saque de 200 reais' => [200,600,400],
    'saque de todo o saldo' => [500,500,0],
    'saque de 50 reais' => [50,100,50],

]);


test("Deve rejeitar operações bancárias inválidas", function($valor,$saldo,$mensagem){

    expect(fn() => sacar($valor,$saldo))->toThrow(InvalidArgumentException::class, $mensagem);

})->with('saques_invalidos');

test("Deve aceitar operações bancárias com valores válidos",function($valor,$saldo,$resultado){

    expect(sacar($valor,$saldo))->toBe($resultado);

})->with('saques_validos');