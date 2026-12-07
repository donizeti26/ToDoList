<?php

function Cadastro_user($nome, $email){

    $nome = preg_replace('/\s+/', ' ', trim($nome));
    
    $totalstrings = mb_strlen($nome);

    if(empty(trim($nome))){
        throw new InvalidArgumentException("O campo de nome não pode ser vazio.");
    }else if($totalstrings < 3 || $totalstrings > 20){
        throw new InvalidArgumentException("O nome deve conter entre 3 e 20 caracteres.");
    }
    
    if(!preg_match('/^[\p{L}\s]+$/u', $nome)){
        throw new InvalidArgumentException("O nome deve conter apenas letras e espaços.");
    }
    if(empty(trim($email))){
        throw new InvalidArgumentException("O campo de email não pode ser vazio.");
    }

    
    if(filter_var($email,FILTER_VALIDATE_EMAIL) === false){
        throw new InvalidArgumentException("O email informado é inválido.");
    }

    return [
        'nome'=>$nome,
        'email' =>$email
    ];

};
dataset('dados_validos',[
'nome e email valido' => ['Maria','maria@gmail.com'],
'nome com acentuação e espaçamento e email valido' => ['João Silva','joao@silva.com'],
'Nome limite de 3 caracteres' =>['Mah','maria@gmail.com'],
'Nome limite de 20 caracteres' =>[str_repeat('a', 20),'maria@gmail.com'],
'Nome com espaçamento extra' =>['Mari      Silva', 'maria@gmail.com'],


]);


dataset('dados_invalidos',[
    'email vazio' => ['Maria', '  ', "O campo de email não pode ser vazio."],
    'nome vazio' => ['  ', 'maria@gmail',"O campo de nome não pode ser vazio."],
    'email invalido' => ['maria', 'maria',"O email informado é inválido."],
    'Sem arroba' => ['maria', 'maria.gmail.com',"O email informado é inválido."],
    'Sem dominio' => ['maria', 'maria@',"O email informado é inválido."],
    'Nome Muito curto' =>['Ma','maria@gmail.com',"O nome deve conter entre 3 e 20 caracteres."],
    'Nome Muito Longo' =>['Mariaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa','maria@gmail.com',"O nome deve conter entre 3 e 20 caracteres."],
    'Nome com números ao final' => ['maria1', 'maria1@gmail.com',"O nome deve conter apenas letras e espaços."],
    'Nome com números ao início' => ['1maria', '1maria@gmail.com',"O nome deve conter apenas letras e espaços."],
    'Nome com caracteres especiais' => ['maria!', 'maria!@gmail.com',"O nome deve conter apenas letras e espaços."],


]);


test("Validando cadastro de usuários com dados válidos",function($nome,$email){

    $usuario = Cadastro_user($nome, $email);

    expect($usuario['nome'])->toBe(trim($nome));
    expect($usuario['email'])->toBe(trim($email));
})->with('dados_validos');



test("Deve rejeitar cadastro com dados inválidos", function($nome, $email, $mensagem){

    expect(fn()=>Cadastro_user($nome,$email)) -> toThrow(InvalidArgumentException::class, $mensagem);
})->with('dados_invalidos');