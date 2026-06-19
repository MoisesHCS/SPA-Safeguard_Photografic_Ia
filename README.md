# Sistema Inteligente de Fiscalização de EPI com Visão Computacional 🦾🦺

Este projeto consiste em um sistema de monitoramento em tempo real focado em Segurança do Trabalho. Utilizando Visão Computacional e Inteligência Artificial, o sistema identifica funcionários por ID e fiscaliza se eles estão utilizando os Equipamentos de Proteção Individual (EPIs) obrigatórios para o seu respectivo setor.

O motor do sistema roda localmente processando o feed de vídeo, realiza a inferência com **YOLOv8**, valida a persistência de infrações para evitar falsos positivos e se comunica diretamente com um banco de dados relacional que alimenta um painel web intuitivo (Dashboard).

---

## 🏗️ Arquitetura do Sistema

O projeto foi construído dividindo as responsabilidades de forma clara e profissional:

- **`python_ia/`**: O coração do sistema. Script responsável pela captura do frame da câmera, inferência com IA (YOLO), lógica antifalhas e persistência de dados.
- **`painel_seguranca/`**: O front-end e back-end web rodando sob o XAMPP (Apache/PHP). Exibe em tempo real o status do monitoramento, estatísticas e o histórico de infrações com imagens.
- **`sistema_epi_2.sql`**: Script de banco de dados estruturado (MariaDB/MySQL) que unifica o cadastro de funcionários, setores, requisitos de EPIs e o registro de ocorrências.

---

## 🛠️ Tecnologias Utilizadas

- **Inteligência Artificial:** YOLOv8 (Ultralytics)
- **Processamento de Imagem:** OpenCV (Python)
- **Back-end & IA:** Python 3.x, PHP 8.0 (PDO)
- **Banco de Dados:** MariaDB / MySQL
- **Front-end:** HTML5, CSS3, JavaScript
- **Servidor Web Local:** XAMPP (Apache)

---

## 💡 Recursos de Engenharia Implementados

1. **Consulta Dinâmica de Requisitos (Múltiplos JOINs):** O consulta o banco de dados dinamicamente para descobrir o setor do funcionário e quais itens são obrigatórios para ele.
2. **Mecanismo Antifalhas:** Para evitar que falsas detecções ou frames borrados gerem multas injustas, o sistema mantém contadores. Um alerta só é consolidado se o funcionário permanecer sem o EPI obrigatório por **3 segundos**.
3. **Mecanismo de Cooldown:** Assim que uma infração é gravada no banco e a foto é enviada ao servidor, o sistema entra em um estado de pausa de **5 minutos (300 segundos)** para aquele funcionário, poupando armazenamento do servidor e evitando dados idênticos.

---

## 🚀 Como Rodar o Projeto Localmente

### 1. Preparação do Banco de Dados
1. Abra o painel de controle do **XAMPP** e dê *Start* no **Apache** e no **MySQL**.
2. Acesse `http://localhost/phpmyadmin`.
3. Crie um novo banco de dados chamado `sistema_epi_2`.
4. Vá na aba **Importar**, selecione o arquivo `sistema_epi_2.sql` localizado na raiz do projeto e execute.

### 2. Configuração do Painel Web
1. Copie o conteúdo da pasta `painel_seguranca` para o diretório de servidor do seu XAMPP (geralmente `C:\xampp\htdocs\painel_seguranca`).
2. Garanta que a pasta `painel_seguranca/files/capturas/` exista (é nela que o Python salvará as fotos das infrações).

### 3. Execução do Motor de IA (Python)
1. Certifique-se de que o arquivo de pesos treinado (`best.pt`) está no caminho configurado no script.
2. Instale as dependências necessárias utilizando o terminal:
   ```bash
   pip install -r requirements.txt
