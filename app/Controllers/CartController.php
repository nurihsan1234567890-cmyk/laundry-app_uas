<?php

namespace App\Controllers;

use App\Models\LaundryServiceModel;

class CartController extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url']);
    }

    // insert(): menambah item ke keranjang belanja
    public function insert()
    {
        $serviceId  = $this->request->getVar('service_id');
        $quantity   = $this->request->getVar('quantity') ?? 1;

        $model = new LaundryServiceModel();
        $service = $model->find($serviceId);

        $cart = session()->get('cart') ?? [];

        if (isset($cart[$serviceId])) {
            $cart[$serviceId]['quantity'] += $quantity;
        } else {
            $cart[$serviceId] = [
                'id'          => $service['id'],
                'name'        => $service['name'],
                'price'       => $service['price'],
                'quantity'    => $quantity,
                'unit'        => $service['unit'],
                'description' => $service['description']
            ];
        }

        session()->set('cart', $cart);
        return redirect()->back()->with('success', 'Layanan ditambahkan ke keranjang');
    }

    // update(): mengubah quantity barang/layanan yang dipesan
    public function update($id)
    {
        $quantity = $this->request->getVar('quantity');
        $cart     = session()->get('cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $quantity;
            session()->set('cart', $cart);
        }

        return redirect()->back()->with('success', 'Keranjang berhasil diupdate');
    }

    // total(): menghitung total
    public function total()
    {
        $cart   = session()->get('cart') ?? [];
        $total  = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return response()->setJSON(['total' => $total]);
    }

    // remove(): menghapus item dari cart
    public function remove($id)
    {
        $cart = session()->get('cart') ?? [];

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->set('cart', $cart);
        }

        return redirect()->back()->with('success', 'Item dihapus dari keranjang');
    }

    // destroy(): mengosongkan keranjang belanja
    public function destroy()
    {
        session()->remove('cart');
        return redirect()->back()->with('success', 'Keranjang belanja dikosongkan');
    }

    public function index()
    {
        $cart  = session()->get('cart') ?? [];
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart/index', [
            'cart'  => $cart,
            'total' => $total
        ]);
    }
}