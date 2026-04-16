<?php

$alunos = [];


function cadastrar(&$alunos, $mat, $nome, $n1, $n2, $faltas) {
    $alunos[] = [
        "matricula" => $mat,
        "nome" => $nome,
        "nota1" => $n1,
        "nota2" => $n2,
        "faltas" => $faltas
    ];
}

function listar($alunos) {
    foreach ($alunos as $a) {
        echo "Mat: {$a['matricula']} | Nome: {$a['nome']} | Média: " . media($a) . " | Situação: " . situacao($a) . "\n";
    }
}

function buscar($alunos, $mat) {
    foreach ($alunos as $a) {
        if ($a['matricula'] == $mat) {
            return $a;
        }
    }
    return null;
}

function alterar(&$alunos, $mat, $novoNome) {
    foreach ($alunos as &$a) {
        if ($a['matricula'] == $mat) {
            $a['nome'] = $novoNome;
        }
    }
}

function excluir(&$alunos, $mat) {
    foreach ($alunos as $i => $a) {
        if ($a['matricula'] == $mat) {
            unset($alunos[$i]);
        }
    }
}

function media($a) {
    return ($a['nota1'] + $a['nota2']) / 2;
}

function situacao($a) {
    $media = media($a);
    $presenca = 100 - $a['faltas'];

    if ($media >= 7 && $presenca >= 75) {
        return "Aprovado";
    } else {
        return "Reprovado";
    }
}

function mediaGeral($alunos) {
    $soma = 0;
    foreach ($alunos as $a) {
        $soma += media($a);
    }
    return count($alunos) ? $soma / count($alunos) : 0;
}

function maiorMedia($alunos) {
    $maior = null;
    foreach ($alunos as $a) {
        if ($maior == null || media($a) > media($maior)) {
            $maior = $a;
        }
    }
    return $maior;
}

function menorMedia($alunos) {
    $menor = null;
    foreach ($alunos as $a) {
        if ($menor == null || media($a) < media($menor)) {
            $menor = $a;
        }
    }
    return $menor;
}

function aprovados($alunos) {
    foreach ($alunos as $a) {
        if (situacao($a) == "Aprovado") {
            echo $a['nome'] . "\n";
        }
    }
}

function reprovados($alunos) {
    foreach ($alunos as $a) {
        if (situacao($a) == "Reprovado") {
            echo $a['nome'] . "\n";
        }
    }
}

function total($alunos) {
    return count($alunos);
}

// -------- TESTES -------- //

cadastrar($alunos, 1, "João", 8, 7, 10);
cadastrar($alunos, 2, "Maria", 5, 6, 30);
cadastrar($alunos, 3, "Ana", 9, 9, 5);

echo "\n--- LISTA ---\n";
listar($alunos);

echo "\nMédia da turma: " . mediaGeral($alunos) . "\n";

echo "\nMaior média: " . maiorMedia($alunos)['nome'] . "\n";
echo "Menor média: " . menorMedia($alunos)['nome'] . "\n";

echo "\nAprovados:\n";
aprovados($alunos);

echo "\nReprovados:\n";
reprovados($alunos);

echo "\nTotal de alunos: " . total($alunos) . "\n";

?>