<?php
/**
 * stats.php
 * Retorna estatísticas agregadas para o dashboard.
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Access-Control-Allow-Origin: *');

require_once 'conexao.php';

try {
    // Totais gerais
    $totais = $pdo->query("
        SELECT COUNT(*) AS total_deteccoes FROM deteccao
    ")->fetch();

    // Infrações por funcionário
    $porFuncionario = $pdo->query("
        SELECT f.nome_funcionario, f.cargo_funcionario, COUNT(d.id_deteccao) AS total
        FROM deteccao d
        JOIN funcionario f ON d.id_funcionario = f.id_funcionario
        GROUP BY f.id_funcionario
        ORDER BY total DESC
    ")->fetchAll();

    // Infrações por dia (últimos 14 dias)
    $porDia = $pdo->query("
        SELECT DATE(datahora_deteccao) AS dia, COUNT(*) AS total
        FROM deteccao
        WHERE datahora_deteccao >= DATE_SUB(NOW(), INTERVAL 14 DAY)
        GROUP BY dia
        ORDER BY dia ASC
    ")->fetchAll();

    // EPI mais descumprido
    $epiDescumprido = $pdo->query("
        SELECT e.nome_epi, e.descricao_epi, COUNT(*) AS total_ausencias
        FROM epi_deteccao ed
        JOIN epi e ON ed.id_epi = e.id_epi
        WHERE ed.detectado_epi = 0
        GROUP BY e.id_epi
        ORDER BY total_ausencias DESC
    ")->fetchAll();

    // Infrações por hora do dia (para heatmap)
    $porHora = $pdo->query("
        SELECT HOUR(datahora_deteccao) AS hora, COUNT(*) AS total
        FROM deteccao
        GROUP BY hora
        ORDER BY hora ASC
    ")->fetchAll();

    // Última semana vs semana anterior
    $comparativo = $pdo->query("
        SELECT
            SUM(CASE WHEN datahora_deteccao >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 ELSE 0 END) AS semana_atual,
            SUM(CASE WHEN datahora_deteccao >= DATE_SUB(NOW(), INTERVAL 14 DAY)
                      AND datahora_deteccao  <  DATE_SUB(NOW(), INTERVAL 7 DAY)  THEN 1 ELSE 0 END) AS semana_anterior
        FROM deteccao
    ")->fetch();

    // Lista de funcionários (para filtros)
    $funcionarios = $pdo->query("
        SELECT id_funcionario, nome_funcionario, cargo_funcionario FROM funcionario ORDER BY nome_funcionario
    ")->fetchAll();

    echo json_encode([
        'total_deteccoes'  => (int)$totais['total_deteccoes'],
        'por_funcionario'  => $porFuncionario,
        'por_dia'          => $porDia,
        'epi_descumprido'  => $epiDescumprido,
        'por_hora'         => $porHora,
        'semana_atual'     => (int)$comparativo['semana_atual'],
        'semana_anterior'  => (int)$comparativo['semana_anterior'],
        'funcionarios'     => $funcionarios,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['erro' => true, 'mensagem' => 'Erro ao calcular estatísticas.']);
}
