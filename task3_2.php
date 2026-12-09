<?php

declare(strict_types=1);

trait HtmlRenderTrait
{
    public function render(array $data): string
    {
        return implode("\n", array_map(fn(string $item): string => "<p>{$item}</p>", $data));
    }

    public function getFormat(): string
    {
        return 'HTML';
    }
}

trait PlainRenderTrait
{
    public function render(array $data): string
    {
        return implode("\n", $data);
    }

    public function getFormat(): string
    {
        return 'Plain text';
    }
}

trait IdentifiableTrait
{
    abstract public function getId(): int;

    public function getLabel(): string
    {
        return 'Объект #' . $this->getId();
    }
}

class Document
{
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        IdentifiableTrait::getLabel as private;
    }

    public function __construct(private int $id) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function printLabel(): void
    {
        echo $this->getLabel() . PHP_EOL;
    }
}

$doc = new Document(101);
$lines = ['Заголовок', 'Основной текст', 'Итог'];

$doc->printLabel();
echo 'ID документа: ' . $doc->getId() . PHP_EOL . PHP_EOL;

echo 'Основной формат (' . $doc->getFormat() . "):\n";
echo $doc->render($lines) . PHP_EOL . PHP_EOL;

echo 'Альтернативный формат (' . $doc->getPlainFormat() . "):\n";
echo $doc->renderPlain($lines) . PHP_EOL;

/*
 * 1. Почему без insteadof код не скомпилируется?
 *    В обоих трейтах есть методы render() и getFormat() с одинаковыми именами.
 *    PHP при сборке класса просто копирует код трейтов внутрь него и не знает, какую из двух версий выбрать,
 *    поэтому сразу падает с фатальной ошибкой конфликта имён. Оператор insteadof явно указывает, какой метод оставить.
 *
 * 2. Почему трейт может объявлять абстрактный метод, хотя сам не является классом?
 *    Трейт не работает сам по себе, он всегда встраивается в какой-то класс. Абстрактный метод в трейте —
 *    это условие для этого класса: трейт заранее предупреждает, что его методам понадобится getId(),
 *    и заставляет программиста реализовать его в классе.
 */
