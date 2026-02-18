<?php

class Company{
    public $nomeAzienda;
    public $location;
    public $employees;
    public $spesaMensile;

    private static array $registro = [];

    public function __construct($_nomeAzienda, $_location , $_employees, $_spesaMensile){
    $this->nomeAzienda = $_nomeAzienda;
    $this->location = $_location;
    $this->employees = $_employees;
    $this->spesaMensile = $_spesaMensile;
    self::$registro[] = $this;
    }

    public function presentazione(){
        if ($this->employees >= 1) {
            echo "L'ufficio $this->nomeAzienda con sede in $this->location ha ben $this->employees dipendenti \n";
        }elseif ($this->employees == 0) {
            echo "L'ufficio $this->nomeAzienda con sede in $this->location non ha dipendenti \n";
        }
    }

    public function spesaAnnuale(){
        return $this->spesaMensile * 12;
    }

    public function StampaSpesaAnnuale(){
        echo "La spesa annuale di $this->nomeAzienda è di: {$this->spesaAnnuale()} \n";
    }

    public static function totaleAssolutoSpeseAnnue(){
        $somma = 0;
        foreach (self::$registro as $azienda) {
            $somma += $azienda->spesaAnnuale();
        }
        return $somma;
    }

    public static function stampaTotaleAssolutoSpeseAnnue(): void {
        $totale = self::totaleAssolutoSpeseAnnue();
        echo "TOTALE ASSOLUTO SPESE ANNUE (tutte le aziende): " . $totale ." €\n";
    }
    
}

class Azienda extends Company{

    public array $aziende = [];

    public function __construct() {}

    public function aggiungiAzienda(Company $azienda){
        $this->aziende[] = $azienda;
    }

    public function totaleSpese(){
        $somma = 0;
        foreach ($this->aziende as $azienda) {
            $somma += $azienda->spesaAnnuale();
        }
        return $somma;
    }

    public function stampaReport(){
        foreach ($this->aziende as $azienda) {
            $azienda->presentazione();
            $azienda->StampaSpesaAnnuale();
            echo "-----------------\n";
        }
        echo "TOTALE SPESE ANNUE DI TUTTE LE AZIENDE: {$this->totaleSpese()}\n";
    }
}
$aulab = new Company("Aulab", "Italia", 46, 4900);
$polar = new Company("Polar", "Venezuela", 30000, 2346545);
$guinness = new Company("Guinness", "Irlanda", 28000, 254352);
$filipposrl = new Company("Filippo S.r.l", "Italia", 0, 50);
$nestle = new Company("Nestlè", "Svizzera", 270000, 57892345);

$lista = new Azienda();
$lista->aggiungiAzienda($aulab);
$lista->aggiungiAzienda($polar);
$lista->aggiungiAzienda($guinness);
$lista->aggiungiAzienda($filipposrl);
$lista->aggiungiAzienda($nestle);

$lista->stampaReport();
Company::stampaTotaleAssolutoSpeseAnnue();