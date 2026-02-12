<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Admin extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    // Menu Dashboard
    public function dashboard()
    {
        $data = [
            'title'        => 'Dashboard Admin',
            'totalProduk'  => $this->productModel->countAllResults()
        ];

        return view('admin/dashboard', $data);
    }

    // List Produk
    public function index()
    {
        $data = [
            'title'   => 'Data Produk',
            'produk'  => $this->productModel->findAll()
        ];

        return view('admin/produk_index', $data);
    }

    // Form Tambah
    public function create()
    {
        $data = [
            'title' => 'Tambah Produk'
        ];

        return view('admin/produk_form', $data);
    }

    // Simpan data baru
    public function store()
    {
        $file = $this->request->getFile('gambar');
        $path = '';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'thumbnail', $newName);
            $path = 'thumbnail/' . $newName;
        }

        $this->productModel->save([
            'thumbnail'   => $path,
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori'    => $this->request->getPost('kategori'),
            'harga'       => $this->request->getPost('harga'),
        ]);

        return redirect()->to('/produk');
    }

    // Form Edit
    public function edit($id)
    {
        $produk = $this->productModel->find($id);

        if (!$produk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan');
        }

        $data = [
            'title'  => 'Edit Produk',
            'produk' => $produk
        ];

        return view('admin/produk_form', $data);
    }

    // Update data
    public function update($id)
    {
        $file = $this->request->getFile('gambar');
        $path = $this->request->getPost('link_gambar_lama') ?? '';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'thumbnail', $newName);
            $path = 'thumbnail/' . $newName;
        }

        $this->productModel->update($id, [
            'thumbnail'   => $path,
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori'    => $this->request->getPost('kategori'),
            'harga'       => $this->request->getPost('harga'),
        ]);

        return redirect()->to('/produk');
    }

    // Hapus data
    public function delete($id)
    {
        $this->productModel->delete($id);
        return redirect()->to('/produk');
    }
}