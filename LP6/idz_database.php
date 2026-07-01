<?php
echo "<h2>Задание 4. Прокат товаров (Имитация на массивах)</h2>";

$rentals = [
    ['id' => 1, 'fio' => 'Иванов И.И.', 'passport' => '4500 123456', 'address' => 'г. Москва', 'product_name' => 'Велосипед', 'issue_date' => '2026-06-01', 'return_date' => '2026-06-05', 'daily_price' => 3.00],
    ['id' => 2, 'fio' => 'Петров П.П.', 'passport' => '4501 654321', 'address' => 'г. Томск', 'product_name' => 'Палатка', 'issue_date' => '2026-06-10', 'return_date' => '2026-06-12', 'daily_price' => 10.00],
    ['id' => 3, 'fio' => 'Сидоров С.С.', 'passport' => '4502 987654', 'address' => 'г. Омск', 'product_name' => 'Самокат', 'issue_date' => '2026-06-15', 'return_date' => '2026-06-20', 'daily_price' => 3.00]
];

// Меняем цену с 3 рублей на 5 рублей алгоритмически
foreach ($rentals as $key => $item) {
    if ($item['daily_price'] == 3.00) {
        $rentals[$key]['daily_price'] = 5.00;
    }
}
echo "<p style='color: green;'><b>Данные отредактированы!</b> Цена измена с 3 на 5 рублей.</p>";

echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>
<tr style='background-color: #f2f2f2;'><th>ID</th><th>ФИО</th><th>Паспорт</th><th>Адрес</th><th>Товар</th><th>Выдача</th><th>Возврат</th><th>Цена/сутки</th></tr>";
foreach ($rentals as $row) {
    echo "<tr><td>{$row['id']}</td><td>{$row['fio']}</td><td>{$row['passport']}</td><td>{$row['address']}</td><td>{$row['product_name']}</td><td>{$row['issue_date']}</td><td>{$row['return_date']}</td><td><b>{$row['daily_price']} руб.</b></td></tr>";
}
echo "</table>";
?>