<?php

declare(strict_types=1);

abstract class Figure
{
    abstract public function area(): float;
    abstract public function perimeter(): float;

    public function info(): string
    {
        return sprintf(
            '%s: S = %.2f, P = %.2f',
            static::class,
            $this->area(),
            $this->perimeter()
        );
    }

    public static function compareByArea(Figure $a, Figure $b): int
    {
        return $a->area() <=> $b->area();
    }
}

class Square extends Figure
{
    public function __construct(private float $side) {}

    public function area(): float
    {
        return $this->side ** 2;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}

class Triangle extends Figure
{
    public function __construct(
        private float $a,
        private float $b,
        private float $c
    ) {}

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }

    public function area(): float
    {
        // Считаем площадь по формуле Герона через полупериметр
        $p = $this->perimeter() / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }
}

class Circle extends Figure
{
    public function __construct(private float $radius) {}

    public function area(): float
    {
        return M_PI * ($this->radius ** 2);
    }

    public function perimeter(): float
    {
        return 2 * M_PI * $this->radius;
    }
}

// $fig = new Figure();
// Выдаст Fatal error: Cannot instantiate abstract class Figure.
// Абстрактный класс — это заготовка без реализации методов area() и perimeter(), поэтому создавать его объекты напрямую нельзя.

$figures = [
    new Square(5.0),
    new Triangle(3.0, 4.0, 5.0),
    new Circle(3.0),
    new Square(2.0),
];

usort($figures, [Figure::class, 'compareByArea']);

echo "Фигуры по возрастанию площади:\n";
foreach ($figures as $figure) {
    echo $figure->info() . PHP_EOL;
}
