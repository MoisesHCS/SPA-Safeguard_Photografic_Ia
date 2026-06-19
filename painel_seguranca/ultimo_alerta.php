<?php
/**
 * ultimo_alerta.php
 * CORRIGIDO:
 *  - JOIN com funcionario para retornar nome em vez de apenas o id
 *  - Endpoint aceita ?modo=historico para retornar múltiplos registros
 *  - Mantém compatibilidade com a chamada padrão (último alerta)
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Access-Control-Allow-Origin: *');

require_once 'conexao.php';

$modo = $_GET['modo'] ?? 'ultimo';

try {
    if ($modo === 'historico') {
        // Retorna os últimos 20 registros para popular o histórico ao recarregar
        $sql = "
            SELECT
                d.id_deteccao,
                d.imagepath_deteccao,
                d.datahora_deteccao,
                f.nome_funcionario,
                f.id_funcionario
            FROM deteccao d
            LEFT JOIN funcionario f ON d.id_funcionario = f.id_funcionario
            ORDER BY d.id_deteccao DESC
            LIMIT 20
        ";
        $stmt = $pdo->query($sql);
        $linhas = $stmt->fetchAll();

        $resultado = [];
        foreach ($linhas as $linha) {
            $resultado[] = [
                'id'          => (int) $linha['id_deteccao'],
                'imagem'      => $linha['imagepath_deteccao'] ?? '',
                'data'        => date('d/m/Y', strtotime($linha['datahora_deteccao'])),
                'hora'        => date('H:i:s',  strtotime($linha['datahora_deteccao'])),
                'funcionario' => $linha['nome_funcionario'] ?? 'Desconhecido', // CORRIGIDO: nome real
            ];
        }
        echo json_encode($resultado, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    } else {
        // Modo padrão: último alerta
        $sql = "
            SELECT
                d.id_deteccao,
                d.imagepath_deteccao,
                d.datahora_deteccao,
                f.nome_funcionario,
                f.id_funcionario
            FROM deteccao d
            LEFT JOIN funcionario f ON d.id_funcionario = f.id_funcionario
            ORDER BY d.id_deteccao DESC
            LIMIT 1
        ";
        $stmt = $pdo->query($sql);
        $linha = $stmt->fetch();

        if ($linha) {
            echo json_encode([
                'id'          => (int) $linha['id_deteccao'],
                'imagem'      => $linha['imagepath_deteccao'] ?? '',
                'data'        => date('d/m/Y', strtotime($linha['datahora_deteccao'])),
                'hora'        => date('H:i:s',  strtotime($linha['datahora_deteccao'])),
                'funcionario' => $linha['nome_funcionario'] ?? 'Desconhecido', // CORRIGIDO: nome real
                'status'      => 'sem_epi',
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            echo json_encode([
                'id'          => null,
                'imagem'      => '',
                'data'        => null,
                'hora'        => null,
                'funcionario' => '',
                'status'      => 'sem_dados',
            ], JSON_UNESCAPED_UNICODE);
        }
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'erro'     => true,
        'mensagem' => 'Erro ao consultar banco de dados.',
    ]);
}
