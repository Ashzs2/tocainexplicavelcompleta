
// Tema
const $ = id => document.getElementById(id);

const temaSalvo = localStorage.getItem("tema-forum") || "dark";
document.documentElement.setAttribute("data-theme", temaSalvo);

const botaoTema = $("themeBtn");

if (botaoTema) {
    botaoTema.textContent = "Tema: " + (temaSalvo === "dark" ? "ESCURO" : "CLARO");

    botaoTema.onclick = function () {
        let novoTema = "dark";

        if (document.documentElement.dataset.theme === "dark") {
            novoTema = "light";
        }

        document.documentElement.dataset.theme = novoTema;
        localStorage.setItem("tema-forum", novoTema);

        botaoTema.textContent = "Tema: " + (novoTema === "dark" ? "ESCURO" : "CLARO");
    };
}

// Troca entre log e cad
document.querySelectorAll(".tab").forEach(function (botao) {
    botao.onclick = function () {
        document.querySelectorAll(".tab").forEach(function (b) {
            b.classList.remove("active");
        });

        botao.classList.add("active");

        $("loginBox").classList.toggle("hidden", botao.dataset.target !== "loginBox");
        $("regBox").classList.toggle("hidden", botao.dataset.target !== "regBox");
    };
});

// Conta os caracteres
const textoRelato = $("body");

if (textoRelato) {
    function atualizarContagem() {
        $("count").textContent = textoRelato.value.length;
    }

    textoRelato.addEventListener("input", atualizarContagem);
    atualizarContagem();
}

// calc idade
const aniversario = $("birthday");

if (aniversario) {
    function calcularIdade() {
        if (!aniversario.value) {
            $("age").value = "";
            return;
        }

        const nascimento = new Date(aniversario.value + "T00:00:00");
        const hoje = new Date();

        let idade = hoje.getFullYear() - nascimento.getFullYear();

        if (hoje < new Date(hoje.getFullYear(), nascimento.getMonth(), nascimento.getDate())) {
            idade--;
        }

        $("age").value = idade >= 0 ? idade : "";
    }

    aniversario.addEventListener("change", calcularIdade);
    calcularIdade();
}

// Pesquisa relatos
const pesquisa = $("search");

if (pesquisa) {
    const categoria = $("catFilter");

    function filtrarRelatos() {
        let quantidade = 0;

        document.querySelectorAll(".post").forEach(function (relato) {
            const texto = relato.dataset.text.toLowerCase();
            const busca = pesquisa.value.toLowerCase();

            const categoriaCerta = !categoria.value || relato.dataset.cat === categoria.value;
            const aparece = texto.includes(busca) && categoriaCerta;

            relato.classList.toggle("hidden", !aparece);

            if (aparece) {
                quantidade++;
            }
        });

        $("total").textContent = quantidade;
        $("empty").classList.toggle("hidden", quantidade > 0);
    }

    pesquisa.addEventListener("input", filtrarRelatos);
    categoria.addEventListener("change", filtrarRelatos);
}

// Radar
const botaoRadar = $("scanBtn");

if (botaoRadar) {

    // Relatos de exemplo (api nao funcionou )
    const exemplos = [
        {
            name: "Alien_Lover",
            city: "Roswell",
            state: "NM",
            lat: 33.3943,
            long: -104.523,
            event_type: "sighting",
            description: "Vi um disco laranja brilhante no céu.",
            created_at: "03/04/2021"
        },
        {
            name: "Believer123",
            city: "Rachel",
            state: "NV",
            lat: 37.2431,
            long: -115.793,
            event_type: "encounter",
            description: "Luzes silenciosas pairando sobre o deserto.",
            created_at: "05/06/2021"
        },
        {
            name: "Skywatcher",
            city: "Varginha",
            state: "MG",
            lat: -21.5514,
            long: -45.4303,
            event_type: "sighting",
            description: "Criatura estranha vista perto do terreno baldio.",
            created_at: "20/01/1996"
        }
    ];

    botaoRadar.onclick = async function () {
        $("status").textContent = "Escaneando o céu...";
        botaoRadar.disabled = true;

        let relato;
        let offline = false;

        try {
            // tentativa de consertar o erro da api
            const resposta = await fetch("buscar_ufos.php");

            if (!resposta.ok) {
                throw new Error("Erro na consulta");
            }

            const dados = await resposta.json();

            if (!dados.success || !dados.results || dados.results.length === 0) {
                throw new Error("Nenhum relato encontrado");
            }

            relato = dados.results[Math.floor(Math.random() * dados.results.length)];

        } catch (erro) {
            // Usa um exemplo
            relato = exemplos[Math.floor(Math.random() * exemplos.length)];
            offline = true;
        }

        // Mostra as informações
        $("uName").textContent = "Testemunha: " + (relato.name || "anônimo");

        $("uMeta").textContent = [
            relato.event_type,
            relato.city,
            relato.state,
            relato.created_at
        ].filter(Boolean).join(" · ");

        $("uDesc").textContent = relato.description || "";

        $("uCoords").textContent = "Coordenadas: " + relato.lat + ", " + relato.long;

        // Mostra a imagem
        if (relato.image) {
            $("uImg").src = relato.image;
            $("uImg").classList.remove("hidden");
        } else {
            $("uImg").classList.add("hidden");
        }

        // Atualiza o mapa
        const lat = Number(relato.lat);
        const lon = Number(relato.long);

        $("uMap").src = "https://www.openstreetmap.org/export/embed.html?bbox=" +
            (lon - 1) + "," + (lat - 1) + "," + (lon + 1) + "," + (lat + 1) +
            "&marker=" + lat + "," + lon;

        $("result").classList.remove("hidden");

        if (offline) {
            $("status").textContent = "API fora do ar: mostrando um exemplo.";
        } else {
            $("status").textContent = "Sinal captado!";
        }

        botaoRadar.disabled = false;
    };
}
