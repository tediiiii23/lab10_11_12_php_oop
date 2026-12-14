<?php
class Produk {
 public function __construct(private string $kode,private string $nama,private int $harga,private int $stok){if($harga<0||$stok<0)throw new InvalidArgumentException('Nilai tidak boleh negatif');}
 public function ubahHarga(int $baru):void{if($baru<0)throw new InvalidArgumentException('Harga negatif');$this->harga=$baru;}
 public function tambahStok(int $jumlah):void{if($jumlah<0)throw new InvalidArgumentException('Jumlah negatif');$this->stok+=$jumlah;}
 public function tampilkanInfo():array{return ['Kode'=>$this->kode,'Nama'=>$this->nama,'Harga'=>'Rp'.number_format($this->harga,0,',','.'),'Stok'=>$this->stok];}
}
