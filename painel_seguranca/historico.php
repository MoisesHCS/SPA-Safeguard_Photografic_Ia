<?php
/**
 * historico.php
 * Retorna registros de detecção com suporte a filtros, paginação e busca.
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Access-Control-Allow-Origin: *');

require_once 'conexao.php';

$pagina      = max(1, (int)($_GET['pagina']      ?? 1));
$por_pagina  = max(1, min(50, (int)($_GET['por_pagina'] ?? 12)));
$funcionario = $_GET['funcionario'] ?? '';
$data_ini    = $_GET['data_ini']    ?? '';
$data_fim    = $_GET['data_fim']    ?? '';
$offset      = ($pagina - 1) * $por_pagina;

// Monta WHERE dinâmico
$where  = ['1=1'];
$params = [];

if ($funcionario !== '') {
    $where[]  = 'd.id_funcionario = ?';
    $params[] = (int)$funcionario;
}
if ($data_ini !== '') {
    $where[]  = 'DATE(d.datahora_deteccao) >= ?';
    $params[] = $data_ini;
}
if ($data_fim !== '') {
    $where[]  = 'DATE(d.datahora_deteccao) <= ?';
    $params[] = $data_fim;
}

$whereStr = implode(' AND ', $where);

try {
    // Total para paginação
    $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM deteccao d WHERE $whereStr");
    $stmtCount->execute($params);
    $total = (int)$stmtCount->fetchColumn();

    // Registros da página
    $sql = "
        SELECT
            d.id_deteccao,
            d.datahora_deteccao,
            d.imagepath_deteccao,
            f.id_funcionario,
            f.nome_funcionario,
            f.cargo_funcionario,
            s.nome_setor,
            GROUP_CONCAT(
                CONCAT(e.nome_epi, ':', ed.detectado_epi)
                ORDER BY e.id_epi SEPARATOR ','
            ) AS epis_status
        FROM deteccao d
        LEFT JOIN funcionario f  ON d.id_funcionario   = f.id_funcionario
        LEFT JOIN setor s        ON f.id_setor          = s.id_setor
        LEFT JOIN epi_deteccao ed ON d.id_deteccao      = ed.id_deteccao
        LEFT JOIN epi e          ON ed.id_epi            = e.id_epi
        WHERE $whereStr
        GROUP BY d.id_deteccao
        ORDER BY d.id_deteccao DESC
        LIMIT ? OFFSET ?
    ";

    $stmtData = $pdo->prepare($sql);
    $stmtData->execute(array_merge($params, [$por_pagina, $offset]));
    $linhas = $stmtData->fetchAll();

    $registros = [];
    foreach ($linhas as $l) {
        // Monta lista de EPIs com status
        $epis = [];
        if ($l['epis_status']) {
            foreach (explode(',', $l['epis_status']) as $par) {
                [$nome, $det] = explode(':', $par);
                $epis[] = ['nome' => $nome, 'detectado' => (bool)(int)$det];
            }
        }

        $registros[] = [
            'id'          => (int)$l['id_deteccao'],
            'datahora'    => $l['datahora_deteccao'],
            'data'        => date('d/m/Y', strtotime($l['datahora_deteccao'])),
            'hora'        => date('H:i:s',  strtotime($l['datahora_deteccao'])),
            'imagem'      => $l['imagepath_deteccao'] ?? '',
            'funcionario' => $l['nome_funcionario']   ?? 'Desconhecido',
            'cargo'       => $l['cargo_funcionario']  ?? '—',
            'setor'       => $l['nome_setor']         ?? '—',
            'epis'        => $epis,
        ];
    }

    echo json_encode([
        'total'      => $total,
        'pagina'     => $pagina,
        'por_pagina' => $por_pagina,
        'paginas'    => (int)ceil($total / $por_pagina),
        'registros'  => $registros,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['erro' => true, 'mensagem' => 'Erro ao consultar banco.']);
}
