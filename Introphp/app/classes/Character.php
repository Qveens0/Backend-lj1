<?php

class Character {

    public string $naam;
    private int $levens;
    public int $munten;

    public function __construct(string $naam = '', int $levens = 0, int $munten = 0)
    {
        $this->naam = $naam;
        $this->levens = $levens;
        $this->munten = $munten;
    }

    public function gegevensCharacter()
    {
        return "<p>De character $this->naam heeft $this->levens levens en $this->munten munten</p>";
    }

    public function setLevens(int $levens): void
    {
        if ($levens > 0) {
            $this->levens = $levens;
        }
    }

    public function getLevens(): int
    {
        return $this->levens;
    }

    public function veranderLevens(int $aantal): void
    {
        if ($this->levens + $aantal >= 0) {
            $this->levens = $this->levens + $aantal;
        } else {
            $this->levens = 0;
        }
    }

    public function veranderMunten(int $aantal): void
    {
        if ($this->munten + $aantal >= 0) {
            $this->munten = $this->munten + $aantal;
        } else {
            $this->munten = 0;
        }
    }
}

?>
