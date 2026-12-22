<?php
namespace App\Controller;

use App\Entity\{Pembayaran, Transaksi};

class PembayaranController extends BaseController
{
    public function index(): void
    {
        $this->auth();
        $data = array_map(fn($p) => $p->toArray(), $this->em->getRepository(Pembayaran::class)->findAll());
        $this->ok($data);
    }

    public function show(int $id): void
    {
        $this->auth();
        $p = $this->em->find(Pembayaran::class, $id) ?? $this->fail('Tidak ditemukan', 404);
        $this->ok($p->toArray());
    }

    public function store(): void
    {
        $this->auth();
        $b = $this->body();

        // Support single object atau array
        $items = isset($b[0]) ? $b : [$b];

        $result = [];
        foreach ($items as $item) {
            $t = $this->em->find(Transaksi::class, $item['id_transaksi']) ?? $this->fail('Transaksi tidak ada', 404);
            if ($t->getStatus() !== 'aktif') $this->fail("Transaksi {$item['id_transaksi']} tidak aktif", 422);
            if ((float) $item['jumlah'] < (float) $t->getTotalHarga()) $this->fail('Jumlah kurang', 422);

            $pay = new Pembayaran();
            $pay->setTransaksi($t);
            $pay->setTanggalBayar(new \DateTime($item['tanggal_bayar']));
            $pay->setJumlah((string) $item['jumlah']);
            $pay->setMetode($item['metode_pembayaran']);
            $pay->setStatus('lunas');

            $t->setStatus('selesai');
            $t->getKendaraan()->setStatus('tersedia');

            $this->em->persist($pay);
            $result[] = $pay;
        }

        $this->em->flush();
        // toArray setelah flush, supaya id sudah terisi
        $this->ok(array_map(fn($pay) => $pay->toArray(), $result), count($result) . ' pembayaran berhasil', 201);
    }
}
