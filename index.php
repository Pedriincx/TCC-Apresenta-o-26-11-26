<?php
session_start();

$logado =
isset($_SESSION["id_usuario"]);
$nomeUsuario = $_SESSION["nome"] ?? "";
$tipoUsuario = $_SESSION["tipo"] ?? "";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WorkPlace</title>
  <link rel="stylesheet" href="style.css?v=12">
</head>
<body>

  <header class="topbar">

    <div class="logo">
        <img src="logo.jpeg" alt="Logo WorkPlace" class="logo-img">
        <span class="logo-text">Work<span>Place</span></span>
    </div>

    <nav class="menu-principal">

    <button type="button"
        onclick="irParaArea('candidato')">
        Candidato
    </button>

    <button type="button"
        onclick="irParaArea('empresa')">
        Empresa
    </button>

    <button type="button"
        onclick="document.getElementById('sobre').scrollIntoView({behavior:'smooth'})">
        Sobre
    </button>

    <button type="button"
        onclick="document.getElementById('contato').scrollIntoView({behavior:'smooth'})">
        Contato
    </button>

  

</nav>
    <div class="topbar-actions">

    <?php if ($logado): ?>

        <?php if ($tipoUsuario === "candidato"): ?>

            <a class="btn btn-primary" href="perfil.php">
                Meu perfil
            </a>

        <?php elseif ($tipoUsuario === "empresa"): ?>

            <a class="btn btn-primary" href="painel_empresa.php">
                Painel da empresa
            </a>

        <?php endif; ?>

        <a class="btn btn-light" href="logout.php">
            Sair
        </a>

    <?php else: ?>

        <a class="btn btn-primary" href="cadastro.html">
            Criar perfil
        </a>

        <a class="btn btn-primary" href="login.html">
            Entrar
        </a>

    <?php endif; ?>

