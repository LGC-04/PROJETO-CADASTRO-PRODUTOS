<?php  

class usePDO {

	private $servername = "localhost";
	private $username = "root";
	private $password = "";
	private $dbname="meubanco";
	private $instance; 
	function getInstance(){
		if(empty($instance)){
			$instance = $this->connection();
		}
		return $instance;
	}

	private function connection(){
		try {
			$conn = new PDO("mysql:host=$this->servername;dbname=$this->dbname",$this->username,$this->password); //Criando um objeto PDO
			$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			return $conn;
		}
		catch(PDOException $e)
		{
			echo "Connection failed: " . $e->getMessage() . "<br>";
			if(strpos($e->getMessage(), "Unknown database 'meubanco'")){
				echo "Conexão nula, criando o banco pela primeira vez". "<br>";
				$conn = $this->createDB();
				return $conn;
			}
			else
				die("Connection failed: " . $e->getMessage() . "<br>");
		}
	}

	function createDB(){
		try{
			$cnx = new PDO("mysql:host=$this->servername", $this->username,$this->password);
    		$cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$sql = "CREATE DATABASE IF NOT EXISTS $this->dbname";
			$cnx->exec($sql);
			return $cnx;
		}
		catch(PDOException $e)
		{
			echo $sql . "<br>" . $e->getMessage();
		}
	}

	function createTable(){
		try{
			$cnx = $this->getInstance();
			$sql = "
					CREATE TABLE IF NOT EXISTS cadastro (
						id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY, 
						USUARIO VARCHAR(50) NOT NULL,
						SENHA VARCHAR(255) NOT NULL
					);

					CREATE TABLE IF NOT EXISTS fornecedores (
						id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
						NOME VARCHAR(45) NOT NULL,
						CIDADE VARCHAR(45) NOT NULL,
						ENDERECO VARCHAR(100) NOT NULL
					);
					
					CREATE TABLE IF NOT EXISTS produtos (
						id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
						NOME VARCHAR(45) NOT NULL,
						PRECO DECIMAL(10, 2) NOT NULL,
						RESUMO TEXT NOT NULL,
						FORNECEDOR_ID INT(6) UNSIGNED NOT NULL,
						CONSTRAINT FK_FORNECEDOR FOREIGN KEY (FORNECEDOR_ID) REFERENCES fornecedores(id)
					);
					
					CREATE TABLE IF NOT EXISTS cesta (
						cadastro_id INT(6) UNSIGNED NOT NULL,
						produto_id INT(6) UNSIGNED NOT NULL,
						PRIMARY KEY (cadastro_id, produto_id),
						CONSTRAINT FK_CADASTRO FOREIGN KEY (cadastro_id) REFERENCES cadastro(id),
						CONSTRAINT FK_PRODUTO FOREIGN KEY (produto_id) REFERENCES produtos(id)
					);";

			$cnx->exec($sql);
		}
		catch(PDOException $e)
		{
			echo $sql . "<br>" . $e->getMessage();
		}
	}

	
}
?>