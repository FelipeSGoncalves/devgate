const modal_solicitacoes = document.getElementById('modal-solicitacoes')

function viewSolicitacao(usuario) {
  console.log('Abriu a modal')
  modal_solicitacoes.style = 'display: block;'

  updateModalContent(usuario)
}

function updateModalContent(usuario) {
  // Os botões de confirmar e negar respondem à solicitação que está aberta
  document.querySelectorAll('.solicitacao-id').forEach(input => {
    input.value = usuario.idUsuario
  })

  const nomeCompleto = document.querySelector('#nomeCompleto')
  nomeCompleto.textContent = usuario.nomeCompleto

  const nomeUsuario = document.querySelector('#nomeUsuario')
  nomeUsuario.textContent = usuario.nomeUsuario

  const cpf = document.querySelector('#cpf')
  cpf.textContent = usuario.cpf

  const telefone = document.querySelector('#telefone')
  telefone.textContent = usuario.telefone

  const nomeLogradouro = document.querySelector('#nomeLogradouro')
  nomeLogradouro.textContent = usuario.nomeLogradouro

  const numero = document.querySelector('#numero')
  numero.textContent = usuario.numero

  const bairro = document.querySelector('#bairro')
  bairro.textContent = usuario.bairro

  const cep = document.querySelector('#cep')
  cep.textContent = usuario.cep

  const cidade = document.querySelector('#cidade')
  cidade.textContent = usuario.cidade

  const pais = document.querySelector('#pais')
  pais.textContent = usuario.pais

  const email = document.querySelector('#email')
  email.textContent = usuario.email
}

function closeSolicitacao() {
  modal_solicitacoes.style = 'display: none;'
}
