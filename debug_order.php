<?php
echo "=== ОТЛАДКА ПРОЦЕССА ЗАКАЗА ===\n\n";

class OrderDebug {
    private $steps = [];
    
    public function add_step($number, $action, $data = null) {
        $this->steps[] = [
            'number' => $number,
            'action' => $action,
            'data' => $data,
            'memory' => memory_get_usage()
        ];
        
        echo "🔧 ШАГ $number: $action\n";
        if ($data) {
            echo "   📊 Данные: " . print_r($data, true) . "\n";
        }
        echo "   💾 Память: " . number_format(memory_get_usage()) . " байт\n";
        echo "   ---\n";
    }
    
    public function process_order() {
        $this->add_step(1, "Инициализация заказа");
        
        $cart_items = [
            ['product' => 'Лак для ногтей', 'price' => 150, 'qty' => 2],
            ['product' => 'Крем для рук', 'price' => 200, 'qty' => 1],
            ['product' => 'Пилка', 'price' => 80, 'qty' => 3]
        ];
        
        $this->add_step(2, "Товары в корзине", $cart_items);
        
        // Расчет суммы
        $subtotal = 0;
        foreach ($cart_items as $item) {
            $item_total = $item['price'] * $item['qty'];
            $subtotal += $item_total;
            $this->add_step(3, "Расчет товара: {$item['product']}", [
                'цена' => $item['price'],
                'количество' => $item['qty'],
                'сумма' => $item_total
            ]);
        }
        
        $this->add_step(4, "Общая сумма корзины", ['subtotal' => $subtotal]);
        
        // Скидка
        $discount = $subtotal > 500 ? $subtotal * 0.1 : 0;
        $this->add_step(5, "Расчет скидки", [
            'порог' => 500,
            'скидка' => $discount
        ]);
        
        $total = $subtotal - $discount;
        $this->add_step(6, "Итоговая сумма", ['total' => $total]);
        
        $this->add_step(7, "Заказ оформлен");
        
        return $total;
    }
    
    public function show_summary() {
        echo "\n=== СВОДКА ОТЛАДКИ ===\n";
        echo "Всего шагов: " . count($this->steps) . "\n";
        echo "Использовано памяти: " . number_format(end($this->steps)['memory']) . " байт\n";
    }
}

// Запуск отладки
$debug = new OrderDebug();
$result = $debug->process_order();
$debug->show_summary();

echo "\n💰 ИТОГОВАЯ СУММА: $result руб.\n";
echo "🎉 ОТЛАДКА ЗАВЕРШЕНА УСПЕШНО!\n";
?>