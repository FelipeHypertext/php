/*Rename the file to index*/

<?php
$usuarios = [
    [
        "id" => 0,
        "nome" => "Roberto",
        "sobrenome" => "Almeida",
        "ddd" => 55,
        "telefone" => 9123456789
    ],
    [
        "id" => 1,
        "nome" => "Carlos",
        "sobrenome" => "Sabino",
        "ddd" => 41,
        "telefone" => 91111111
    ],
    [
        "id" => 2,
        "nome" => "José",
        "sobrenome" => "Lock",
        "ddd" => 41,
        "telefone" => 222222222
    ]
];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Tabela de Usuários</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #ddd;
        }
    </style>
</head>

<body>
    <main>
    <h2 style="text-align:center;">Lista de Usuários</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Sobrenome</th>
            <th>Telefone</th>
        </tr>

        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?= $usuario["id"] ?></td>
                <td><?= $usuario["nome"] ?></td>
                <td><?= $usuario["sobrenome"] ?></td>
                <td>(<?= $usuario["ddd"] ?>) <?= $usuario["telefone"] ?></td>
            </tr>
        <?php endforeach; ?>

    </table>
    </main>
</body>

</html>