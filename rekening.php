<?php

declare(strict_types=1);

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo;
    private array $riwayat = [];

    public function __construct(
        string $nomor,
        string $pemilik,
        float $saldoAwal = 0
    ) {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
        $this->saldo = max(0, $saldoAwal);

        $this->riwayat[] = "Rekening dibuat dengan saldo Rp "
            . number_format($this->saldo, 0, ',', '.');
    }

    public function getNomor(): string
    {
        return $this->nomor;
    }

    public function getPemilik(): string
    {
        return $this->pemilik;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }

    public function transfer(
        Rekening $tujuan,
        float $jumlah
    ): bool {
        if ($jumlah <= 0) {
            $this->riwayat[] = "Transfer gagal: jumlah tidak valid.";
            return false;
        }

        if ($jumlah > $this->saldo) {
            $this->riwayat[] = "Transfer gagal: saldo tidak cukup.";
            return false;
        }

        if ($this === $tujuan) {
            $this->riwayat[] = "Transfer gagal: rekening tujuan sama.";
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayat[] = "Transfer Rp "
            . number_format($jumlah, 0, ',', '.')
            . " ke rekening " . $tujuan->nomor;

        $tujuan->riwayat[] = "Menerima transfer Rp "
            . number_format($jumlah, 0, ',', '.')
            . " dari rekening " . $this->nomor;

        return true;
    }
}
