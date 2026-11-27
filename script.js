// =====================================
// VAGAS DISPONÍVEIS
// =====================================

const vagas = [
    {
        titulo: "Desenvolvedor Front-end",
        empresa: "Tech Solutions",
        local: "Guarulhos - SP",
        tipo: "Estágio",
        modalidade: "Remoto",
        descricao: "Procuramos estudante com conhecimentos em HTML, CSS, JavaScript e React."
    },

    {
        titulo: "Analista de Dados",
        empresa: "DataTech",
        local: "São Paulo - SP",
        tipo: "CLT",
        modalidade: "Híbrido",
        descricao: "Conhecimentos em Excel, SQL, Python e Power BI."
    },

    {
        titulo: "Assistente Administrativo",
        empresa: "Empresa Brasil",
        local: "Guarulhos - SP",
        tipo: "CLT",
        modalidade: "Presencial",
        descricao: "Atuação com organização de documentos, atendimento e Excel."
    },

    {
        titulo: "Desenvolvedor Python",
        empresa: "CodeLab",
        local: "São Paulo - SP",
        tipo: "PJ",
        modalidade: "Remoto",
        descricao: "Desenvolvimento de sistemas utilizando Python, SQL e Git."
    }
];

// Recupera as vagas publicadas anteriormente
const vagasPublicadasSalvas = JSON.parse(
    localStorage.getItem("vagasPublicadas") || "[]"
);

// Garante que cada vaga publicada tenha um ID
vagasPublicadasSalvas.forEach(vaga => {
    vaga.id = vaga.id || (
        Date.now().toString() + Math.random().toString(36).slice(2)
    );

    vaga.publicadaPorEmpresa = true;

    vagas.push(vaga);
});

// Salva possíveis IDs adicionados às vagas antigas
localStorage.setItem(
    "vagasPublicadas",
    JSON.stringify(vagasPublicadasSalvas)
);


// =====================================
// BUSCAR VAGAS
// =====================================

 function filterJobs() {
    const busca = document
        .getElementById("jobSearch")
        .value
        .toLowerCase()
        .trim();

    const local = document
        .getElementById("locationSearch")
        .value
        .toLowerCase()
        .trim();

    const tipo =
        document.getElementById("typeFilter").value;

    const filtros = [
        ...document.querySelectorAll(".filters input:checked")
    ].map(input => input.value);

if (filtros.length === 0 && tipo === "" && busca === "" && local === "") {
    mostrarVagas(vagas);
    return;                                                                                                                                    
}
    // =====================================
    // NENHUM FILTRO SELECIONADO
    // =====================================

    if (filtros.length === 0 && tipo === "") {

        mostrarVagas([]);

        return;

    }

    // =====================================
    // FILTRA AS VAGAS
    // =====================================

    const vagasFiltradas = vagas.filter(vaga => {

        const encontrouBusca =
            busca === "" ||
            vaga.titulo.toLowerCase().includes(busca) ||
            vaga.empresa.toLowerCase().includes(busca);

        const encontrouLocal =
            local === "" ||
            vaga.local.toLowerCase().includes(local);

        const encontrouTipo =
            tipo === "" ||
            vaga.tipo === tipo;

        const encontrouFiltro =
            filtros.length === 0 ||
            filtros.includes(vaga.tipo) ||
            filtros.includes(vaga.modalidade);


        return (
            encontrouBusca &&
            encontrouLocal &&
            encontrouTipo &&
            encontrouFiltro
        );
    });


    // =====================================
    // MOSTRA O RESULTADO
    // =====================================

    mostrarVagas(vagasFiltradas);
}

// =====================================
// MOSTRAR VAGAS NA TELA
// =====================================

function mostrarVagas(lista) {

    const jobList = document.getElementById("jobList");

    jobList.innerHTML = "";


    if (lista.length === 0) {

        jobList.innerHTML = `
            <p>Nenhuma vaga encontrada.</p>
        `;

        return;
    } 


    lista.forEach((vaga, index) => {

        const card = document.createElement("div");

        card.className = "job-card";

        card.innerHTML = `
   <div>
        <h3>${vaga.titulo}</h3>

        <p class="company">${vaga.empresa}</p>

        <p>
            ${vaga.local} • ${vaga.tipo} • ${vaga.modalidade}
        </p>

        <div class="tags">
            <span class="tag">${vaga.tipo}</span>
            <span class="tag">${vaga.modalidade}</span>
        </div>

        <div class="vaga-compatibilidade hidden">
            <strong class="porcentagem-vaga">0%</strong>
            <span class="texto-vaga">Nenhuma compatibilidade</span>
        </div>

        <button
            type="button"
            class="btn btn-primary"
            onclick="abrirAnalise('${vaga.titulo}')">
            Analisar Compatibilidade
            
        </button>
    </div>
`;

if (vaga.publicadaPorEmpresa) {
    const botaoExcluir = document.createElement("button");

    botaoExcluir.type = "button";
    botaoExcluir.textContent = "Excluir vaga";
    botaoExcluir.className = "btn btn-danger";

    botaoExcluir.onclick = () => excluirVaga(vaga.id);

    card.appendChild(botaoExcluir);
}

        jobList.appendChild(card);
    });
}

