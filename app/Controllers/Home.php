<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Home',
            'content' => view('default')
        ];
        return view('v_home', $data);
    }
    function produk(){
        $dataproduk = [
                [
                    'nama' => 'Buku',
                    'harga' => 10000,
                    'stok' => 10
                ],
                [
                    'nama' => 'Pensil',
                    'harga' => 5000,
                    'stok' => 20
                ],
                [
                    'nama' => 'Penghapus',
                    'harga' => 2000,
                    'stok' => 30
                ],
                [
                    'nama' => 'Penggaris',
                    'harga' => 3000,
                    'stok' => 40
                ]
            ];
        $data = [
            'title' => 'Produk',
            'content' => view('v_produk')
        ];
        return view('v_home', $data);
    }
    function keranjang(){
        $data = [
            'title' => 'Keranjang',
            'content' => view('v_keranjang')
        ];
        return view('v_home', $data);
    }
}
