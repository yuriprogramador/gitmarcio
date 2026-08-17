// Vetor para armazenar os itens da relação N..N dinamicamente
let itensDoPedido = [];

document.getElementById('btnAdicionarItem').addEventListener('click', function () {
    const select = document.getElementById('selectProduto');
    const nomeProduto = select.value;
    const precoUnitario = parseFloat(select.options[select.selectedIndex].getAttribute('data-preco'));
    const quantidade = parseInt(document.getElementById('qtdProduto').value);

    if (quantidade <= 0 || isNaN(quantidade)) {
        alert('Por favor, informe uma quantidade válida.');
        return;
    }

    const subtotal = precoUnitario * quantidade;

    // Adiciona o item ao array do relacionamento N..N
    itensDoPedido.push({
        produto: nomeProduto,
        quantidade: quantidade,
        preco: precoUnitario,
        subtotal: subtotal
    });

    atualizarTabelaEValor();
});

function removerItem(index) {
    itensDoPedido.splice(index, 1);
    atualizarTabelaEValor();
}

function atualizarTabelaEValor() {
    const tbody = document.getElementById('tabelaItens');
    tbody.innerHTML = '';

    let total = 0;

    itensDoPedido.forEach((item, index) => {
        total += item.subtotal;

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${item.produto}</td>
            <td>${item.quantidade}</td>
            <td>R$ ${item.preco.toFixed(2)}</td>
            <td>R$ ${item.subtotal.toFixed(2)}</td>
            <td><button type="button" onclick="removerItem(${index})">Remover</button></td>
        `;
        tbody.appendChild(tr);
    });

    document.getElementById('valorTotal').innerText = total.toFixed(2);
}

// Evento ao enviar o formulário do Pedido
document.getElementById('formPedido').addEventListener('submit', function (e) {
    e.preventDefault();

    if (itensDoPedido.length === 0) {
        alert('Adicione pelo menos um produto ao pedido!');
        return;
    }

    alert('Pedido realizado com sucesso contendo ' + itensDoPedido.length + ' item(ns)!');
    
    // Reseta o estado
    itensDoPedido = [];
    atualizarTabelaEValor();
    this.reset();
});