// =====================================
// SELECIONAR VAGA
// =====================================

function selecionarVaga(nomeVaga, botao) {

    // Encontra a vaga clicada
    const vaga = vagas.find(
        vaga => vaga.titulo === nomeVaga
    );

    if (!vaga) {
        return;
    }

    // Pega o currículo digitado
    const resume = document
        .getElementById("resume")
        .value
        .toLowerCase();

    // Habilidades analisadas
    const skills = [
        "html",
        "css",
        "javascript",
        "python",
        "sql",
        "git",
        "react",
        "excel",
        "figma",
        "power bi"
    ];

    // Habilidades exigidas pela vaga
    const requiredSkills = skills.filter(skill =>
        vaga.descricao.toLowerCase().includes(skill)
    );

    // Habilidades que estão no currículo
    const matchedSkills = requiredSkills.filter(skill =>
        resume.includes(skill)
    );

    // Calcula a porcentagem
    let score = 0;

    if (requiredSkills.length > 0) {
        score = Math.round(
            (matchedSkills.length / requiredSkills.length) * 100
        );
    }

    // Encontra o card da vaga clicada
    const card = botao.closest(".job-card");

    // Encontra a área de compatibilidade daquele card
    const compatibilidade =
        card.querySelector(".vaga-compatibilidade");

    // Faz a compatibilidade aparecer
    compatibilidade.classList.remove("hidden");

    // Coloca a porcentagem
    card.querySelector(
        ".porcentagem-vaga"
    ).textContent = score + "%";

    // Define o texto
    let texto;

    if (score === 100) {
        texto = "Alta compatibilidade";
    } else if (score >= 70) {
        texto = "Boa compatibilidade";
    } else if (score >= 50) {
        texto = "Compatibilidade média";
    } else if (score >= 10) {
        texto = "Baixa compatibilidade";
    } else {
        texto = "Nenhuma compatibilidade";
    }

    card.querySelector(
        ".texto-vaga"
    ).textContent = texto;

    // Coloca a descrição da vaga no campo de comparação
    document.getElementById("vacancy").value =
        vaga.descricao;

    // Coloca o nome da vaga na compatibilidade de cima
    document.getElementById("vagaSelecionada").textContent =
        vaga.titulo;
}

