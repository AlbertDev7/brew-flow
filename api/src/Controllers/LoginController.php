<?php
class LoginController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function autenticar($data) {
        $email = $data['email'] ?? '';
        $senha = $data['senha'] ?? '';

        // Busca o usuário pelo e-mail
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica se o usuário existe e se a senha coincide com o hash
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Em um projeto real, aqui você geraria um Token JWT
            return [
                "status" => "sucesso",
                "usuario" => [
                    "id" => $usuario['id'],
                    "nome" => $usuario['nome'],
                    "role" => $usuario['role']
                ]
            ];
        }

        http_response_code(401);
        return ["erro" => "E-mail ou senha inválidos"];
    }
}