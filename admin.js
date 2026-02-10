// Troca de abas
const buttons = document.querySelectorAll(".tab-btn");
const contents = document.querySelectorAll(".tab-content");

buttons.forEach(btn => {
  btn.addEventListener("click", () => {
    buttons.forEach(b => b.classList.remove("active"));
    contents.forEach(c => c.classList.remove("active"));

    btn.classList.add("active");
    document.getElementById(btn.dataset.tab).classList.add("active");
  });
});

// Dados de exemplo
const colaboradores = [
  { id: 1, nome: "João Silva", email: "joao@email.com", cpf: "000.000.000-00", nascimento: "1990-01-01", telefone: "11999999999", endereco: "Rua A, 123", cargo: "Marceneiro", senha: "123456" },
  { id: 2, nome: "Maria Souza", email: "maria@email.com", cpf: "111.111.111-11", nascimento: "1985-07-20", telefone: "11988888888", endereco: "Rua B, 456", cargo: "Designer", senha: "abcdef" }
];

// Renderizar tabela de colaboradores
function renderColaboradores() {
  const tbody = document.querySelector("#colaboradores-table tbody");
  tbody.innerHTML = "";
  colaboradores.forEach(colab => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${colab.id}</td>
      <td>${colab.nome}</td>
      <td>${colab.email}</td>
      <td>${colab.cpf}</td>
      <td>${colab.nascimento}</td>
      <td>${colab.telefone}</td>
      <td>${colab.endereco}</td>
      <td>${colab.cargo}</td>
      <td><button onclick="alterarSenha(${colab.id})">Alterar</button></td>
      <td><button onclick="excluirColaborador(${colab.id})">Excluir</button></td>
    `;
    tbody.appendChild(tr);
  });
}

// Alterar senha
function alterarSenha(id) {
  const novaSenha = prompt("Digite a nova senha do colaborador:");
  if (novaSenha) {
    const colab = colaboradores.find(c => c.id === id);
    colab.senha = novaSenha;
    alert(`Senha do ${colab.nome} alterada com sucesso!`);
  }
}

// Excluir colaborador
function excluirColaborador(id) {
  if (confirm("Tem certeza que deseja excluir este colaborador?")) {
    const index = colaboradores.findIndex(c => c.id === id);
    if (index !== -1) {
      colaboradores.splice(index, 1);
      renderColaboradores();
      alert("Colaborador excluído com sucesso!");
    }
  }
}

// Formulário de adicionar colaborador
const form = document.getElementById("colaborador-form");
form.addEventListener("submit", (e) => {
  e.preventDefault();

  const novoColaborador = {
    id: colaboradores.length ? colaboradores[colaboradores.length - 1].id + 1 : 1,
    nome: document.getElementById("nome").value,
    email: document.getElementById("email").value,
    cpf: document.getElementById("cpf").value,
    nascimento: document.getElementById("nascimento").value,
    telefone: document.getElementById("telefone").value,
    endereco: document.getElementById("endereco").value,
    cargo: document.getElementById("cargo").value,
    senha: document.getElementById("senha").value
  };

  colaboradores.push(novoColaborador);
  renderColaboradores();
  form.reset();

  // Volta para aba de colaboradores
  document.querySelector("[data-tab='colaboradores']").click();
});


const btnAdicionar = document.getElementById('btnAdicionarConta');
const formConta = document.getElementById('formConta');
const salvarConta = document.getElementById('salvarConta');
const tabelaContas = document.getElementById('tabelaContas').getElementsByTagName('tbody')[0];
const totalMes = document.getElementById('totalMes');
const filtroMes = document.getElementById('filtroMes');

let contas = [];

// Mostrar/ocultar formulário
btnAdicionar.addEventListener('click', () => {
  formConta.style.display = formConta.style.display === 'none' ? 'block' : 'none';
});

// Salvar conta
salvarConta.addEventListener('click', () => {
  const descricao = document.getElementById('descricao').value;
  const valor = parseFloat(document.getElementById('valor').value);
  const vencimento = document.getElementById('vencimento').value;

  if(!descricao || !valor || !vencimento) {
    alert('Preencha todos os campos!');
    return;
  }

  contas.push({ descricao, valor, vencimento });
  document.getElementById('descricao').value = '';
  document.getElementById('valor').value = '';
  document.getElementById('vencimento').value = '';

  formConta.style.display = 'none';
  renderizarTabela();
});

// Renderizar tabela e calcular total
function renderizarTabela() {
  tabelaContas.innerHTML = '';
  let total = 0;

  const mesFiltro = filtroMes.value;

  contas.forEach(conta => {
    const dataVenc = new Date(conta.vencimento);
    const hoje = new Date();
    const diffDias = (dataVenc - hoje) / (1000 * 60 * 60 * 24);

    // Filtrar por mês
    if(mesFiltro) {
      const [ano, mes] = mesFiltro.split('-');
      if(dataVenc.getFullYear() != ano || (dataVenc.getMonth() + 1) != mes) return;
    }

    const row = tabelaContas.insertRow();
    row.insertCell(0).innerText = conta.descricao;
    row.insertCell(1).innerText = conta.valor.toFixed(2);
    row.insertCell(2).innerText = conta.vencimento;

    // Marcar em vermelho se estiver para vencer em até 5 dias
    if(diffDias <= 5 && diffDias >= 0) {
      row.classList.add('vencendo');
    }

    total += conta.valor;
  });

  totalMes.innerText = total.toFixed(2);
}

// Filtrar por mês
filtroMes.addEventListener('change', renderizarTabela);


// Inicializa tabela
renderColaboradores();



function toggleDetalhes(id) {
  const linha = document.getElementById('detalhes-' + id);
  if (!linha) return;

  linha.style.display =
    linha.style.display === 'table-row' ? 'none' : 'table-row';
}
