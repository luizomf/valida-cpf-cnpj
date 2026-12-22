valida-cpf-cnpj
===============

Classe para validação de CPF e CNPJ em PHP.

Exemplo para formatação de CPF ou CNPJ

```php
<?php
// Inclui a classe
include('class/class-valida-cpf-cnpj.php');

// Cria um objeto sobre a classe
$cpf_cnpj = new ValidaCPFCNPJ('71569042000196');

// Opção de CPF ou CNPJ formatado no padrão
$formatado = $cpf_cnpj->formata();

// Verifica se o CPF ou CNPJ é válido
if ( $formatado ) {
	echo $formatado; // 71.569.042/0001-96
} else {
	echo 'CPF ou CNPJ Inválido';
}
?>
```

O trecho acima formata e valida o CPF ou CNPJ automaticamente. 
Se o CPF/CNPJ for falso, retorna false, caso contrário, retorna
valor formatado.

Exemplo para apenas validação de CPF/CNPJ

```php
<?php
// Cria um objeto sobre a classe
$cpf_cnpj = new ValidaCPFCNPJ('675.401.298-67');

// Verifica se o CPF ou CNPJ é válido
if ( $cpf_cnpj->valida() ) {
	echo 'CPF ou CNPJ válido'; // Retornará este valor
} else {
	echo 'CPF ou CNPJ Inválido';
}
?>
```

## CNPJ alfanumérico

Desde julho de 2026, novos CNPJs podem ter letras nas 12 primeiras posições. A
classe valida e formata os dois formatos, sem mudar nada no seu código:

```php
<?php
$cpf_cnpj = new ValidaCPFCNPJ('12ABC34501DE35');

echo $cpf_cnpj->formata(); // 12.ABC.345/01DE-35
?>
```

Letras minúsculas são aceitas e viram maiúsculas. O cálculo segue a
[Receita Federal](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/perguntas-e-respostas/cnpj/cnpj-alfanumerico.pdf)
(pergunta 14).

Se o seu sistema guarda o CNPJ em um campo numérico ou remove as letras antes
de chamar a classe, isso também precisa mudar.

## Testes

```sh
php tests/testes.php
```

Simples assim!


