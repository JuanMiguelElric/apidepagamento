<?php 
    class DatabaseLibrary
    {
        //criar primeiro um leitor de arquivos
        protected $nome_db ="";
        protected $host="";
        protected $user="";
        protected $senha="";
        
        public function Ficheiro(){
          $nome_ficheiro = "./.env";

            if (file_exists($nome_ficheiro)) {
                $linhas = file($nome_ficheiro, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);


                $variaveis = [];
                foreach ($linhas as $linha) {
                    if (strpos(trim($linha), '#') === 0) continue; // Ignorar comentários

                    list($chave, $valor) = explode('=', $linha, 2);
                    $variaveis[trim($chave)] = trim($valor);

                }

                    $this->set_DB(
                        $variaveis['DATABASE'] ?? '',
                        $variaveis['SERVER'] ?? '',
                        $variaveis['USER'] ?? '',
                        $variaveis['SENHA'] ?? ''
                    );

                 
            } else {
                echo "Não foi possível abrir o ficheiro";
            }

        }
        public function set_DB($nome_db, $server, $user, $pss){
            $this->nome_db = $nome_db;
            $this->host = $server;
            $this->user = $user;
            $this->senha = $pss;

        }

        public function get_ConexaoDB(){
            $con = new mysqli($this->host, $this->user, $this->senha, $this->nome_db);

            if ($con->connect_error) {
                die("Falha na conexão: " . $con->connect_error);
            }

            return $con;
        }

    }
?>