const criaPagina = () => {
    const header = document.createElement('header');
    let item = document.createElement('div');
    item.id = "iconeInicio";
    header.append(item);

    item = document.createElement('div');
    item.id = "iconeAutenticacao";
    header.append(item);

    const footer = document.createElement('footer');
    document.body.append(header, footer);
    imprimeForms();
}
const imprimeForms = () => {
    if (!document.querySelector("main")) {
        const main = document.createElement("main");
        document.body.insertBefore(main, document.querySelector("footer"));
    }
    const main = document.querySelector("main");

    let form = document.createElement("form");
    let label = document.createElement("label");
    label.textContent = "Nome:";
    label.for = "cadNome"
    let input = document.createElement("input");
    input.type = "text";
    input.required = true;
    input.name = "cadNome";
    input.id = "cadNome";
    input.placeholder = "Insira o primeiro nome"
    label.append(input);
    form.append(label);

    label = document.createElement("label");
    label.textContent = "Email:";
    label.for = "cadEmail"
    input = document.createElement("input");
    input.type = "email";
    input.required = true;
    input.name = "cadEmail";
    input.id = "cadEmail";
    input.placeholder = "Insira o email"
    label.append(input);
    form.append(label);

    label = document.createElement("label");
    label.textContent = "Senha:";
    label.for = "cadSenha"
    input = document.createElement("input");
    input.type = "password";
    input.required = true;
    input.minLength = "6";
    input.name = "cadSenha";
    input.id = "cadSenha";
    input.placeholder = "Defina a senha"
    label.append(input);
    form.append(label);

    let button = document.createElement("button");
    button.textContent = "Mostrar senha"
    button.id = "cadShow"
    button.addEventListener("click", (e) => {
        e.preventDefault();
        const senha = document.querySelector("#cadSenha")
        if (senha.type === "password") {
            senha.type = "text";
        } else {
            senha.type = "password"
        }
    })
    label.append(button);

    let div = document.createElement("div");
    form.append(div);

    input = document.createElement("input");
    input.type = "submit";
    input.value = "Cadastrar";
    input.classList.add("btnAuth");
    div.append(input);

    input = document.createElement("input");
    input.type = "reset";
    input.value = "Limpar";
    input.classList.add("btnLimpar")
    div.append(input);

    form.addEventListener("submit", async(e) => {
        e.preventDefault();
        const dados = new FormData(e.target);
        fetch("../php/cadastrarUsuario.php", {
                method: "POST",
                body: dados
            })
            .then((resposta) => {
                if (!resposta.ok) {
                    throw new Error("Erro HTTP: " + resposta.status);
                }
                return resposta.text();
            })
            .then((texto) => {
                console.log("Resposta do PHP:  ", texto);
                const resposta = JSON.parse(texto);
                console.log(texto);
                if (resposta.sucesso) {
                    localStorage.removeItem("favoritos");
                    console.log(resposta.mensagem);
                    if(resposta.adm){
                        window.location.href="adm.html";
                        return;
                    }
                    window.location.href = "usuarioAutenticado.html";
                    return;
                }
            })
            .catch((erro) => {
                console.error(erro);
            })
        console.log(dados);
        e.target.reset();
    })
    main.append(form);


    form = document.createElement("form");

    label = document.createElement("label");
    label.textContent = "Email:";
    label.for = "logEmail"
    input = document.createElement("input");
    input.type = "email";
    input.required = true;
    input.name = "logEmail";
    input.id = "logEmail";
    input.placeholder = "Insira o email"
    label.append(input);
    form.append(label);

    label = document.createElement("label");
    label.textContent = "Senha:";
    label.for = "logSenha"
    input = document.createElement("input");
    input.type = "password";
    input.minLength = "6";
    input.required = true;
    input.name = "logSenha";
    input.id = "logSenha";
    input.placeholder = "Digite a senha"
    label.append(input);
    form.append(label);

    button = document.createElement("button");
    button.textContent = "Mostrar senha"
    button.addEventListener("click", (e) => {
        e.preventDefault();
        const senha = document.querySelector("#logSenha");
        if (senha.type === "password") {
            senha.type = "text";
        } else {
            senha.type = "password"
        }
    })
    label.append(button);
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        const dados = new FormData(e.target);
        fetch("../php/logarUsuario.php", {
                method: "POST",
                body: dados
            })
            .then((resposta) => {
                if (!resposta.ok) {
                    throw new Error("Erro HTTP: " + resposta.status);
                }
                return resposta.text();
            })
            .then((texto) => {
                console.log("Resposta do PHP: ", texto);
                const resposta = JSON.parse(texto);
                console.log(resposta);
                if (resposta.sucesso) {
                    localStorage.removeItem("favoritos");
                    console.log(resposta.mensagem);
                    if (resposta.adm) {
                        window.location.href = "adm.html";
                        return;
                    }
                    window.location.href = "usuarioLogado.html";
                }
            })
            .catch((erro) => {
                console.error(erro);
            })
        e.target.reset();
    })

    div = document.createElement("div");
    form.append(div);

    input = document.createElement("input");
    input.type = "submit";
    input.value = "Autenticar";
    input.classList.add("btnAuth")
    div.append(input);

    input = document.createElement("input");
    input.type = "reset";
    input.value = "Limpar";
    input.classList.add("btnLimpar");
    div.append(input);

    main.append(form);
}
const verificarSessao = async() => {
    fetch("../php/verificarSessao.php")
        .then((resposta) => {
            if (!resposta.ok) {
                throw new Error("Erro HTTP: " + resposta.status);
            }
            return resposta.text();
        })
        .then((texto) => {
            console.log("Resposta do PHP: ", texto);
            const resposta = JSON.parse(texto);
            console.log(resposta);
            if (resposta.sucesso) {
                localStorage.removeItem("favoritos");
                if (resposta.adm) {
                    window.location.href = "adm.html";
                    return;
                }
                console.log(resposta.mensagem);
                window.location.href = "usuarioAutenticado.html";
                return;
            }
        })
        .catch((erro) => {
            console.error(erro);
            setTimeout(()=>{
                window.location.href="../index.html";
            },4000)
        })
}
criaPagina();
verificarSessao();