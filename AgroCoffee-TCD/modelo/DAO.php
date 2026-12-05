<?php
/* ==========================================================================
 *  DAO.php
 *  Camada: MODELO -> DAO (classe base)
 *
 *  Todos os DAOs herdam desta classe (class ClienteDAO extends DAO).
 *  Ela guarda a conexão com o banco e trata os erros do mesmo jeito em
 *  todo o sistema:
 *    - o detalhe técnico (mensagem do MySQL, com o SQL) vai para o log do
 *      PHP (C:\xampp\php\logs\php_error_log), para quem mantém o sistema;
 *    - o usuário vê só uma frase simples, sem dados do banco (RNF10).
 * ========================================================================== */

require_once __DIR__ . "/ConnectionFactory.php";

abstract class DAO {

    protected $con;

    public function __construct() {
        $this->con = ConnectionFactory::getConnection();
    }

    // Para os métodos que só leem ou gravam: grava no log e mostra o aviso na tela.
    // Exemplo: $this->erro("cadastrar cliente", $ex);
    protected function erro($acao, PDOException $ex) {
        echo "<p class='erro'>" . $this->mensagemErro($acao, $ex) . "</p>";
    }

    // Para os métodos que devolvem a mensagem ao controlador (concluir, pagar...):
    // grava no log e devolve a frase para o controlador mostrar.
    // Exemplo: return $this->mensagemErro("concluir pedido", $ex);
    protected function mensagemErro($acao, PDOException $ex) {
        error_log("AgroCoffee - erro ao " . $acao . ": " . $ex->getMessage());
        return "Não foi possível " . $acao . ". Tente novamente ou fale com o administrador.";
    }
}
