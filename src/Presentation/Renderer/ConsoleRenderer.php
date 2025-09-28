<?php

declare(strict_types=1);

namespace Kamalo\BookStore\Presentation\Renderer;

/**
 * Рендерер для вывода результатов в консоль.
 *
 * Форматирует и отображает список книг, найденных приложением,
 * в виде таблицы с основными данными: SKU, название, категория,
 * цена, количество и адреса магазинов.
 */
class ConsoleRenderer
{
    private const ALIGN_LEFT = 'left';
    private const ALIGN_RIGHT = 'right';

    private const ALIGNS = [
        'sku' => self::ALIGN_LEFT,
        'title' => self::ALIGN_LEFT,
        'category' => self::ALIGN_LEFT,
        'price' => self::ALIGN_RIGHT,
        'addresses' => self::ALIGN_LEFT
    ];

    private const WIDTHS = [
        'sku' => 10,
        'title' => 50,
        'category' => 20,
        'price' => 10,
        'addresses' => 30
    ];

    /**
     * Выводит список книг в табличном формате в консоль.
     *
     * Каждая книга отображается в строке таблицы согласно заданным ширинам и правилам выравнивания.
     * Если список пуст, выводится сообщение "Ничего не найдено.".
     *
     * @param Book[] $books Массив книг для отображения
     *
     * @return void
     */
    public function render(array $books): void
    {
        if (empty($books)) {
            echo "Ничего не найдено.\n";
            return;
        }

        $this->renderHeader();

        foreach ($books as $book) {
            $this->renderRow([
                'sku' => (string)$book->getSku()->getValue(),
                'title' => $book->getTitle(),
                'category' => $book->getCategory(),
                'price' => (string)$book->getPrice(),
                'addresses' => $book->getStocks()->getAddressesAsString("; ")
            ]);
        }
    }

    private function renderHeader(): void
    {
        $this->renderRow([
            'sku' => 'SKU',
            'title' => 'Заголовок',
            'category' => 'Категория',
            'price' => 'Цена',
            'addresses' => 'Адреса магазинов'
        ]);

        $this->renderLine();
    }

    private function renderLine(): void
    {
        $lineLength = array_sum(
            array_map(
                fn($width) => $width + 4,
                self::WIDTHS
            )
        );

        echo str_repeat('-', $lineLength) . PHP_EOL;
    }

    private function renderRow(array $columns): void
    {
        foreach ($columns as $column => $value) {
            echo $this->formatCell($value, self::WIDTHS[$column], self::ALIGNS[$column]);
        }

        echo PHP_EOL;
    }

    private function formatCell(string $value, int $width, string $align = 'left'): string
    {
        return $this->addBorder(
            $this->addPadding(
                $this->trimCellValue(
                    $this->normalizeCellValue($value),
                    $width
                ),
                $width,
                $align
            )
        );
    }

    private function normalizeCellValue(string $value): string
    {
        $value = preg_replace('/\s+/u', ' ', $value);
        return trim($value);
    }

    private function trimCellValue(string $value, int $width): string
    {
        if (mb_strlen($value) > $width) {
            return mb_substr($value, 0, $width - 3) . '...';
        }

        return $value;
    }

    private function addPadding(string $value, int $width, string $align = 'left'): string
    {
        $length = mb_strlen($value);

        if ($length >= $width) {
            return $value;
        }

        $padding = $width - $length;

        if ($align === self::ALIGN_RIGHT) {
            return str_repeat(' ', $padding) . $value;
        }

        return $value . str_repeat(' ', $padding);
    }

    private function addBorder(string $value): string
    {
        return '| ' . $value . ' |';
    }
}
