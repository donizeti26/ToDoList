<?php

function sacar($valor, $saldo){

if($saldo<0){
    throw new InvalidArgumentException("O saldo não pode ser negativo");
};
    if($valor<=0){
        throw new InvalidArgumentException("O valor não pode ser negativo");
    };

    if($valor>$saldo){
        throw new InvalidArgumentException("Saldo insulficiente");
        
    };

    return $saldo - $valor;
};

test("O valor do saque não pode ser negativo", function(){
    $valor = -500;
    $saldo = 600;

    expect(fn()=>sacar($valor, $saldo))->toThrow(InvalidArgumentException::class, "O valor não pode ser negativo");
});

test("Saldo insuficiente.", function(){
    $valor = 900;
    $saldo = 600;

    expect(fn()=>sacar($valor, $saldo))->toThrow(InvalidArgumentException::class,"Saldo insulficiente");
});

test("Saque com valores corretos", function(){
    $valor = 200;
    $saldo = 600;

    expect(sacar($valor, $saldo))->toBe(400);
});


test("Deve permitir sacar todo o saldo disponível", function(){
    $valor = 600;
    $saldo = 600;

    expect(sacar($valor, $saldo))->toBe(0);
});

test("Não deve permitir saque com valor zero", function(){
    $valor = 0;
    $saldo = 600;

    expect(fn()=>sacar($valor,$saldo))->toThrow(InvalidArgumentException::class,"O valor não pode ser negativo");
    });


test("Informando um valor incorreto para o saldo",function(){
    $valor = 200;
    $saldo = -600;

    expect(fn()=>sacar($valor,$saldo))->toThrow(InvalidArgumentException::class,"O saldo não pode ser negativo");
    });
