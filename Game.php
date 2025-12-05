<?php
class Game {
    private array $soalList;
    private int $index;

    //fungsi constructor menerima array soal dari luar class lalu di randomize per level dan index dimulai dari 0
    public function __construct(array $soalList) {
        $this->soalList = $this->randomizePerLevel($soalList);
        $this->index = 0;
    }

    // method getter untuk mengambil data soal, jika soal habis maka return null
    public function getSoal(): ?array {
        return $this->soalList[$this->index] ?? null;
    }

    //method getter untuk mengambil nilai index, karena modifier index private jadi gakbisa diakses dari luar class
    public function getIndex(): int {
        return $this->index;
    }

    //untuk cek jawaban dengan return boolean, jika benar index di increament 
    public function cekJawaban(string $jawab): bool {
        $current = $this->soalList[$this->index];
        if ($jawab === $current['jawaban']) {
            $this->index++;
            return true;
        }
        return false;
    }

    //method mengecek apakah masih ada soal yang harus dijawab
    public function isGameOver(): bool {
        return $this->index >= count($this->soalList);
    }

    //method reset game ketika player salah menjawab atau ingin mengulang
    public function resetGame(): void {
        $this->index = 0;
        $this->soalList = $this->randomizePerLevel($this->soalList);
    }

    // Randomisasi soal per level
    private function randomizePerLevel(array $soalList): array {
        $levels = [];
        foreach ($soalList as $soal) {
            $levels[$soal['level']][] = $soal;
        }

        $result = [];
        ksort($levels); // pastikan level urut: 1,2,3,4
        foreach ($levels as $levelSoal) {
            shuffle($levelSoal); // acak soal di tiap level
            $result = array_merge($result, $levelSoal);
        }

        return $result;
    }
}
