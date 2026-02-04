<?php
class UsuarioController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // LISTAR: Retorna todos os baristas (sem a senha por segurança)
    public function listar() {
        return $this->pdo->query("SELECT id, nome, email, role FROM usuarios ORDER BY id DESC")
                         ->fetchAll(PDO::FETCH_ASSOC);
    }

    // CRIAR: Novo usuário com senha criptografada
    public function criar($data) {
        $senhaHash = password_hash($data['senha'], PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO usuarios (nome, email, senha, role) VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['nome'], 
            $data['email'], 
            $senhaHash, 
            $data['role'] ?? 'user'
        ]);
        
        return ["status" => "sucesso", "id" => $this->pdo->lastInsertId()];
    }

    // ATUALIZAR: Edita os dados e verifica se a senha foi alterada
    public function atualizar($id, $data) {
        // Se uma nova senha foi enviada, criptografamos. Se não, mantemos a atual.
        if (!empty($data['senha'])) {
            $senhaHash = password_hash($data['senha'], PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nome = ?, email = ?, senha = ?, role = ? WHERE id = ?";
            $params = [$data['nome'], $data['email'], $senhaHash, $data['role'], $id];
        } else {
            $sql = "UPDATE usuarios SET nome = ?, email = ?, role = ? WHERE id = ?";
            $params = [$data['nome'], $data['email'], $data['role'], $id];
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        
        return ["status" => "atualizado"];
    }

    // DELETAR: Remove o barista
    public function deletar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return ["status" => "removido"];
    }
}