</div>
    </div>

  </header>

  <main>

    <!-- ÁREA PRINCIPAL -->
    <section class="hero">

      <div>
        <p class="eyebrow">SEU PRÓXIMO EMPREGO COMEÇA AQUI</p>

        <h1>Encontre vagas que combinam com <span>você.</span></h1>

        <p class="hero-text">
          Pesquise oportunidades e descubra o quanto seu currículo combina com cada vaga.
        </p>

        <div class="hero-actions">
          <a class="btn btn-primary" href="#buscar">Encontrar vagas</a>
          <a class="btn btn-light" href="#empresa">Sou uma empresa</a>
        </div>
      </div>

      <div class="hero-card">

        <div class="score-ring">
          <span id="compatibilidadeHero">82</span><span>%</span>
        </div>

        <h3 id="tituloCompatibilidade"></h3>
        <p id="vagaSelecionada">Avalie sua capacidade</p>

        <div class="mini-bar">
          <i></i>
        </div>

      </div>

    </section>

    <!-- BUSCA DE VAGAS -->
    <section id="buscar" class="section">

      <div class="section-title">
        <p class="eyebrow">OPORTUNIDADES</p>
        <h2>Procure seu próximo emprego</h2>
      </div>

      <div class="search-box">

        <input
          id="jobSearch"
          type="text"
          placeholder="Cargo, palavra-chave ou empresa"
          list="jobSuggestions"
        >

        <datalist id="jobSuggestions"></datalist>

        <input
          id="locationSearch"
          type="text"
          placeholder="Cidade ou estado"
          list="locationSuggestions"
        >

        <datalist id="locationSuggestions"></datalist>

        <select id="typeFilter">
          <option value="">Todos os tipos</option>
          <option>CLT</option>
          <option>Estágio</option>
          <option>Jovem Aprendiz</option>
          <option>PJ</option>
          <option>Freelance</option>
        </select>

        <button class="btn btn-primary" onclick="filterJobs()">Buscar</button>

      </div>

      <div class="job-layout">

        <aside class="filters">
          <h3>Filtros</h3>

          <label><input type="checkbox" value="Remoto" onchange="filterJobs()"> Remoto</label>
          <label><input type="checkbox" value="Híbrido" onchange="filterJobs()"> Híbrido</label>
          <label><input type="checkbox" value="Presencial" onchange="filterJobs()"> Presencial</label>
          <label><input type="checkbox" value="CLT" onchange="filterJobs()"> CLT</label>
          <label><input type="checkbox" value="Estágio" onchange="filterJobs()"> Estágio</label>
        </aside>

        <div id="jobList" class="job-list"></div>

      </div>

    </section>

    <!-- RESULTADO DE COMPATIBILIDADE -->
    <div id="result" class="result hidden">

      <div class="result-score">
        <strong id="score">87%</strong>
        <span>compatibilidade</span>
      </div>

      <div class="result-content">

        <h3 id="resultTitle">Análise</h3>
        <p id="resultText"></p>

        <div class="result-cols">

          <div>
            <h4>Você já possui</h4>
            <ul id="matched"></ul>
          </div>

          <div>
            <h4>Vale melhorar</h4>
            <ul id="missing"></ul>
          </div>

        </div>

      </div>

    </div>

    <!-- ÁREA DA EMPRESA -->
    <section id="empresa" class="section empresa-section">

      <div class="section-title empresa-título">
        <p class="eyebrow">PARA EMPRESAS</p>

        <h2>Encontre os talentos certos para sua empresa</h2>

        <p>
          Publique suas oportunidades e conecte-se com profissionais
          que combinam com o perfil da sua vaga.
        </p>
      </div>

      <div class="empresa-card">

        <h3>Publique uma oportunidade</h3>

        <p class="empresa-descricao">
          Preencha as informações abaixo para cadastrar sua vaga.
        </p>

        <form id="formVaga" onsubmit="publicarVaga(event)">

          <div class="empresa-grid">

            <div class="empresa-campo">
              <label for="nomeEmpresa">Nome da empresa</label>
              <input type="text" id="nomeEmpresa" placeholder="Ex.: Tech Solutions" required>
            </div>

            <div class="empresa-campo">
              <label for="tituloVaga">Nome da vaga</label>
              <input type="text" id="tituloVaga" placeholder="Ex.: Desenvolvedor Front-end" required>
            </div>

            <div class="empresa-campo">
              <label for="localVaga">Localização</label>
              <input type="text" id="localVaga" placeholder="Ex.: Guarulhos - SP" required>
            </div>

            <div class="empresa-campo">
              <label for="tipoVaga">Tipo de contratação</label>
              <select id="tipoVaga" required>
                <option value="">Selecione</option>
                <option>CLT</option>
                <option>Estágio</option>
                <option>Jovem Aprendiz</option>
                <option>PJ</option>
                <option>Freelance</option>
              </select>
            </div>

            <div class="empresa-campo">
              <label for="modalidadeVaga">Modalidade</label>
              <select id="modalidadeVaga" required>
                <option value="">Selecione</option>
                <option>Remoto</option>
                <option>Híbrido</option>
                <option>Presencial</option>
              </select>
            </div>

            <div class="empresa-campo">
              <label for="requisitosVaga">Habilidades necessárias</label>
              <input type="text" id="requisitosVaga" placeholder="Ex.: HTML, CSS, JavaScript" required>
            </div>

          </div>

          <div class="empresa-campo">
            <label for="descricaoVaga">Descrição da oportunidade</label>
            <textarea
              id="descricaoVaga"
              placeholder="Descreva as atividades, responsabilidades e requisitos da vaga..."
              required
            ></textarea>
          </div>

          <button type="submit" class="btn btn-primary">
            Publicar vaga
          </button>

          <p id="mensagemVaga" class="mensagem-vaga"></p>

        </form>

      </div>

    </section>

    <!-- ÁREA DO CANDIDATO -->
    <section id="perfil" class="section empresa-section">

      <div class="section-title perfil-título">
        <p class="eyebrow">PARA CANDIDATOS</p>

        <h2>Crie seu perfil profissional</h2>

        <p>
          Cadastre suas informações e apresente suas qualificações
          para encontrar oportunidades.
        </p>
      </div>

      <div class="empresa-card">

        <h3>Cadastre seu perfil</h3>

        <p class="empresa-descricao">
          Preencha seus dados para fazer parte do WorkPlace.
        </p>

        <form id="formPerfil" onsubmit="criarPerfil(event)">

          <div class="empresa-grid">

            <div class="empresa-campo">
              <label>Nome completo</label>
              <input type="text" placeholder="Seu nome completo" required>
            </div>

            <div class="empresa-campo">
              <label>E-mail</label>
              <input type="email" placeholder="Seu e-mail" required>
            </div>

            <div class="empresa-campo">
              <label>Telefone</label>
              <input type="tel" placeholder="Seu telefone" required>
            </div>

            <div class="empresa-campo">
              <label>Cidade</label>
              <input type="text" placeholder="Sua cidade" required>
            </div>

            <div class="empresa-campo">
              <label>Área profissional</label>
              <input type="text" placeholder="Ex.: Tecnologia, Administração">
            </div>

            <div class="empresa-campo">
              <label>Escolaridade</label>
              <select required>
                <option value="">Selecione</option>
                <option>Ensino Médio</option>
                <option>Ensino Técnico</option>
                <option>Ensino Superior Incompleto</option>
                <option>Ensino Superior Completo</option>
                <option>Pós-graduação</option>
              </select>
            </div>

          </div>

          <div class="empresa-campo">
            <label>Sobre você</label>
            <textarea placeholder="Conte sobre suas experiências, habilidades e objetivos profissionais..."></textarea>
          </div>

          <button type="submit" class="btn btn-primary">
            Criar meu perfil
          </button>

          <p id="mensagemPerfil" class="mensagem-vaga"></p>

        </form>

      </div>


    <section id="sobre" class="sobre-workplace">

    <div class="sobre-titulo">
        <h2>O que guia cada decisão do produto</h2>
    </div>

    <div class="sobre-valores">

        <div class="sobre-card">
            <span class="ponto"></span>
            <h3>Ética</h3>
            <p>Fazer o que é correto mesmo quando não é o caminho mais fácil.</p>
        </div>

        <div class="sobre-card">
            <span class="ponto"></span>
            <h3>Transparência</h3>
            <p>Explicar como cada resultado foi construído.</p>
        </div>

        <div class="sobre-card">
            <span class="ponto"></span>
            <h3>Responsabilidade</h3>
            <p>Reconhecer os limites da tecnologia e da IA.</p>
        </div>

        <div class="sobre-card">
            <span class="ponto"></span>
            <h3>Inclusão</h3>
            <p>Um processo seletivo mais claro para diferentes perfis de candidatos.</p>
        </div>

        <div class="sobre-card">
            <span class="ponto"></span>
            <h3>Inovação</h3>
            <p>Usar tecnologia para resolver um problema real, sem exageros.</p>
        </div>

        <div class="sobre-card">
            <span class="ponto"></span>
            <h3>Desenvolvimento profissional</h3>
            <p>Ajudar o candidato a evoluir, não apenas a ser avaliado.</p>
        </div>

    </div>

    <div class="sobre-final">

        <div class="sobre-frase">
            <p>”Nem toda vaga perdida precisa ser um <span>mistério.</span>”</p>
        </div>

        <div class="sobre-texto">
            <p>
                O Workplace nasceu com a proposta de tornar processos seletivos
                mediados por tecnologia mais claros para candidatos e empresas.
            </p>

            <p>
                Para o candidato, o objetivo é ajudar a entender como seu perfil
                se relaciona com uma vaga e quais pontos podem ser melhor
                apresentados — sempre a partir de sua experiência real.
            </p>

            <p>
                Para a empresa, o objetivo é auxiliar na criação de descrições
                de vagas mais organizadas e profissionais.
            </p>

            <p>
                Em ambos os casos, o Workplace mantém transparência,
                ética e decisão humana como base de tudo.
            </p>
        </div>

    </div>