// Comparar currículo
function compareResume() {

    // Pega o conteúdo dos campos
    const resume = document
        .getElementById("resume")
        .value
        .toLowerCase();

    const vacancy = document
        .getElementById("vacancy")
        .value
        .toLowerCase();

    // Verifica se os campos estão preenchidos
    if (resume.trim() === "" || vacancy.trim() === "") {
        alert("Preencha o currículo e a descrição da vaga!");
        return;
    }

    // Palavras que serão analisadas
    const skills = [
        "html",
        "css",
        "javascript",
        "python",
        "sql",
        "git",
        "react",
        "excel",
        "figma",
        "power bi"
    ];

    // Descobre quais habilidades aparecem na vaga
    const requiredSkills = skills.filter(skill =>
        vacancy.includes(skill)
    );

    // Descobre quais habilidades o candidato possui
    const matchedSkills = requiredSkills.filter(skill =>
        resume.includes(skill)
    );

    // Descobre o que está faltando
    const missingSkills = requiredSkills.filter(skill =>
        !resume.includes(skill)
    );

    // Calcula a porcentagem
    let score = 0;

    if (requiredSkills.length > 0) {
        score = Math.round(
            (matchedSkills.length / requiredSkills.length) * 100
        );
    }

   // ===============================
// ATUALIZA A PIZZA DO BANNER
// ===============================

const scoreRing = document.querySelector(".score-ring");

// Atualiza a porcentagem da pizza
scoreRing.style.setProperty(
    "--score",
    score + "%"
);

// Define a cor conforme a porcentagem
let scoreColor;

if (score < 40) {
    scoreColor = "#E57373";
} else if (score < 60) {
    scoreColor = "#E6A23C";
} else if (score < 80) {
    scoreColor = "#3B82C4";
} else {
    scoreColor = "#35A77A";
}

scoreRing.style.setProperty(
    "--score-color",
    scoreColor
);

// Atualiza o número
document.getElementById("compatibilidadeHero").textContent = score;

// Atualiza a barrinha
document.querySelector(".mini-bar i").style.width =
    score + "%";

// Atualiza o texto
document.getElementById("textoCompatibilidade").textContent =
    `Seu currículo atende a ${score}% dos requisitos.`;

    //Atualiza o número do banner
        document.getElementById("compatibilidadeHero").textContent = score;



    // Mostra a porcentagem
    document.getElementById("score").textContent =
        score + "%";

    // Título da compatibilidade abaixo da pizza
const tituloCompatibilidade =
    document.getElementById("tituloCompatibilidade");

if (score === 100) {
    tituloCompatibilidade.textContent = "Alta compatibilidade";
} else if (score >= 70) {
    tituloCompatibilidade.textContent = "Boa compatibilidade";
} else if (score >= 50) {
    tituloCompatibilidade.textContent = "Compatibilidade média";
} else if (score >= 10) {
    tituloCompatibilidade.textContent = "Baixa compatibilidade";
} else {
    tituloCompatibilidade.textContent = "Nenhuma compatibilidade";
}

    // Texto da análise
    document.getElementById("resultText").textContent =
        `Seu currículo possui ${matchedSkills.length} de ${requiredSkills.length} requisitos encontrados na vaga.`;

    // Habilidades encontradas
    const matchedList =
        document.getElementById("matched");

    matchedList.innerHTML = "";

    if (matchedSkills.length === 0) {

        matchedList.innerHTML =
            "<li>Nenhuma habilidade encontrada.</li>";

    } else {

        matchedSkills.forEach(skill => {

            const li = document.createElement("li");

            li.textContent = skill.toUpperCase();

            matchedList.appendChild(li);

        });
    }

    // Habilidades faltantes
    const missingList =
        document.getElementById("missing");

    missingList.innerHTML = "";

    if (missingSkills.length === 0) {

        missingList.innerHTML =
            "<li>Nenhuma habilidade faltando!</li>";

    } else {

        missingSkills.forEach(skill => {

            const li = document.createElement("li");

            li.textContent = skill.toUpperCase();

            missingList.appendChild(li);

        });
    }

    // Mostra o resultado
    document
        .getElementById("result")
        .classList.remove("hidden");
}
  

// Abrir login
function openLogin() {
    document
        .getElementById("loginModal")
        .classList.remove("hidden");
}

// Fechar login
function closeLogin() {
    document
        .getElementById("loginModal")
        .classList.add("hidden");
}

// =====================================
// ABRIR PÁGINA DE ANÁLISE
// =====================================

// =====================================
// ABRIR ANÁLISE DA VAGA SELECIONADA
// =====================================

function abrirAnalise(nomeVaga) {

    const vaga = vagas.find(v =>
        v.titulo === nomeVaga
    );

    if (!vaga) {
        alert("Vaga não encontrada.");
        return;
    }

    // Salva os dados da vaga escolhida
    localStorage.setItem(
        "vagaSelecionada",
        JSON.stringify(vaga)
    );

    // Todas as vagas usam a mesma página
    window.location.href = "analise_frontend.html";
}

// =====================================
// SUGESTÕES AUTOMÁTICAS DE PESQUISA
// =====================================

function atualizarSugestoes() {
    const lista = document.getElementById("jobSuggestions");

    if (!lista) return;

    const termos = new Set();

    const habilidades = [
        "HTML", "CSS", "JavaScript", "Python",
        "React", "Excel", "SQL", "Git", "Power BI"
    ];

    vagas.forEach(vaga => {
        termos.add(vaga.titulo);
        termos.add(vaga.empresa);

        habilidades.forEach(habilidade => {
            if (
                vaga.descricao.toLowerCase().includes(
                    habilidade.toLowerCase()
                )
            ) {
                termos.add(habilidade);
            }
        });
    });

    lista.innerHTML = "";

    [...termos].sort().forEach(termo => {
        const option = document.createElement("option");
        option.value = termo;
        lista.appendChild(option);
    });
}

const listaLocais = document.getElementById("locationSuggestions");

if (listaLocais) {
    const locais = new Set();

    vagas.forEach(vaga => {
        locais.add(vaga.local);
    });

    listaLocais.innerHTML = "";

    [...locais].sort().forEach(local => {
        const option = document.createElement("option");
        option.value = local;
        listaLocais.appendChild(option);
    });
}
// fechamento da última função 
mostrarVagas(vagas);

atualizarSugestoes();
// =====================================
// PUBLICAR VAGA DA EMPRESA
// =====================================

