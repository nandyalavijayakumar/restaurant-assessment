<?php

namespace App\Controllers;

class Cart extends BaseController
{
    private $products = [
        1 => ['name' => 'Item 1', 'price' => 10],
        2 => ['name' => 'Item 2', 'price' => 7.50],
        3 => ['name' => 'Item 3', 'price' => 5.00],
        4 => ['name' => 'Item 4', 'price' => 2.50],
        5 => ['name' => 'Item 5', 'price' => 3.00]
    ];

    public function index()
    {
        $session = session();

        return view('cart', [
            'products' => $this->products,
            'cart' => $session->get('cart') ?? []
        ]);
    }

    public function add($id)
    {
        $session = session();

        $cart = $session->get('cart') ?? [];

        if(isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'name' => $this->products[$id]['name'],
                'price' => $this->products[$id]['price'],
                'qty' => 1
            ];
        }

        $session->set('cart', $cart);

        return redirect()->to('/cart');
    }

    public function increase($id)
    {
        $session = session();

        $cart = $session->get('cart');

        $cart[$id]['qty']++;

        $session->set('cart', $cart);

        return redirect()->to('/cart');
    }

    public function decrease($id)
    {
        $session = session();

        $cart = $session->get('cart');

        if($cart[$id]['qty'] > 1) {
            $cart[$id]['qty']--;
        }

        $session->set('cart', $cart);

        return redirect()->to('/cart');
    }

    public function remove($id)
    {
        $session = session();

        $cart = $session->get('cart');

        unset($cart[$id]);

        $session->set('cart', $cart);

        return redirect()->to('/cart');
    }
}