</section>

<div class="workplace-evita">

    <h3>O Workplace evita:</h3>

    <ul>
        <li>Decidir quem será contratado</li>
        <li>Substituir o recrutador</li>
        <li>Garantir contratação</li>
        <li>Inventar informações sobre o candidato ou a vaga</li>
        <li>Incentivar o candidato a mentir sobre suas experiências</li>
    </ul>

</div>
    <section id="duas-areas" class="duas-areas">

    <div class="duas-intro">

        <p class="eyebrow">
            DUAS PORTAS, UM SÓ MOTOR DE ANÁLISE
        </p>

        <h2>Feito para quem procura e para quem contrata</h2>

        <p>
            O mesmo motor de análise trabalha dos dois lados:
            ajudando o candidato a entender sua compatibilidade
            e a empresa a organizar a descrição da vaga —
            sem tirar a decisão final das mãos do recrutador.
        </p>

        <div class="areas-botoes">

            <button type="button"
                class="area-btn ativo"
                id="btnCandidato"
                onclick="mostrarArea('candidato')">
                Área do Candidato
            </button>

            <button type="button"
                class="area-btn"
                id="btnEmpresa"
                onclick="mostrarArea('empresa')">
                Área da Empresa
            </button>

        </div>
    </div>

    <!-- CONTEÚDO DO CANDIDATO -->

    <div id="conteudoCandidato" class="areas-conteudo area-painel">

        <div class="area-descricao">

            <p class="eyebrow">ÁREA DO CANDIDATO</p>

            <h3>Entenda a vaga antes de se candidatar</h3>

            <p>
                Envie seu currículo, escolha a oportunidade
                e receba uma leitura honesta da sua compatibilidade
                — com explicação, não só uma nota.
            </p>

            <ul>
                <li>Índice de compatibilidade com explicação de cada ponto</li>
                <li>Pontos fortes, requisitos atendidos e pontos de atenção</li>
                <li>Sugestões de melhoria fiéis à sua experiência real</li>
                <li>Alerta de Veracidade sempre ativo</li>
            </ul>

        </div>

        <div class="area-card">

            <div class="area-card-linha">
                <span>Demonstrações disponíveis</span>
                <strong>2</strong>
            </div>

            <div class="area-card-linha">
                <span>Análise local (sem IA externa)</span>
                <strong class="status">ATIVA</strong>
            </div>

            <div class="area-card-linha">
                <span>Alerta de Veracidade</span>
                <strong class="status">ATIVO</strong>
            </div>

            <div class="area-card-linha">
                <span>Decisão final</span>
                <strong>Humana</strong>
            </div>

        </div>

    </div>

    <!-- CONTEÚDO DA EMPRESA -->

    <div id="conteudoEmpresa" class="areas-conteudo area-painel" hidden>

        <div class="area-descricao">

            <p class="eyebrow">ÁREA DA EMPRESA</p>

            <h3>Descrições de vaga organizadas em minutos</h3>

            <p>
                Informe cargo, requisitos e benefícios —
                o WorkPlace organiza tudo em uma descrição
                profissional, editável antes de publicar.
            </p>

            <ul>
                <li>Geração assistida da descrição da vaga</li>
                <li>Texto editável antes da publicação</li>
                <li>Nada é inventado: campo vazio vira "Não informado pela empresa"</li>
                <li>Decisão final — sempre do recrutador</li>
            </ul>

        </div>

        <div class="area-card">

            <div class="area-card-linha">
                <span>Demonstrações disponíveis</span>
                <strong>2</strong>
            </div>

            <div class="area-card-linha">
                <span>Geração local (sem IA externa)</span>
                <strong class="status">ATIVA</strong>
            </div>

            <div class="area-card-linha">
                <span>Edição do texto gerado</span>
                <strong class="status">LIBERADA</strong>
            </div>

            <div class="area-card-linha">
                <span>Decisão final</span>
                <strong>Humana</strong>
            </div>

        </div>

    </div>

