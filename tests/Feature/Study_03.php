<?php

beforeEach(function(){
    
    $this->saldo = 600;
});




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





dataset('saques_validos',[
    'saque de 100 reais' => [100,500],
    'saque de 200 reais' => [200,400],
    'saque de 300 reais' => [300,300],
    'saque de todo o saldo' => [600,0],
]);



test("Deve aceitar operações bancárias com valores válidos",function($valor,$resultado){

    expect(sacar($valor,$this->saldo))->toBe($resultado);

})->with('saques_validos');




/*Situação	Recurso indicado

Preparar saldo inicial para cada teste__________________________	beforeEach()
Criar um cenário isolado para cada teste________________________	beforeEach()
Preparação compartilhada que só precisa acontecer uma vez________	beforeAll()
Evitar que um teste dependa do resultado de outro_______________	beforeEach() */