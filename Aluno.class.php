<?php
class Aluno {
    private $id;
    private $rm;
    private $nome;
    private $email;
    private $cpf;
    private $pdo;

    public function conectar(){
        $dns    = "mysql:dbname=etimpwiiAluno;host=localhost";
        $dbUser = "root";
        $dbPass = "";

        try {
            $this->pdo = new PDO($dns, $dbUser, $dbPass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return true;
        } catch (PDOException $e) {
            echo "Erro na conexão: " . $e->getMessage();
            return false;
        }
    }

    public function cadastrar($rm, $nome, $email, $cpf){
        // Verifica se email já existe
        if($this->consultar($email)){
            echo "Email já cadastrado!";
            return false;
        }

        $sql = "INSERT INTO aluno (rm, nome, email, cpf) VALUES (:r, :n, :e, :c)";
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(":r", $rm);
        $stmt->bindValue(":n", $nome);
        $stmt->bindValue(":e", $email);
        $stmt->bindValue(":c", $cpf);

        return $stmt->execute();
    }

    public function consultar($email){
        $sql = "SELECT * FROM aluno WHERE email = :e";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":e", $email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
?>