function publicarVaga(event) {

    event.preventDefault();

    const empresa = document.getElementById("nomeEmpresa").value.trim();
    const titulo = document.getElementById("tituloVaga").value.trim();
    const local = document.getElementById("localVaga").value.trim();
    const tipo = document.getElementById("tipoVaga").value;
    const modalidade = document.getElementById("modalidadeVaga").value;
    const habilidades = document.getElementById("requisitosVaga").value.trim();
    const descricao = document.getElementById("descricaoVaga").value.trim();

    // Verifica se os campos estão preenchidos
    if (!empresa || !titulo || !local || !tipo ||
        !modalidade || !habilidades || !descricao) {

        alert("Preencha todos os campos para publicar a vaga.");
        return;
    }

    // Cria a nova vaga
    const novaVaga = {
        id: Date.now().toString() + Math.random().toString(36).slice(2),
        titulo: titulo,
        empresa: empresa,
        local: local,
        tipo: tipo,
        modalidade: modalidade,
        descricao: descricao + " Habilidades necessárias: " + habilidades,
        publicadaPorEmpresa: true
    };

    // Adiciona à lista
    vagas.push(novaVaga);

    // Atualiza o armazenamento
    const publicadas = JSON.parse(
        localStorage.getItem("vagasPublicadas") || "[]"
    );

    publicadas.push(novaVaga);

    localStorage.setItem(
        "vagasPublicadas",
        JSON.stringify(publicadas)
    );

    // Atualiza as sugestões
    atualizarSugestoes();

    // Mostra todas as vagas
    mostrarVagas(vagas);

    // Mensagem de sucesso
    document.getElementById("mensagemVaga").textContent =
        "Vaga publicada com sucesso!";

    // Limpa o formulário
    document.getElementById("formVaga").reset();

    // Leva até a lista de vagas
    document.getElementById("buscar").scrollIntoView({
        behavior: "smooth"
    });
}

// =====================================
// EXCLUIR VAGA PUBLICADA PELA EMPRESA
// =====================================

function excluirVaga(id) {

    const confirmar = confirm(
        "Tem certeza que deseja excluir esta vaga?"
    );

    if (!confirmar) {
        return;
    }

    // Remove da lista principal
    const indice = vagas.findIndex(
        vaga => vaga.id === id && vaga.publicadaPorEmpresa
    );

    if (indice === -1) {
        return;
    }

    vagas.splice(indice, 1);

    // Remove do armazenamento
    const publicadas = JSON.parse(
        localStorage.getItem("vagasPublicadas") || "[]"
    );

    const atualizadas = publicadas.filter(
        vaga => vaga.id !== id
    );

    localStorage.setItem(
        "vagasPublicadas",
        JSON.stringify(atualizadas)
    );

    // Atualiza a tela
    atualizarSugestoes();
    mostrarVagas(vagas);
}

// =====================================
// MENSAGEM DE PERFIL CRIADO
// =====================================

function mostrarMensagemPerfil() {

    const mensagem = document.getElementById("mensagemPerfil");

    if (!mensagem) return;

    mensagem.textContent = "✓ Perfil criado com sucesso!";
    mensagem.classList.remove("hidden");

    setTimeout(() => {
        mensagem.classList.add("hidden");
    }, 3000);
}

function criarPerfil(event) {

    event.preventDefault();

    const formulario = document.getElementById("formPerfil");
    const mensagem = document.getElementById("mensagemPerfil");

    if (!formulario || !mensagem) {
        return;
    }

    mensagem.textContent = "✓ Perfil criado com sucesso!";
    mensagem.style.display = "block";

    formulario.reset();

    setTimeout(function() {
        mensagem.style.display = "none";
    }, 3000);

}

// MOSTRAR ÁREA DO CANDIDATO OU EMPRESA
function mostrarArea(area) {

    const candidato = document.getElementById("conteudoCandidato");
    const empresa = document.getElementById("conteudoEmpresa");

    const btnCandidato = document.getElementById("btnCandidato");
    const btnEmpresa = document.getElementById("btnEmpresa");

    if (area === "candidato") {

        candidato.hidden = false;
        empresa.hidden = true;

        btnCandidato.classList.add("ativo");
        btnEmpresa.classList.remove("ativo");

    } else if (area === "empresa") {

        candidato.hidden = true;
        empresa.hidden = false;

        btnEmpresa.classList.add("ativo");
        btnCandidato.classList.remove("ativo");

    }
}


// DESCER ATÉ A SEÇÃO DAS DUAS ÁREAS
function irParaArea(area) {

    mostrarArea(area);

    document.getElementById("duas-areas").scrollIntoView({
        behavior: "smooth",
        block: "start"
    });

}

function enviarContato(event) {
    event.preventDefault();

    document.getElementById("mensagemContato").textContent =
        "Mensagem registrada com sucesso!";

    document.getElementById("formContato").reset();
}