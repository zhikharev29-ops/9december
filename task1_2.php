<?php

declare(strict_types=1);

abstract class Product
{
    public function __construct(
        protected string $title,
        protected float $price
    ) {}

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
    }
}

class Book extends Product
{
    public function getCategory(): string
    {
        return 'Книги';
    }

    public function getDeliveryCost(): float
    {
        return $this->price >= 1000.0 ? 0.0 : 300.0;
    }
}

class Appliance extends Product
{
    public function getCategory(): string
    {
        return 'Бытовая техника';
    }

    public function getDeliveryCost(): float
    {
        // 5% от цены, но не меньше 500 руб.
        return max(500.0, $this->price * 0.05);
    }
}

class DigitalProduct extends Product
{
    public function getCategory(): string
    {
        return 'Цифровой товар';
    }

    public function getDeliveryCost(): float
    {
        return 0.0;
    }
}

function printCart(array $products): void
{
    $totalCartSum = 0.0;

    foreach ($products as $product) {
        $total = $product->getTotalPrice();
        $totalCartSum += $total;

        echo sprintf(
            "%s (%s) | Цена: %.2f руб. | Доставка: %.2f руб. | Итого: %.2f руб.\n",
            $product->getTitle(),
            $product->getCategory(),
            $product->getPrice(),
            $product->getDeliveryCost(),
            $total
        );
    }

    echo sprintf("\nОбщая сумма корзины: %.2f руб.\n", $totalCartSum);
}

$cart = [
    new Book('Чистый код', 850.0),
    new Appliance('Холодильник', 45000.0),
    new DigitalProduct('Подписка на курс', 5000.0),
];

printCart($cart);
