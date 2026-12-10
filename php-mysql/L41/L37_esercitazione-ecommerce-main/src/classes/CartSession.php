<?php

class CartSession
{

    static public function setupCart(){
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}
    static public function addToCart(int $id)
    {
        CartSession::setupCart();

        if (!isset($_SESSION['cart'][$id])) {

            $_SESSION['cart'][$id] = 1;
        } else {
            $_SESSION['cart'][$id]++;
        }
    }

    static public function removeFromCart(int $id)
    {

        if (!$_SESSION['cart'][$id]) {

            return;
        }


        if ($_SESSION['cart'][$id] > 1) {
            $_SESSION['cart'][$id]--;
        } else {
            unset($_SESSION['cart'][$id]);
        }


    }


    static public function getCart(){
        return $_SESSION['cart'];
    }


    static public function emptyCart()
    {
        $_SESSION['cart'] = [];
    }

}