<?php

class ProdukCokelat
{
    public const PPN = 0.11;

    protected string $nama;
    private float $hargaDasar;
    private int $stok;
    private string $varianCokelat;
    private int $beratGram;

    public function __construct(
        string $nama,
        float $hargaDasar,
        int $stok,
        string $varianCokelat,
        int $beratGram
    ) {
        $this->nama = trim($nama) !== '' ? trim($nama) : 'produk belum diberi nama';
        $this->setHargaDasar($hargaDasar);
        $this->setStok($stok);
        $this->varianCokelat = trim($varianCokelat) !== '' ? trim($varianCokelat) : 'Dark Chocolate';
        $this->beratGram = max(0, $beratGram);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getHargaDasar(): float
    {
        return $this->hargaDasar;
    }

    public function setHargaDasar(float $hargaDasar): void
    {
        $this->hargaDasar = max(0, $hargaDasar);
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function setStok(int $stok): void
    {
        $this->stok = max(0, $stok);
    }

    public function getVarianCokelat(): string
    {
        return $this->varianCokelat;
    }

    public function getBeratGram(): int
    {
        return $this->beratGram;
    }

    public function tambahStok(int $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }
        $this->stok += $jumlah;
        return true;
    }

    public function kurangiStok(int $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->stok) {
            return false;
        }
        $this->stok -= $jumlah;
        return true;
    }

    public function hitungHargaDenganPpn(): float
    {
        return $this->hargaDasar + ($this->hargaDasar * self::PPN);
    }

    public function hitungHargaAkhir(): float
    {
        return $this->hitungHargaDenganPpn();
    }

    public function toArray(): array
    {
        return [
            'nama' => $this->nama,
            'hargaDasar' => $this->hargaDasar,
            'stok' => $this->stok,
            'varianCokelat' => $this->varianCokelat,
            'beratGram' => $this->beratGram,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['nama'] ?? 'Cokelat'),
            (float) ($data['hargaDasar'] ?? 0),
            (int) ($data['stok'] ?? 0),
            (string) ($data['varianCokelat'] ?? 'Dark Chocolate'),
            (int) ($data['beratGram'] ?? 0)
        );
    }

    public function __destruct()
    {
       
    }
}