<?php
class Mahasiswa {
 public function __construct(private string $nim,private string $nama,private string $programStudi){}
 public function ubahProgramStudi(string $baru):void{$this->programStudi=$baru;}
 public function tampilkanData():array{return ['NIM'=>$this->nim,'Nama'=>$this->nama,'Program Studi'=>$this->programStudi];}
}
