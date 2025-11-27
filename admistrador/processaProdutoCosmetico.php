<?php
session_start();
// 1. Inclui o arquivo de conexão centralizado. A variável $conn será usada abaixo.
require_once 'conexao.php'; 

// Esta função foi REMOVIDA, pois vamos usar o sistema de $_SESSION.
// function redirecionarComMensagem($mensagem, $url) { ... }

// Verifica se a ação (salvar, atualizar, excluir) está sendo enviada
$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';

try {
    switch ($acao) {
        case 'salvar':
            $nome = $_POST['nome'];
            $preco = $_POST['preco'];
            $categoria = $_POST['categoria'];
            $descricao = $_POST['descricao'];

            // O preço pode vir com vírgula do formulário. Converte para ponto (padrão SQL).
            $preco_formatado = str_replace(',', '.', $preco);

            $sql = "INSERT INTO tb_produto (nome_produto, preco_produto, id_categoria, descricao_produto) 
                    VALUES (:nome, :preco, :categoria, :descricao)";
            $stmt = $conn->prepare($sql);
            
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':preco', $preco_formatado);
            $stmt->bindParam(':categoria', $categoria);
            $stmt->bindParam(':descricao', $descricao);
            $stmt->execute();
            
            // 2. Usando $_SESSION para mensagem de sucesso
            $_SESSION['sucesso'] = "Produto cadastrado com sucesso!";
            header("Location: listaProdutosCosmetico.php");
            exit;

        case 'atualizar':
            $id = $_POST['id'];
            $nome = $_POST['nome'];
            $preco = $_POST['preco'];
            $categoria = $_POST['categoria'];
            $descricao = $_POST['descricao'];

            $preco_formatado = str_replace(',', '.', $preco);

            $sql = "UPDATE tb_produto SET 
                    nome_produto = :nome, 
                    preco_produto = :preco, 
                    id_categoria = :categoria, 
                    descricao_produto = :descricao 
                    WHERE id_produto = :id";
            $stmt = $conn->prepare($sql);
            
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':preco', $preco_formatado);
            $stmt->bindParam(':categoria', $categoria);
            $stmt->bindParam(':descricao', $descricao);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // 2. Usando $_SESSION para mensagem de sucesso
            $_SESSION['sucesso'] = "Produto atualizado com sucesso!";
            header("Location: listaProdutosCosmetico.php");
            exit;

        case 'excluir':
            $id = $_GET['id'] ?? null;
            if ($id) {
                $sql = "DELETE FROM tb_produto WHERE id_produto = :id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();
                
                // 2. Usando $_SESSION para mensagem de sucesso
                $_SESSION['sucesso'] = "Produto excluído com sucesso!";
            }
            header("Location: listaProdutosCosmetico.php");
            exit;

        default:
            header("Location: listaProdutosCosmetico.php");
            exit;
    }
} catch(PDOException $e) {
    // 2. Usando $_SESSION para mensagem de ERRO
    $_SESSION['erro'] = "Erro ao processar produto: " . $e->getMessage();
    
    // Redireciona de volta para a lista ou formulário de edição/cadastro
    if ($acao == 'atualizar') {
        header("Location: editarProdutoCosmetico.php?id=" . ($_POST['id'] ?? ''));
    } else {
        header("Location: cadProdutoCosmetico.php");
    }
    exit;
}
$conn = null;
?>