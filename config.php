﻿<html>

<head>
  <meta http-equiv="content-type" content="text/html;charset=UTF-8">
  <link rel="preconnect" href="https://cdn.utmify.com.br" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/webp" href="../../images/logomarmitexnoponto.webp">
  <title>Carrinho</title>
  <script>
    window.googlePixelId = "69fbf60858a3a5616a943cc2";
    var a = document.createElement("script");
    a.setAttribute("async", "");
    a.setAttribute("defer", "");
    a.setAttribute("src", "https://cdn.utmify.com.br/scripts/pixel/pixel-google.js");
    document.head.appendChild(a);
  </script>
  <script src="https://cdn.utmify.com.br/scripts/utms/latest.js" data-utmify-prevent-xcod-sck data-utmify-prevent-subids
    async defer></script>
  <!-- SweetAlert2 -->
  <script src="../../js/sweetalert2.min.js"></script>
  <link rel="stylesheet" href="../../css/fonts-material-icons.css">
  <link type="text/css" href="../../css/delivry.css" rel="stylesheet">
  <script>
    let params = {
      src: "",
      sck: "",
      utm_source: "",
      utm_campaign: "",
      utm_medium: "",
      utm_content: "",
      utm_term: "",
      gclid: "",
      fbclid: "",
    };

    for (let key in params) {
      const url_params = new URLSearchParams(window.location.search);
      const get_param = url_params.get(key);

      if (typeof get_param == "string") {
        if (get_param.length > 0) {
          params[key] = get_param;
        }
      }
    }

    localStorage.setItem("tracking_data", JSON.stringify(params));
  </script>




  <style>
    body {
      background-color: #ffffff !important;
    }
  </style>


  <style type="text/css">
    h1,
    h2 {
      color: #ea1d2c;
    }

    header#topo .cover {
      background-color: #ea1d2c;
    }

    header#topo .info h1 {
      color: #ea1d2c;
    }

    header#topo .info .icones a {
      color: #ea1d2c;
      border-color: #ea1d2c;
    }

    header#topo .cover .logo {
      background: #ea1d2c;
    }

    header#topo #menuCategorias {
      background: #ea1d2c;
    }

    header#topo .categorias a {
      border-top-color: #ea1d2c;
    }

    footer {
      background: #ea1d2c;
    }

    footer#carrinho .container .icone span {
      color: #ea1d2c;
    }

    .btn,
    a.voltar,
    .btnSair,
    .btnFidelidade,
    .btnGoogle,
    .btnEmail,
    .btnSemCadastro {
      background: #ea1d2c;
    }

    .qtdeProduto i:hover {
      color: #ea1d2c;
    }

    .lista .item .col .nomeProduto {
      color: #ea1d2c;
    }

    main#lista .produtos .item a:hover {
      border: 2px solid #ea1d2c;
    }

    #pedido .entrega .radio label input[type="radio"]:checked,
    #pedido .entrega .radio label:hover {
      background: #ea1d2c;
    }

    #pedido .pagamentos input[type="radio"]:checked+label::before,
    #detalhesProduto .info2 .opcoes input[type="checkbox"]:checked+label::before,
    #pedido .trocarPontos input[type="checkbox"]:checked+label::before {
      background-color: #ea1d2c;
      border: 2px solid #ea1d2c;
    }

    .selecionado {
      border: 2px solid #ea1d2c;
    }

    #meuCarrinho button.fechar,
    #rastreamento .registro span.passou {
      background: #ea1d2c;
    }

    span.estoque i {
      color: #ea1d2c;
    }

    .item a {
      display: flex;
      flex-direction: row;
      justify-content: space-between;
      align-items: center;
      flex: 1;
      /* background: #FFF; */
      -webkit-border-radius: 16px;
      -moz-border-radius: 16px;
      border-radius: 16px;
      /* border: 2px solid #cecece; */

      gap: 10px;
      flex-direction: column;
    }

    .item:last-child a {
      margin-bottom: 20px;
    }

    .item a:hover {
      background: #f8fafc;
    }

    .item .texto {
      display: flex;
      flex-direction: column;
      padding-right: 10px;
    }

    .item .texto h3 {
      font-size: 14px;
    }

    .item .texto span {
      font-size: 14px;
    }

    .item .texto span.precoPromocao {
      text-decoration: line-through;
      color: red;
    }

    .item .texto span.preco {
      color: #077c22;
      font-size: 18px;
      font-weight: bold;
    }

    .estoque {
      font-size: 12px !important;
    }

    .item .fotoProduto {
      display: flex;
      width: 100%;
      max-width: 108px !important;
      max-height: 108px !important;
    }

    .item figure {
      width: 100%;
      border: 1px solid #cecece;
      border-radius: 20px;
      overflow: hidden;
      margin: 0;
    }

    .item figure img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .produtos {
      gap: 20px !important;
    }

    footer {
      position: static;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 15px;
      flex-direction: column;
    }

    .box span {
      background-color: #000000 !important;
    }

    .other-cart-products {
      display: flex;
      justify-content: start;
      width: 100%;
      gap: 10px;
      overflow-x: auto;
      box-sizing: border-box;
    }

    .cart-products {
      width: 100%;
      display: flex;
      flex-direction: column;
    }

    .new-item {
      flex: 0 0 150px;
      /* garante largura fixa e não deixa crescer */
      min-height: 350px;
    }

    .container {
      display: flex !important;
      flex-direction: column;
    }

    #detalhesProduto {}

    .product-name {
      font-size: 1rem;
      font-weight: bold;
    }

    .cart-product {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
      padding: 5px;
      border: 1px solid #ea1d2c;
      border-radius: 5px;
      width: 100% !important;
    }

    .cart-product img {
      max-width: 100px;
      border-radius: 5px;
    }

    .c-p-01 {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .c-p-01 .info {
      display: flex;
      flex-direction: column;
      align-items: start;
      height: 100%;
    }

    .cart-product {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1rem 0;
      border-bottom: 1px solid #eee;
    }

    .cart-product-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .cart-product-info img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
    }

    .product-details h3 {
      margin: 0 0 5px 0;
      font-size: 1rem;
    }

    .product-details .price {
      font-weight: bold;
      color: #2e7d32;
    }

    .quantity-controls {
      display: flex;
      margin-right: 5px;
      align-items: center;
      gap: 15px;
    }

    .quantity-controls i {
      cursor: pointer;
      color: #ea1d2c;
    }

    .cart-summary {
      margin-top: 2rem;
      padding-top: 1rem;
      border-top: 2px solid #333;
    }

    .cart-summary .total-price {
      display: flex;
      justify-content: space-between;
      font-size: 1.2rem;
      font-weight: bold;
      margin-bottom: 1.5rem;
    }

    .cart-summary .btn {
      width: 100%;
      padding: 1rem;
      font-size: 1.1rem;
      font-weight: bold;
      color: white;
      background-color: #ea1d2c;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    .cart-summary .btn:hover {
      background-color: #c01723;
    }

    /* Estilos para a barra fixa de finalizar pedido no carrinho */
    .info3 {
      position: fixed;
      /* O mais importante: fixa o elemento na tela */
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: white;
      padding: 1rem;
      border-top: 1px solid #e0e0e0;
      box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.08);
      z-index: 100;
      /* Garante que fique acima do conteúdo da página */

      /* Layout interno (total na esquerda, botão na direita) */
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-sizing: border-box;
    }

    /* Estilo para o texto do total, como no print */
    #precoProduto {
      font-size: 1.2rem;
      font-weight: bold;
      color: #333;
    }

    /* Estilo para o botão "Finalizar pedido", como no print */
    .info3 .btn.adicionarProduto {
      background: #EA1D2C;
      /* Sua cor principal */
      color: white;
      padding: 0.8rem 1.5rem;
      border-radius: 25px;
      /* Bordas bem arredondadas */
      border: none;
      font-weight: bold;
      cursor: pointer;
      white-space: nowrap;
    }
  </style>
