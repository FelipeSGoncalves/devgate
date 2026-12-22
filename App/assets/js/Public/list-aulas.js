let url = BASE_URL + 'aula-assistida/index/'
let url_viewAula = BASE_URL + 'view-aula/viewAulaAJAX/'
let url_listAtividades =
  BASE_URL + 'list-atividades/listAtividadesAJAX/'
let url_files = BASE_URL + 'App/assets/data/atividades/'

function checkAula(idAula) {

  fetch(url + idAula)
    // .then(response => response.json())
    .then(data => console.log(data))
    .catch(error => console.log(error))

  const checkbox = document.querySelector(`input[data-id="${idAula}"]`);
  checkbox.classList.add('checked', 'custom-checkbox');
}

// Pegar os dados da aula
window.addEventListener('load', function () {
  const aula_padrao = document.getElementById('aula-padrao').getAttribute('data-id');
  getAula(aula_padrao);
  getAtividades(aula_padrao);
})

//verifica a aula que foi clicada
const aulas = document.querySelectorAll('#aula-side')
aulas.forEach(aula => {
  aula.addEventListener('click', function () {
    const idAula = this.getAttribute('data-id')

    //instancia o getAula
    getAula(idAula)

    //instancia o getAtividades
    getAtividades(idAula)
  })
})

//requisita os dados da aula clicada para o controller
function getAula(idAula) {
  fetch(url_viewAula + idAula)
    .then(response => response.json())
    .then(data => {
      console.log(data)
      updateContent(data)
    })
}

//atualiza o conteudo da aula no HTML
function updateContent(data) {
  const tituloAula = document.querySelector('.titulo-aula')
  const descAula = document.querySelector('.desc-aula')

  tituloAula.textContent = data[0].nomeAula
  // Texto rico (com formatação): o servidor já devolve limpo por sanitize_html()
  descAula.innerHTML = data[0].descricao
}

function getAtividades(idAula) {
  fetch(url_listAtividades + idAula)
    .then(response => response.json())
    .then(data => {
      console.log(data)
      updateContentAtiv(data)
    })
}

// cria um elemento com texto puro, sem interpretar HTML vindo do banco
function criarElemento(tag, texto, classe) {
  const elemento = document.createElement(tag)
  elemento.textContent = texto ?? ''
  if (classe) {
    elemento.className = classe
  }
  return elemento
}

// atualiza as atividades no HTML
function updateContentAtiv(data) {
  const atividadesContainer = document.querySelector('.atividades-container')

  atividadesContainer.innerHTML = ''

  data.forEach(atividade => {
    const ehVideo = atividade.tipoAtividade === 'videoAula'

    // Create a new div for each activity
    const atividadeDiv = document.createElement('div')
    atividadeDiv.classList.add('atividade', 'btn-atividade', ehVideo ? 'btn-atividade-video' : 'btn-atividade-pdf')
    atividadeDiv.setAttribute('id', atividade.idAtividade)

    atividadeDiv.addEventListener('click', function () {
      showModalAtividade(atividade)
    })

    const texto = criarElemento('div', '', 'atv-text-wrap')
    texto.append(criarElemento('h4', atividade.nomeAtividade), criarElemento('p', atividade.descricao))

    atividadeDiv.append(
      criarElemento('span', ehVideo ? ' play_circle ' : ' picture_as_pdf ', 'material-symbols-sharp'),
      texto
    )

    // Add the div to the container
    atividadesContainer.appendChild(atividadeDiv)
  })
}

function showModalAtividade(atividade) {
  // buscar os dados da atividade pelo id
  // exibir a modal
  const modal = document.querySelector('#modal')
  modal.style.display = 'block'

  // preencher o conteúdo da modal com os dados da atividade
  const modalTxt = document.querySelector('.modal-txt')
  modalTxt.replaceChildren(
    criarElemento('p', atividade.descricao, 'desc-atv'),
    criarElemento('h4', atividade.nomeAtividade, 'titulo-atv')
  )

  // adicionar o link ou iframe para a url, dependendo do tipo de atividade
  if (atividade.tipoAtividade === 'videoAula') {
    // só aceita links http(s), para barrar "javascript:"
    if (/^https?:\/\//i.test(atividade.url)) {
      const link = document.createElement('a')
      link.href = atividade.url

      const titulo = document.createElement('h4')
      titulo.appendChild(link)

      const card = criarElemento('blockquote', '', 'embedly-card')
      card.appendChild(titulo)
      modalTxt.appendChild(card)
    }
  } else {
    const arquivo = document.createElement('object')
    arquivo.type = 'application/pdf'
    arquivo.width = '800px'
    arquivo.height = '600px'
    arquivo.data = url_files + atividade.idAtividade + '/' + encodeURIComponent(atividade.url)
    modalTxt.appendChild(arquivo)
  }
}