</section>

<!-- CONTATO E FEEDBACK -->

<section id="contato" class="contato-section">

    <div class="contato-titulo">

        <p class="eyebrow">CONTATO</p>

        <h2>Fale com a equipe WorkPlace</h2>

    </div>

    <div class="contato-layout">

        <div class="contato-formulario">

            <a href="mailto:equipe.workplace@gmail.com"
               class="contato-email">
                equipe.workplace@gmail.com
            </a>

            <form id="formContato" onsubmit="enviarContato(event)">

                <label for="contatoNome">Nome</label>
                <input
                    type="text"
                    id="contatoNome"
                    placeholder="Seu nome"
                    required
                >

                <label for="contatoEmail">E-mail</label>
                <input
                    type="email"
                    id="contatoEmail"
                    placeholder="voce@email.com"
                    required
                >

                <label for="contatoMensagem">Mensagem</label>
                <textarea
                    id="contatoMensagem"
                    placeholder="Dúvida, sugestão ou feedback..."
                    required
                ></textarea>

                <button type="submit" class="btn btn-primary">
                    Enviar mensagem
                </button>

                <p id="mensagemContato"></p>

            </form>

        </div>

    </div>

</section>
  </main>

  <footer class="footer-workplace">

    <div class="footer-container">

        <div class="footer-brand">
            <div class="logo">Work<span>Place</span></div>
            <p>
                Conectando talentos a oportunidades.
                Construindo futuros profissionais.
            </p>
        </div>

        <div class="footer-column">
            <h3>Para candidatos</h3>
            <a href="#buscar">Encontrar vagas</a>
            <a href="#perfil">Criar perfil</a>
        </div>

        <div class="footer-column">
            <h3>Para empresas</h3>
            <a href="#empresa">Publicar vagas</a>
            <a href="#empresa">Encontrar talentos</a>
        </div>

        <div class="footer-column">
            <h3>Sobre o WorkPlace</h3>
            <a href="#buscar">Nossa plataforma</a>
            <a href="#perfil">Faça parte</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 WorkPlace. Todos os direitos reservados.</p>
    </div>

</footer>
  

  <!-- ACESSIBILIDADE EM LIBRAS -->
  <div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
      <div class="vw-plugin-top-wrapper"></div>
    </div>
  </div>

  <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>

  <script>
    new window.VLibras.Widget('https://vlibras.gov.br/app');
  </script>

  <script src="script.js"></script>

</body>
</html>