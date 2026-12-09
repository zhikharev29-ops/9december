<?php

declare(strict_types=1);

trait DiscountableTrait
{
    private float $discountPercent = 0;

    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 90) {
            throw new InvalidArgumentException('Скидка должна быть от 0 до 90%');
        }

        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string
    {
        return sprintf(
            'Скидка %.0f%%: %.2f руб. → %.2f руб.',
            $this->discountPercent,
            $this->getBasePrice(),
            $this->getFinalPrice()
        );
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(
        private string $title,
        private float $price
    ) {}

    public function getBasePrice(): float
    {
        return $this->price;
    }

    public function getTitle(): string
    {
        return $this->title;
    }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(
        private string $plan,
        private float $monthlyPrice,
        private int $months
    ) {}

    public function getBasePrice(): float
    {
        return $this->monthlyPrice * $this->months;
    }

    public function getPlan(): string
    {
        return $this->plan;
    }
}

$course = new Course('PHP ООП', 1000.0);
$course->setDiscount(15);
echo "Курс «{$course->getTitle()}»: " . $course->getDiscountInfo() . PHP_EOL;

$sub = new Subscription('Базовый', 500.0, 12);
$sub->setDiscount(25);
echo "Подписка «{$sub->getPlan()}»: " . $sub->getDiscountInfo() . PHP_EOL . PHP_EOL;

// Проверка неверной скидки
try {
    $course->setDiscount(95);
} catch (InvalidArgumentException $e) {
    echo 'Ошибка: ' . $e->getMessage() . PHP_EOL . PHP_EOL;
}

// Проверяем подключение трейта
echo 'Трейты Course: ' . implode(', ', class_uses($course)) . PHP_EOL;
echo 'Трейты Subscription: ' . implode(', ', class_uses($sub)) . PHP_EOL;