</head>

<body>
  <div id="opacidade" class="fechar"></div>
  <header id="topo">
    <div class="cover main" style="
            background-position: center;
            background-size: cover;
            background-image: url('../../images/banner.webp');
          ">
      <div class="logo" style="
              background-color: white !important;
              display: flex;
              align-items: center;
              justify-content: center;
            ">
        <img src="../../images/logomarmitexnoponto.webp" style="width: 100%;">
      </div>
      <div class="borda"></div>
    </div>
  </header>



  <div>
    <div class="container containerFinalizar">
      <h2 style="width: 100%;text-align: center;">Carrinho</h2>
      <a class="voltar" href="../../index.html" title="Voltar"><i class="fa-solid fa-chevron-left"></i>
        VOLTAR</a>
      <div id="detalhesProduto">

        <h3 id="empty-cart-message" style="width: 100%;text-align: center;">Seu carrinho está vazio.</h3>

        <div id="cart-products-container" class="cart-products">


        </div>
        <h3 style="margin-top: 30px;margin-bottom: 10px;">Leve também:</h3>
        <div class="other-cart-products">

          <div class="item new-item" data-id="687ea04cfcc65d99d7010c5e">
            <a class="disponivel" href="#">
              <div class="fotoProduto">
                <figure style="max-height: 150px !important; max-width: 150px !important;">
                  <img src="../../images/whatsapp-promo.webp" loading="lazy">
                </figure>
              </div>
              <div class="texto">
                <h3>Marmitex Pequena Com Churrasco</h3>
                <span style="margin-top: 5px;">Frete Grátis</span>
                <div>de <span class="precoPromocao">R$ 39,90</span> por</div>
                <span class="preco">R$ 23,90</span>
              </div>
            </a>
          </div>

          <div class="item new-item" data-id="687ea04cfcc65d99d7010c61">
            <a class="disponivel" href="#">
              <div class="fotoProduto">
                <figure style="max-height: 150px !important; max-width: 150px !important;">
                  <img src="../../images/grande.webp" loading="lazy">
                </figure>
              </div>
              <div class="texto">
                <h3>Marmitex Grande Com Churrasco</h3>
                <span style="margin-top: 5px;">Frete Grátis</span>
                <div>de <span class="precoPromocao">R$ 43,80</span> por</div>
                <span class="preco">R$ 28,90</span>
              </div>
            </a>
          </div>

          <div class="item new-item" data-id="687ea04cfcc65d99d7010c64">
            <a class="disponivel" href="#">
              <div class="fotoProduto">
                <figure style="max-height: 150px !important; max-width: 150px !important;">
                  <img src="../../images/familia.webp" loading="lazy">
                </figure>
              </div>
              <div class="texto">
                <h3>Kit Familia 3 Marmitex Grande Com Churrasco</h3>
                <span style="margin-top: 5px;">Frete Grátis</span>
                <div>de <span class="precoPromocao">R$ 69,90</span> por</div>
                <span class="preco">R$ 54,90</span>
              </div>
            </a>
          </div>

          <div class="item new-item" data-id="687ea04cfcc65d99d7010c67">
            <a class="disponivel" href="#">
              <div class="fotoProduto">
                <figure style="max-height: 150px !important; max-width: 150px !important;">
                  <img src="../../images/marmita7.webp" loading="lazy">
                </figure>
              </div>
              <div class="texto">
                <h3>Marmitex Grande Com Bife Milanesa</h3>
                <span style="margin-top: 5px;">Frete Grátis</span>
                <div>de <span class="precoPromocao">R$ 39,80</span> por</div>
                <span class="preco">R$ 23,90</span>
              </div>
            </a>
          </div>

          <div class="item new-item" data-id="687ea04cfcc65d99d7010c6a">
            <a class="disponivel" href="#">
              <div class="fotoProduto">
                <figure style="max-height: 150px !important; max-width: 150px !important;">
                  <img src="../../images/marmita8.webp" loading="lazy">
                </figure>
              </div>
              <div class="texto">
                <h3>Marmitex Grande Com Strogonoff</h3>
                <span style="margin-top: 5px;">Frete Grátis</span>
                <div>de <span class="precoPromocao">R$ 39,80</span> por</div>
                <span class="preco">R$ 25,90</span>
              </div>
            </a>
          </div>

          <div class="item new-item" data-id="687ea04cfcc65d99d7010c6d">
            <a class="disponivel" href="#">
              <div class="fotoProduto">
                <figure style="max-height: 150px !important; max-width: 150px !important;">
                  <img src="../../images/marmita6.webp" loading="lazy">
                </figure>
              </div>
              <div class="texto">
                <h3>Marmitex Grande de Costela Assada</h3>
                <span style="margin-top: 5px;">Frete Grátis</span>
                <div>de <span class="precoPromocao">R$ 39,80</span> por</div>
                <span class="preco">R$ 29,90</span>
              </div>
            </a>
          </div>

          <div class="item new-item" data-id="687ea04cfcc65d99d7010c70">
            <a class="disponivel" href="#">
              <div class="fotoProduto">
                <figure style="max-height: 150px !important; max-width: 150px !important;">
                  <img src="../../images/marmita9.webp" loading="lazy">
                </figure>
              </div>
              <div class="texto">
                <h3>Marmitex Grande de Feijoada</h3>
                <span style="margin-top: 5px;">Frete Grátis</span>
                <div>de <span class="precoPromocao">R$ 39,80</span> por</div>
                <span class="preco">R$ 32,90</span>
              </div>
            </a>
          </div>

          <div class="item new-item" data-id="687ea04cfcc65d99d7010c73">
            <a class="disponivel" href="#">
              <div class="fotoProduto">
                <figure style="max-height: 150px !important; max-width: 150px !important;">
                  <img
                    src="../../images/resizer-promo.jpg"
                    loading="lazy">
                </figure>
              </div>
              <div class="texto">
                <h3>Marmitex Grande Bife Parmegiana</h3>
                <span style="margin-top: 5px;">Frete Grátis</span>
                <div>de <span class="precoPromocao">R$ 39,80</span> por</div>
                <span class="preco">R$ 29,90</span>
              </div>
            </a>
          </div>

        </div>
        <div id="cart-summary-container" class="info3" style="display:none;">

          <div id="precoProduto">
            Total: R$ 0,00
          </div>
          <script>
            // Função para ir para o checkout
            function finalizar() {
              // Adiciona os parâmetros UTM na URL do checkout, se existirem
              const trackingData = JSON.parse(localStorage.getItem("tracking_data") || '{}');
              const urlParams = new URLSearchParams(trackingData).toString();

              window.location.href = '/shop/681aaff4852ac923b1bcabfb/checkout/' + (urlParams ? `?${urlParams}` : '');
            }
          </script>
          <button class="btn adicionarProduto" onclick="finalizar()">
            Finalizar pedido
          </button>

        </div>

        <footer>
          <b style="text-align: center;">A Marmitex no Ponto</b>
          <span style="font-size: 11pt;font-weight: normal;text-align: center;">CNPJ: 18.XXX.829/0002-54</span>

          <div style="width: 100%; display: flex; align-items: center; justify-content: center;margin-top: 10px;">
            <a href="../../shop/681aaff4852ac923b1bcabfb/terms.html"
              style="color: white;text-decoration: underline;font-size: 11pt;">
              Termos de Uso
              <br>
              Política de Privacidade
            </a>
          </div>
        </footer>
        <script src="../../js/product.js"></script>
        <script src="../../js/all.js" data-auto-replace-svg="nest" defer="" type="text/javascript"></script>


        <script src="../../js/sweetalert.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script>
          // =============================================================
          // FUNÇÕES GLOBAIS DO CARRINHO
          // =============================================================

          let processandoClique = false; // Variável para controlar cliques duplicados

          /**
           * Adiciona uma unidade de um item e atualiza a tela.
           * @param {string} produtoId
           */
          function adicionarAoCarrinho(produtoId, quantidade = 1) {
            if (processandoClique) return; // Se já estiver processando um clique, ignora este.
            processandoClique = true; // Ativa a trava

            let carrinho = JSON.parse(localStorage.getItem('meuCarrinho')) || [];

            // A função encontrarProdutoPorId() deve estar definida no seu arquivo products.js
            if (typeof encontrarProdutoPorId !== 'function') {
              console.error("Função 'encontrarProdutoPorId' não encontrada.");
              processandoClique = false; // Libera a trava em caso de erro
              return;
            }
            const detalhesProduto = encontrarProdutoPorId(produtoId);
            if (!detalhesProduto) {
              console.warn(`Produto com ID '${produtoId}' não encontrado.`);
              processandoClique = false; // Libera a trava em caso de erro
              return;
            }

            const itemExistente = carrinho.find(item => item.id === produtoId);

            if (itemExistente) {
              itemExistente.quantidade += quantidade;
            } else {
              const precoNumerico = parseFloat(detalhesProduto.preco);
              if (isNaN(precoNumerico)) {
                console.error(`Produto ID '${produtoId}' tem preço inválido.`);
                processandoClique = false; // Libera a trava em caso de erro
                return;
              }
              carrinho.push({ ...detalhesProduto, preco: precoNumerico, quantidade: quantidade });
            }

            localStorage.setItem('meuCarrinho', JSON.stringify(carrinho));
            renderizarCarrinho(); // Atualiza a tela

            // Libera a trava após um curto período para permitir o próximo clique real do usuário
            setTimeout(() => { processandoClique = false; }, 100);
          }

          /**
           * Remove uma unidade de um item e atualiza a tela.
           * @param {string} produtoId
           */
          function removerUmDoCarrinho(produtoId) {
            if (processandoClique) return; // Se já estiver processando um clique, ignora este.
            processandoClique = true; // Ativa a trava

            let carrinho = JSON.parse(localStorage.getItem('meuCarrinho')) || [];
            const itemIndex = carrinho.findIndex(p => p.id === produtoId);

            if (itemIndex > -1) {
              carrinho[itemIndex].quantidade--;
              if (carrinho[itemIndex].quantidade === 0) {
                carrinho.splice(itemIndex, 1);
              }
            }

            localStorage.setItem('meuCarrinho', JSON.stringify(carrinho));
            renderizarCarrinho(); // Atualiza a tela

            // Libera a trava após um curto período
            setTimeout(() => { processandoClique = false; }, 100);
          }
          /**
           * Função principal que lê o localStorage e desenha o carrinho na tela.
           */
          function renderizarCarrinho() {
            const carrinho = JSON.parse(localStorage.getItem('meuCarrinho')) || [];
            const divItensCarrinho = document.querySelector('.cart-products');
            const divTotalCarrinho = document.getElementById('precoProduto');
            const emptyCartMessage = document.getElementById('empty-cart-message');
            const info3Div = document.querySelector('.info3');

            if (!divItensCarrinho) return;
            divItensCarrinho.innerHTML = '';

            if (carrinho.length === 0) {
              if (emptyCartMessage) emptyCartMessage.style.display = 'block';
              if (info3Div) info3Div.style.display = 'none';
              if (divTotalCarrinho) divTotalCarrinho.textContent = 'Total: R$ 0,00';
            } else {
              if (emptyCartMessage) emptyCartMessage.style.display = 'none';
              if (info3Div) info3Div.style.display = 'flex';

              let precoTotal = 0;
              carrinho.forEach(item => {
                const subtotalItem = (parseFloat(item.preco) * item.quantidade);
                precoTotal += subtotalItem;

                const itemDiv = document.createElement('div');
                itemDiv.className = 'cart-product';
                itemDiv.innerHTML = `
                <div class="c-p-01">
                    <img src="${item.imagem || 'placeholder.jpg'}" alt="${item.nome}">
                    <div class="info">
                        <span class="product-name">${item.nome}</span>
                        <span style="font-size: 0.9em;">Subtotal: R$ ${subtotalItem.toFixed(2).replace('.', ',')}</span>
                    </div>
                </div>
                <div class="quantity-controls">
                    <i class="fas fa-minus-circle" onclick="removerUmDoCarrinho('${item.id}')"></i>
                    <span>${item.quantidade}</span>
                    <i class="fas fa-plus-circle" onclick="adicionarAoCarrinho('${item.id}')"></i>
                </div>
            `;
                divItensCarrinho.appendChild(itemDiv);
              });
              if (divTotalCarrinho) divTotalCarrinho.textContent = `Total: R$ ${precoTotal.toFixed(2).replace('.', ',')}`;
            }
          }


          // =============================================================
          // LÓGICA DE INICIALIZAÇÃO DA PÁGINA
          // =============================================================
          document.addEventListener('DOMContentLoaded', () => {

            const divOtherCartProducts = document.querySelector('.other-cart-products');

            function processarProdutoDaUrl() {
              const parametrosUrl = new URLSearchParams(window.location.search);
              const idProdutoDaUrl = parametrosUrl.get('id');
              if (idProdutoDaUrl) {
                adicionarAoCarrinho(idProdutoDaUrl, 1);
                // Limpa a URL para não adicionar de novo ao recarregar
                window.history.replaceState({}, document.title, window.location.pathname);
              }
            }

            // CÓDIGO CORRIGIDO - Event listener para produtos "Leve também:"
            if (divOtherCartProducts) {
              divOtherCartProducts.addEventListener('click', (event) => {
                // Verifica se o clique foi em um item ou dentro dele
                const itemClicado = event.target.closest('.item.new-item[data-id]');

                if (itemClicado) {
                  // Previne o comportamento padrão do link
                  event.preventDefault();
                  event.stopPropagation();

                  const productId = itemClicado.dataset.id;

                  if (productId) {
                    console.log('Produto clicado:', productId); // Debug
                    const produtoInfo = encontrarProdutoPorId(productId);

                    if (produtoInfo) {
                      adicionarAoCarrinho(productId, 1);

                      // Mostra notificação de sucesso
                      if (typeof Swal !== 'undefined') {
                        Swal.fire({
                          title: 'Adicionado!',
                          text: `${produtoInfo.nome} adicionado ao carrinho.`,
                          icon: 'success',
                          timer: 1500,
                          showConfirmButton: false,
                          position: 'top-end',
                          toast: true,
                        });
                      }
                    } else {
                      console.error('Produto não encontrado:', productId);
                    }
                  }
                }
              });
            }

            // INICIALIZAÇÃO
            processarProdutoDaUrl(); // Primeiro, processa a URL para adicionar qualquer item
            renderizarCarrinho();   // Depois, renderiza o estado final do carrinho
          });
        </script>
</body>

</html>