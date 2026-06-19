import cv2
import mysql.connector
from ultralytics import YOLO
import time
import sys
import os

# 1. CONFIGURAÇÕES DO BANCO E CAMINHOS
DB_CONFIG = {
    'host': 'localhost',
    'user': 'root',
    'password': '',
    'database': 'sistema_epi_2'
}


PASTA_WEB = r"C:\xampp\htdocs\painel_seguranca\files\capturas"


def buscar_dados_completos(id_func):
    try:
        conexao = mysql.connector.connect(**DB_CONFIG)
        cursor = conexao.cursor(dictionary=True)
        query = """
            SELECT f.nome_funcionario, s.nome_setor, e.nome_epi, e.id_epi
            FROM funcionario f
            JOIN setor s ON f.id_setor = s.id_setor
            JOIN requisitos_setor rs ON s.id_requisitos_setor = rs.id_requisitos_setor
            JOIN itens_requisito ir ON rs.id_requisitos_setor = ir.id_requisitos_setor
            JOIN epi e ON ir.id_epi = e.id_epi
            WHERE f.id_funcionario = %s
        """
        cursor.execute(query, (id_func,))
        res = cursor.fetchall()
        if not res:
            return None
        return {
            'nome': res[0]['nome_funcionario'],
            'setor': res[0]['nome_setor'],
            'epis_obrigatorios': {r['nome_epi']: r['id_epi'] for r in res}
        }
    finally:
        if 'conexao' in locals() and conexao.is_connected():
            cursor.close()
            conexao.close()


def registrar_alerta(id_func, dicionario_status_epis):
    try:
        if not os.path.exists(PASTA_WEB):
            os.makedirs(PASTA_WEB)

        conexao = mysql.connector.connect(**DB_CONFIG)
        cursor = conexao.cursor()

        nome_arquivo = f"infracao_{id_func}_{int(time.time())}.jpg"

        caminho_fisico = os.path.join(PASTA_WEB, nome_arquivo)

        caminho_banco = f"files/capturas/{nome_arquivo}"

        cursor.execute(
            "INSERT INTO deteccao (imagepath_deteccao, id_funcionario) VALUES (%s, %s)",
            (caminho_banco, id_func)
        )
        id_detec = cursor.lastrowid

        for id_epi, status in dicionario_status_epis.items():
            cursor.execute(
                "INSERT INTO epi_deteccao (detectado_epi, id_deteccao, id_epi) VALUES (%s, %s, %s)",
                (status, id_detec, id_epi)
            )

        conexao.commit()
        return caminho_fisico
    except Exception as e:
        print(f"Erro ao salvar: {e}")
        return None
    finally:
        if 'conexao' in locals() and conexao.is_connected():
            cursor.close()
            conexao.close()


def main():
    while True:
        try:
            id_func = int(input("Digite o ID do Funcionário: "))
            break
        except ValueError:
            print("ID inválido. Digite apenas números.")

    dados = buscar_dados_completos(id_func)

    if not dados:
        print("Cadastro incompleto ou ID inexistente!")
        sys.exit()

    print(f"\nMonitorando: {dados['nome']} | Setor: {dados['setor']}")

    model = YOLO('runs/detect/train/weights/best.pt')
    cap = cv2.VideoCapture(0)

    contadores_ausencia = {nome: 0 for nome in dados['epis_obrigatorios'].keys()}
    limiar_confirmacao = 90   # ~3 segundos a 30 FPS
    cooldown_registro = 0     # Controla o intervalo entre registros

    while True:
        success, frame = cap.read()
        if not success:
            break

        results = model(frame, conf=0.6)
        vistos = [model.names[int(c)] for r in results for c in r.boxes.cls]

        tem_humano = any(h in vistos for h in ['person', 'human', 'pessoa'])

        tempo_atual = time.time()
        infracao_confirmada = False
        status_epis_agora = {}

        if tem_humano:
            vistos_lower = [v.lower() for v in vistos]

            for nome_epi, id_epi in dados['epis_obrigatorios'].items():
                epi_presente = nome_epi.lower() in vistos_lower

                if not epi_presente:
                    contadores_ausencia[nome_epi] += 1
                else:
                    contadores_ausencia[nome_epi] = 0

                if contadores_ausencia[nome_epi] >= limiar_confirmacao:
                    infracao_confirmada = True

                status_epis_agora[id_epi] = epi_presente

        if infracao_confirmada and tempo_atual > cooldown_registro:
            caminho_para_gravar = registrar_alerta(id_func, status_epis_agora)
            if caminho_para_gravar:
                cv2.imwrite(caminho_para_gravar, frame)
                print(f"ALERTA! Infração registrada no site e no banco.")
                cooldown_registro = tempo_atual + 300

        frame_vis = results[0].plot()
        if tempo_atual < cooldown_registro:
            cv2.putText(frame_vis, "SISTEMA EM PAUSA (5 MIN)", (20, 40),
                        cv2.FONT_HERSHEY_SIMPLEX, 0.7, (0, 165, 255), 2)

        cv2.imshow("Fiscal de EPI", frame_vis)

        # Sair com 'q' ou 'Q'
        tecla = cv2.waitKey(1) & 0xFF
        if tecla == ord('q') or tecla == ord('Q'):
            break

    cap.release()
    cv2.destroyAllWindows()


if __name__ == '__main__':
    main()
