
<?php

class Game {

    public string $naam;
    public string $genre;
    private int $spelers;

    public function __construct(string $naam = '', string $genre = '', int $spelers = 0)
    {
        $this->naam = $naam;
        $this->genre = $genre;
        $this->spelers = $spelers;
    }

    public function spelerToevoegen(int $aantal): void
    {
        $this->spelers = $this->spelers + $aantal;
    }

    public function spelerVerwijderen(int $aantal): void
    {
        if ($this->spelers - $aantal >= 0) {
            $this->spelers = $this->spelers - $aantal;
        } else {
            $this->spelers = 0;
        }
    }

    public function getSpelers(): int
    {
        return $this->spelers;
    }

    public function gegevensGame()
    {
        return "<p>De game $this->naam is een $this->genre game en heeft $this->spelers spelers</p>";
    }
}

?>
