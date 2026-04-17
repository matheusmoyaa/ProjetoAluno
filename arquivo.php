<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');
 
if (!isset($_SESSION['alunos'])) {
    $_SESSION['alunos'] = array();
}
 
function calcularMedia($n1, $n2) {
    return ($n1 + $n2) / 2;
}
 
function calcularFrequencia($faltas) {
    $totalAulas = 100;
    return 100 - $faltas;
}
 
function situacao($media, $frequencia) {
    if ($media >= 7 && $frequencia >= 75) {
        return "Aprovado";
    } else {
        return "Reprovado";
    }
}
 
$mensagem = "";
$resultadoBusca = null;
 
if (isset($_POST['acao'])) {
 
    switch ($_POST['acao']) {
 
        case 'cadastrar':
            $mat = $_POST['matricula'];
            $nome = $_POST['nome'];
            $n1 = floatval($_POST['nota1']);
            $n2 = floatval($_POST['nota2']);
            $faltas = intval($_POST['faltas']);
 
            $_SESSION['alunos'][$mat] = array(
                'nome' => $nome,
                'nota1' => $n1,
                'nota2' => $n2,
                'faltas' => $faltas
            );
 
            $mensagem = "Aluno cadastrado!";
        break;
 
        case 'excluir':
            unset($_SESSION['alunos'][$_POST['matricula']]);
            $mensagem = "Aluno excluído!";
        break;
 
        case 'alterar':
            $mat = $_POST['matricula'];
            if (isset($_SESSION['alunos'][$mat])) {
                $_SESSION['alunos'][$mat]['nome'] = $_POST['nome'];
                $_SESSION['alunos'][$mat]['nota1'] = floatval($_POST['nota1']);
                $_SESSION['alunos'][$mat]['nota2'] = floatval($_POST['nota2']);
                $_SESSION['alunos'][$mat]['faltas'] = intval($_POST['faltas']);
                $mensagem = "Aluno alterado!";
            }
        break;
 
        case 'buscar':
            $mat = $_POST['matricula'];
            if (isset($_SESSION['alunos'][$mat])) {
                $resultadoBusca = array(
                    'matricula' => $mat,
                    'dados' => $_SESSION['alunos'][$mat]
                );
            } else {
                $resultadoBusca = false;
            }
        break;
    }
}
 
function mediaTurma() {
    if (empty($_SESSION['alunos'])) return 0;
 
    $soma = 0;
    foreach ($_SESSION['alunos'] as $a) {
        $soma += calcularMedia($a['nota1'], $a['nota2']);
    }
 
    return $soma / count($_SESSION['alunos']);
}
 
function maiorMedia() {
    $maior = null;
    foreach ($_SESSION['alunos'] as $mat => $a) {
        $m = calcularMedia($a['nota1'], $a['nota2']);
        if ($maior === null || $m > $maior['media']) {
            $maior = array('matricula'=>$mat, 'media'=>$m);
        }
    }
    return $maior;
}
 
function menorMedia() {
    $menor = null;
    foreach ($_SESSION['alunos'] as $mat => $a) {
        $m = calcularMedia($a['nota1'], $a['nota2']);
        if ($menor === null || $m < $menor['media']) {
            $menor = array('matricula'=>$mat, 'media'=>$m);
        }
    }
    return $menor;
}
 
?>
 
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Gerenciamento de Alunos</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
 
<h1>Gerenciamento de Alunos</h1>
 
<p><?php echo $mensagem; ?></p>
 
<h2>Cadastrar</h2>
<form method="post">
<input type="hidden" name="acao" value="cadastrar">
    Matrícula: <input name="matricula"><br>
    Nome: <input name="nome"><br>
    Nota 1: <input name="nota1"><br>
    Nota 2: <input name="nota2"><br>
    Faltas: <input name="faltas"><br>
<button>Cadastrar</button>
</form>
 
<h2>Alterar</h2>
<form method="post">
<input type="hidden" name="acao" value="alterar">
    Matrícula do aluno: <input name="matricula"><br>
    Novo nome: <input name="nome"><br>
    Nova nota 1: <input name="nota1"><br>
    Nova nota 2: <input name="nota2"><br>
    Novas faltas: <input name="faltas"><br>
<button>Alterar</button>
</form>
 
<h2>Buscar</h2>
<form method="post">
<input type="hidden" name="acao" value="buscar">
    Matrícula: <input name="matricula"><br>
<button>Buscar</button>
</form>
 
<?php if ($resultadoBusca !== null): ?>
<?php if ($resultadoBusca === false): ?>
<p>Aluno não encontrado.</p>
<?php else: ?>
<?php $a = $resultadoBusca['dados']; $media = calcularMedia($a['nota1'], $a['nota2']); $freq = calcularFrequencia($a['faltas']); $sit = situacao($media, $freq); ?>
<div>
<h3>Resultado da busca</h3>
<p>Matrícula: <?php echo $resultadoBusca['matricula']; ?></p>
<p>Nome: <?php echo $a['nome']; ?></p>
<p>Média individual: <?php echo number_format($media, 2); ?></p>
<p>Frequência: <?php echo $freq; ?>%</p>
<p>Situação: <?php echo $sit; ?></p>
</div>
<?php endif; ?>
<?php endif; ?>
 
<h2>Lista</h2>
<table border="1">
<tr>
<th>Matrícula</th><th>Nome</th><th>Média</th><th>Frequência</th><th>Situação</th><th>Ações</th>
</tr>
 
<?php foreach($_SESSION['alunos'] as $mat => $a):
    $media = calcularMedia($a['nota1'], $a['nota2']);
    $freq = calcularFrequencia($a['faltas']);
    $sit = situacao($media, $freq);
?>
<tr>
<td><?php echo $mat ?></td>
<td><?php echo $a['nome'] ?></td>
<td><?php echo number_format($media,2) ?></td>
<td><?php echo $freq ?>%</td>
<td><?php echo $sit ?></td>
<td>
<form method="post" style="display:inline">
<input type="hidden" name="acao" value="excluir">
<input type="hidden" name="matricula" value="<?php echo $mat ?>">
<button>Excluir</button>
</form>
</td>
</tr>
<?php endforeach; ?>
 
</table>
 
<h2>Relatórios</h2>
 
<p>Média da turma: <?php echo number_format(mediaTurma(),2) ?></p>
 
<?php
$maior = maiorMedia();
$menor = menorMedia();
?>
 
<p>Maior média: <?php echo isset($maior['media']) ? $maior['media'] : '-' ?></p>
<p>Menor média: <?php echo isset($menor['media']) ? $menor['media'] : '-' ?></p>
 
<p>Total de alunos: <?php echo count($_SESSION['alunos']) ?></p>
 
<h3>Aprovados</h3>
<?php
foreach($_SESSION['alunos'] as $mat => $a){
    $m = calcularMedia($a['nota1'],$a['nota2']);
    $f = calcularFrequencia($a['faltas']);
    if(situacao($m,$f)=="Aprovado"){
        echo $a['nome']."<br>";
    }
}
?>
 
<h3>Reprovados</h3>
<?php
foreach($_SESSION['alunos'] as $mat => $a){
    $m = calcularMedia($a['nota1'],$a['nota2']);
    $f = calcularFrequencia($a['faltas']);
    if(situacao($m,$f)=="Reprovado"){
        echo $a['nome']."<br>";
    }
}
?>
 
</body>
</html>