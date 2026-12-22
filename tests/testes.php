<?php
/**
 * Testes da classe ValidaCPFCNPJ, sem dependências:
 *
 *     php tests/testes.php
 */
error_reporting( E_ALL );

// Qualquer aviso do PHP também é uma falha
function aviso_vira_erro( $numero, $mensagem, $arquivo, $linha ) {
	throw new ErrorException( $mensagem, 0, $numero, $arquivo, $linha );
}
set_error_handler( 'aviso_vira_erro' );

ob_start();
require dirname( __FILE__ ) . '/../class/class-valida-cpf-cnpj.php';
ob_end_clean();

// Entrada => o que formata() deve retornar (false = inválido)
$casos = array(
	// Publicados pela Receita Federal (perguntas 14 e 23):
	// https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/perguntas-e-respostas/cnpj/cnpj-alfanumerico.pdf
	'12.ABC.345/01DE-35' => '12.ABC.345/01DE-35',
	'AA345678/000A-29'   => 'AA.345.678/000A-29',
	'12.345.678/000A-08' => '12.345.678/000A-08',
	'12.345.678/0001-95' => '12.345.678/0001-95',
	// O outro exemplo da pergunta 23 repete o "29" do vizinho. Pela regra da
	// pergunta 14, o dígito desse número é 86.
	'AA345678/0003-29'   => false,
	'AA345678/0003-86'   => 'AA.345.678/0003-86',

	// CNPJ alfanumérico: sem pontuação, minúsculo, com texto em volta
	'12ABC34501DE35'           => '12.ABC.345/01DE-35',
	'12abc34501de35'           => '12.ABC.345/01DE-35',
	' 12.ABC.345/01DE-35 '     => '12.ABC.345/01DE-35',
	'CNPJ: 12.ABC.345/01DE-35' => '12.ABC.345/01DE-35',

	// CNPJ alfanumérico inválido
	'12.ABC.345/01DE-36'  => false,
	'12.ABD.345/01DE-35'  => false,
	'12.ABC.345/01DE-3A'  => false,
	'12.ABC.345/01DE-3'   => false,
	'12.ABC.345/01DE-355' => false,
	// Sem as letras sobraria um CPF válido (675.401.298-67)
	'67.ABC.540/1298-67'  => false,

	// CNPJ numérico, como sempre foi
	'71569042000196'           => '71.569.042/0001-96',
	'71.569.042/0001-96'       => '71.569.042/0001-96',
	'71 569 042 0001 96'       => '71.569.042/0001-96',
	'CNPJ: 71.569.042/0001-96' => '71.569.042/0001-96',
	'71569042000197'           => false,

	// CPF, como sempre foi
	'67540129867'         => '675.401.298-67',
	'675.401.298-67'      => '675.401.298-67',
	'CPF: 675.401.298-67' => '675.401.298-67',
	'CPF 675.401.298-67'  => '675.401.298-67',
	'675.401.298-68'      => false,

	''    => false,
	'abc' => false,
);

$falhas = 0;

function confere( $descricao, $esperado, $obtido ) {
	global $falhas;

	if ( $esperado !== $obtido ) {
		$falhas++;
		echo 'FALHOU ', $descricao, ': esperado ', var_export( $esperado, true ),
			', obtido ', var_export( $obtido, true ), "\n";
	}
}

foreach ( $casos as $entrada => $esperado ) {
	$cpf_cnpj = new ValidaCPFCNPJ( $entrada );
	confere( "formata('$entrada')", $esperado, $cpf_cnpj->formata() );
	confere( "valida('$entrada')", $esperado !== false, $cpf_cnpj->valida() );
}

// Sequências continuam inválidas
foreach ( array( '00000000000', '11111111111', '00000000000000' ) as $sequencia ) {
	$cpf_cnpj = new ValidaCPFCNPJ( $sequencia );
	confere( "valida('$sequencia')", false, $cpf_cnpj->valida() );
}

// "0E" seguido de números é zero para o == do PHP, mas não é uma sequência
$cpf_cnpj = new ValidaCPFCNPJ( '0E.123.456/7890-49' );
confere( "valida('0E.123.456/7890-49')", true, $cpf_cnpj->valida() );

// Sem valor
$cpf_cnpj = new ValidaCPFCNPJ();
confere( 'valida() sem valor', false, $cpf_cnpj->valida() );

echo $falhas ? "$falhas falha(s)\n" : "OK\n";
exit( $falhas ? 1 : 0 );
