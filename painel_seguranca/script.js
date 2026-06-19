/* ================================================
   Monitor EPI — script.js
   CORRIGIDO:
    - Exibe nome real do funcionário (não apenas ID)
    - Histórico carregado do servidor ao iniciar (persiste recarregamentos)
    - STATUS EPI atualizado dinamicamente no painel
   ================================================ */

const INTERVALO_MS = 3000;

let contadorAlertas = 0;
let historicoLocal  = [];
let ultimoIdVisto   = null;
let tentativasFalha = 0;

/* ---- Relógio ao vivo no topo ---- */
function atualizarRelogio() {
  const agora = new Date();
  const h = String(agora.getHours()).padStart(2, '0');
  const m = String(agora.getMinutes()).padStart(2, '0');
  const s = String(agora.getSeconds()).padStart(2, '0');
  const el = document.getElementById('relogioTopo');
  if (el) el.textContent = `${h}:${m}:${s}`;
}
setInterval(atualizarRelogio, 1000);
atualizarRelogio();

/* ---- Status de conexão ---- */
function setStatus(tipo, texto) {
  const dot   = document.getElementById('statusDot');
  const label = document.getElementById('statusLabel');
  if (!dot || !label) return;
  dot.className = `status-dot ${tipo}`;
  label.textContent = texto;
}

/* ---- Atualiza painel principal com dados do último alerta ---- */
function aplicarAlerta(dados) {
  const temImagem = dados.imagem && dados.imagem.trim() !== '';

  /* imagem */
  const img     = document.getElementById('imagem');
  const overlay = document.getElementById('cameraOverlay');
  if (temImagem) {
    img.src = dados.imagem;
    img.classList.remove('hidden');
    overlay.classList.add('hidden');
  } else {
    img.src = '';
    img.classList.add('hidden');
    overlay.classList.remove('hidden');
  }

  /* data e hora */
  document.getElementById('alertData').textContent = dados.data || '--/--/----';
  document.getElementById('alertHora').textContent = dados.hora || '--:--:--';

  /* CORRIGIDO: exibe nome real do funcionário */
  document.getElementById('alertFuncionario').textContent =
    dados.funcionario && dados.funcionario.trim() !== '' ? dados.funcionario : '—';

  /* CORRIGIDO: atualiza STATUS EPI dinamicamente */
  const statusEl = document.getElementById('alertStatusEpi');
  if (statusEl) {
    if (dados.status === 'sem_epi') {
      statusEl.textContent = 'SEM EPI';
      statusEl.className = 'meta-value danger';
    } else if (dados.status === 'com_epi') {
      statusEl.textContent = 'COM EPI';
      statusEl.className = 'meta-value safe';
    } else {
      statusEl.textContent = '—';
      statusEl.className = 'meta-value';
    }
  }

  /* id de alerta */
  if (dados.id) {
    document.getElementById('alertId').textContent = `#${dados.id}`;
  }
}

/* ---- Registra novo evento no histórico ---- */
function registrarHistorico(dados, isNovo) {
  if (!isNovo) return;

  adicionarAoHistorico({
    hora: dados.hora || '--:--',
    funcionario: dados.funcionario || 'Desconhecido',
    tipo: 'danger',
  });

  contadorAlertas++;
  document.getElementById('totalAlertas').textContent = contadorAlertas;
}

/* ---- Adiciona entrada ao array e re-renderiza ---- */
function adicionarAoHistorico(entrada) {
  historicoLocal.unshift(entrada);
  if (historicoLocal.length > 20) historicoLocal.pop();
  renderizarHistorico();
}

/* ---- Renderiza lista de histórico ---- */
function renderizarHistorico() {
  const lista = document.getElementById('historicoLista');
  if (!lista) return;

  if (historicoLocal.length === 0) {
    lista.innerHTML = '<li class="history-empty">Nenhum registro ainda.</li>';
    return;
  }

  lista.innerHTML = historicoLocal.map(item => `
    <li class="history-item">
      <span class="history-dot ${item.tipo}"></span>
      <div class="history-info">
        <div class="history-hora">${item.hora}</div>
        <div class="history-desc">SEM EPI — ${item.funcionario}</div>
      </div>
    </li>
  `).join('');
}

/* ---- CORRIGIDO: Carrega histórico do servidor ao iniciar ---- */
async function carregarHistoricoInicial() {
  try {
    const resposta = await fetch('ultimo_alerta.php?modo=historico');
    if (!resposta.ok) return;

    const registros = await resposta.json();
    if (!Array.isArray(registros) || registros.length === 0) return;

    // Popula o histórico local com os dados do servidor
    historicoLocal = registros.map(r => ({
      hora: r.hora || '--:--',
      funcionario: r.funcionario || 'Desconhecido',
      tipo: 'danger',
    }));

    contadorAlertas = registros.length;
    document.getElementById('totalAlertas').textContent = contadorAlertas;

    // Marca o ID mais recente como "já visto" para não duplicar no histórico
    if (registros[0] && registros[0].id) {
      ultimoIdVisto = registros[0].id;
    }

    renderizarHistorico();
  } catch (e) {
    console.warn('[Monitor EPI] Não foi possível carregar histórico inicial:', e.message);
  }
}

/* ---- Busca o último alerta no servidor ---- */
async function buscarAlerta() {
  try {
    const resposta = await fetch('ultimo_alerta.php');
    if (!resposta.ok) throw new Error(`HTTP ${resposta.status}`);

    const dados = await resposta.json();

    tentativasFalha = 0;
    setStatus('online', 'Sistema operacional');

    const isNovo = dados.id && dados.id !== ultimoIdVisto;
    ultimoIdVisto = dados.id;

    aplicarAlerta(dados);
    registrarHistorico(dados, isNovo);

  } catch (erro) {
    tentativasFalha++;
    console.warn('[Monitor EPI] Falha ao buscar alerta:', erro.message);

    if (tentativasFalha >= 2) {
      setStatus('offline', 'Sem conexão com servidor');
    }
  }
}

/* ---- Inicialização ---- */
carregarHistoricoInicial().then(() => {
  buscarAlerta();
  setInterval(buscarAlerta, INTERVALO_MS);
});

renderizarHistorico();
