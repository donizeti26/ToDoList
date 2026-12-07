<?php

test('dois numeros devem ser somados corretamente', function () {
    $numero1 = 10;
    $numero2 = 5;

    $resultado = $numero1 + $numero2;
    expect($resultado)->toBe(15);
});


test('deve retonar verdadeiro quando a tarefa estiver concluída', function () {
    $realizada = true;

    $resultado = $realizada;

    expect($resultado)->toBeTrue();
});

test('deve retonar falso quando a tarefa não estiver concluída', function () {
    $realizada = false;

    $resultado = $realizada;

    expect($resultado)->toBeFalse();
});

test('deve retornar o título como texto', function () {

    // Preparação
    $titulo = "Estudar PHP";

    // Ação
    $resultado = $titulo;

    // Validação
    expect($resultado)->toBe("Estudar PHP")->and($resultado)->toBeString();
});

function validarTitulo($titulo)
{
    return is_string($titulo) && !empty(trim($titulo));
}


test('deve retornar verdadeiro quando o título estiver preenchido', function () {
    $titulo = "Estudar PHP";

    $result = validarTitulo($titulo);

    expect($result)->toBeTrue();
});



test('deve retornar falso quando o título estiver vazio', function () {
    $titulo = "";

    $result = validarTitulo($titulo);

    expect($result)->toBeFalse();
});




test('deve retornar falso quando o título possuir apenas espaços', function () {
    $titulo = "       ";

    $result = validarTitulo($titulo);

    expect($result)->toBeFalse();
});



test('deve retornar falso quando o título for nulo', function () {
    $titulo = null;

    $result = validarTitulo($titulo);

    expect($result)->toBeFalse();
});



test('deve retornar falso quando o título for numerico', function () {
    $titulo = 123;

    $result = validarTitulo($titulo);

    expect($result)->toBeFalse();
});

test('deve retornar falso quando o título for true', function () {
    $titulo = true;

    $result = validarTitulo($titulo);

    expect($result)->toBeFalse();
});



function calcularDesconto($valor){

    if(!is_int($valor)&& !is_float($valor)){
        throw new InvalidArgumentException("O valor precisa ser numérico.");
    }

    if($valor < 0){
        throw new InvalidArgumentException("O valor da compra não pode ser negativo.");
    }
    if($valor < 100){
        return $valor;
    }else if($valor >= 100 && $valor < 200){
        return $valor * 0.90;
    }else{
        return $valor * 0.80;
    }
}


test("Compras abaixo de R$ 100: sem desconto. ", function(){
    $compra = 99;

    $resultado = calcularDesconto($compra);
    expect(round($resultado, 2))->toEqual(99);
});
test("Compras a partir de R$ 100: 10% de desconto. ", function(){
    $compra = 199;

    $resultado = calcularDesconto($compra);
    expect(round($resultado, 2))->toEqual(179.10);
});
test("Compras a partir de R$ 200: 20% de desconto. ", function(){
    $compra = 201;

    $resultado = calcularDesconto($compra);
    expect(round($resultado, 2))->toEqual(160.80);
});

test("O que aconteceria com uma compra de exatamente R$ 200? ", function(){
    $compra = 200;

    $resultado = calcularDesconto($compra);
    expect(round($resultado, 2))->toEqual(160.00);
});

test("Náo deve permitir compas com valroes negativos", function(){
    $compra = -50;
    expect(fn()=> calcularDesconto($compra))->toThrow(InvalidArgumentException::class);
});

test("Náo deve aceitar valores em formato de texto",function(){
    $compra = "150";

    expect(fn() => calcularDesconto($compra))->toThrow(InvalidArgumentException::class);
});



test("Não deve aceitar valor nulo", function(){
    $compra = null;

    expect(fn()=>calcularDesconto($compra))->toThrow(InvalidArgumentException::class);
});

test("Não deve aceitar texto como valor de compra",function(){
    $compra = "abc";

    expect(fn()=>calcularDesconto($compra))->toThrow(InvalidArgumentException::class);
});