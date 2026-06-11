function cadastrar() {
    let email, telefone, senha;

    email = document.getElementById("email").value;
    telefone = document.getElementById("telefone").value;
    senha = document.getElementById("senha").value;

    if (email === "" || telefone === "" || senha === "") {
        alert("Preencha todos os campos!");
        return false;
    } else {
        alert("Cadastro realizado com sucesso!");
        return true;
    }
}
    