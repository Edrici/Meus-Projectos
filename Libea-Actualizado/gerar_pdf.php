<?php
require_once './autoload.php';
require_once './vendor/autoload.php';

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: ./cursos.php");
    exit;
}

$curso = new Curso($id);

use Dompdf\Dompdf;
use Dompdf\Options;

// Configurações para melhor qualidade de renderização
$options = new Options();
$options->set('defaultFont', 'Arial');

$options->setIsRemoteEnabled(true);

$dompdf = new Dompdf($options);

// HTML para o PDF
$html = "
<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        header {
            text-align: center;
            margin-bottom: 20px;
        }
        header img {
            width: 150px;
        }
        header h2 {
            margin: 5px 0;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 2px solid #007bff;
            display: inline-block;
            padding-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<header>
    <img src='https://via.placeholder.com/150' alt='Logo'>
    <h2>Grelha Curricular - {$curso->nome}</h2>
</header>

<div class='section'>
    <div class='section-title'>Grelha Curricular</div>
    <table>
        <thead>
            <tr>
                <th>Classe</th>
                <th>Disciplina</th>
                <th>Carga Horária</th>
            </tr>
        </thead>
        <tbody>
";

foreach ($curso->grelha_curricular as $classe => $disciplinas) {
    foreach ($disciplinas as $disciplina) {
        $html .= "
            <tr>
                <td>{$classe}</td>
                <td>{$disciplina['nome']}</td>
                <td>{$disciplina['carga_horaria']} horas</td>
            </tr>
        ";
    }
}

$html .= "
        </tbody>
    </table>
</div>

<footer>
    Gerado automaticamente pelo sistema - " . date('d/m/Y H:i') . "
</footer>

</body>
</html>
";

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("Grelha_Curricular_{$curso->nome}.pdf");
?>
