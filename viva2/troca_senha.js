const checkLabel = document.getElementById('checkLabel');

function mostrarSenha() {
    const senhaAtual = document.getElementById('senha-atual');
    const novaSenha1 = document.getElementById('nova-senha1');
    const novaSenha2 = document.getElementById('nova-senha2');

    if (checkLabel.checked === true) {
        senhaAtual.type = novaSenha1.type = novaSenha2.type = 'text';
    } else {
        senhaAtual.type = novaSenha1.type = novaSenha2.type = 'password';
    }
}

checkLabel.addEventListener('change', mostrarSenha);
