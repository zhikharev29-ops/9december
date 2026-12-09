<?php

declare(strict_types=1);

interface ValidatorInterface
{
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface
{
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface
{
    private string $errorMessage = '';

    public function __construct(private int $minLength) {}

    public function getName(): string
    {
        return "Минимальная длина ({$this->minLength})";
    }

    public function validate(mixed $value): bool
    {
        $this->errorMessage = '';

        if (!is_string($value)) {
            $this->errorMessage = 'значение не является строкой';
            return false;
        }

        if (mb_strlen($value) < $this->minLength) {
            $this->errorMessage = "длина меньше {$this->minLength} символов";
            return false;
        }

        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $errorMessage = '';

    public function __construct(
        private int|float $min,
        private int|float $max
    ) {}

    public function getName(): string
    {
        return "Диапазон [{$this->min}..{$this->max}]";
    }

    public function validate(mixed $value): bool
    {
        $this->errorMessage = '';

        if (!is_int($value) && !is_float($value)) {
            $this->errorMessage = 'значение не является числом';
            return false;
        }

        if ($value < $this->min || $value > $this->max) {
            $this->errorMessage = "число {$value} не входит в диапазон [{$this->min}, {$this->max}]";
            return false;
        }

        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $errorMessage = '';

    public function getName(): string
    {
        return 'Формат Email';
    }

    public function validate(mixed $value): bool
    {
        $this->errorMessage = '';

        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->errorMessage = 'некорректный адрес почты';
            return false;
        }

        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }
}

function runValidation(array $validators, mixed $value): bool
{
    echo "Проверка значения '{$value}':\n";
    $allValid = true;

    foreach ($validators as $validator) {
        if ($validator->validate($value)) {
            echo "  {$validator->getName()}: пройдено\n";
        } else {
            $allValid = false;
            echo "  {$validator->getName()}: ошибка ({$validator->getErrorMessage()})\n";
        }
    }

    echo 'Результат: ' . ($allValid ? 'данные корректны' : 'есть ошибки') . "\n\n";
    return $allValid;
}

// 1. Логин (мин. 5 символов)
$loginValidators = [new MinLengthValidator(5)];
runValidation($loginValidators, 'alex_dev');
runValidation($loginValidators, 'bob');

// 2. Возраст (18–99)
$ageValidators = [new RangeValidator(18, 99)];
runValidation($ageValidators, 25);
runValidation($ageValidators, 15);

// 3. Почта
$emailValidators = [new MinLengthValidator(6), new EmailValidator()];
runValidation($emailValidators, 'student@mail.ru');
runValidation($emailValidators, 'bad-email');
