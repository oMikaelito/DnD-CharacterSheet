<?php
class Personagem {
    public $nome;
    public $classe;
    public $raca;
    public $atributos;
    public $pontos_de_vida;

    public function __construct($nome, Classe $classe, Raca $raca, Atributos $atributos) {
        $this->nome = $nome;
        $this->classe = $classe;
        $this->raca = $raca;
        $this->atributos = $atributos;
        $this->aplicarBonusRaciais();
        $this->pontos_de_vida = $this->classe->calcularPontosDeVida($this->modificador($this->atributos->constituicao));
    }

    public function aplicarBonusRaciais() {
        $bonus = $this->raca->bonusRaciais();
        foreach ($bonus as $atributo => $valor) {
            $this->atributos->$atributo += $valor;
        }
    }

    public function modificador($valor) { 
        return floor(($valor - 10) / 2);
    }

    public function exibirModificadores() {
        $modificadores = [];
        foreach (get_object_vars($this->atributos) as $atributo => $valor) {
            $modificadores[] = strtoupper(substr($atributo, 0, 3)) . ": " . $this->modificador($valor);
        }
        return implode(" ", $modificadores);
    }

    public function __toString() {
        return "__________________________________________________________________" . "\n" .
               "| Nome: " . $this->nome . "\n" .
               "| Classe: " . $this->classe->getNome() . "\n" .
               "| Raça: " . $this->raca->getNome() . "\n" .
               "| Atributos: " . $this->atributos . "\n" .
               "| Modificadores: " . $this->exibirModificadores() . "\n" .
               "| Pontos de Vida: " . $this->pontos_de_vida . "\n".
               "__________________________________________________________________";
    }
}
