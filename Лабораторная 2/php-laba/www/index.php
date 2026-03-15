<?php
// Файл для хранения данных
$csv_file = 'cars.csv';

// Создание CSV файл с заголовками, если его нет
if (!file_exists($csv_file)) {
    $headers = ['Марка', 'Модель', 'Год', 'Цена'];
    $fp = fopen($csv_file, 'w');
    fputcsv($fp, $headers);
    fclose($fp);
}

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Берём данные из формы
    $brand = $_POST['brand'] ?? '';
    $model = $_POST['model'] ?? '';
    $year = $_POST['year'] ?? '';
    $price = $_POST['price'] ?? '';
    
    // Добавление в CSV
    $fp = fopen($csv_file, 'a');
    fputcsv($fp, [$brand, $model, $year, $price]);
    fclose($fp);
    
    // Перенаправление, чтобы не было повторной отправки при обновлении
    header('Location: index.php?success=1');
    exit;
}

// Чтение всех записей из CSV
$cars = [];
if (file_exists($csv_file)) {
    $fp = fopen($csv_file, 'r');
    
    // Читаем первую строку
    $first_line = fgetcsv($fp);
    
    // Проверка, является ли первая строка заголовками
    // Если первый элемент не "Марка", значит это данные
    if ($first_line && $first_line[0] === 'Марка') {
        // Это заголовки - пропуск и читение данные
        while ($row = fgetcsv($fp)) {
            $cars[] = $row;
        }
    } else {
        // Это данные! Добавление первой строки в массив
        if ($first_line) {
            $cars[] = $first_line;
        }
        // И чтение остальных
        while ($row = fgetcsv($fp)) {
            $cars[] = $row;
        }
    }
    fclose($fp);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Автосалон - Лабораторная 2</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
        h1 { color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #45a049; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #4CAF50; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚗 Автосалон - Добавление автомобиля</h1>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="success">✅ Автомобиль успешно добавлен!</div>
        <?php endif; ?>
        
        <!-- Форма добавления -->
        <form method="POST">
            <div class="form-group">
                <label>Марка:</label>
                <input type="text" name="brand" required placeholder="Например: Toyota">
            </div>
            
            <div class="form-group">
                <label>Модель:</label>
                <input type="text" name="model" required placeholder="Например: Camry">
            </div>
            
            <div class="form-group">
                <label>Год выпуска:</label>
                <input type="number" name="year" required min="1900" max="2026" placeholder="2020">
            </div>
            
            <div class="form-group">
                <label>Цена ($):</label>
                <input type="number" name="price" required min="0" placeholder="15000">
            </div>
            
            <button type="submit">➕ Добавить автомобиль</button>
        </form>
        
        <hr>
        
        <h2>📋 Список автомобилей (<?= count($cars) ?>)</h2>
        
        <?php if (empty($cars)): ?>
            <p>Пока нет добавленных автомобилей. Добавьте первый!</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Марка</th>
                    <th>Модель</th>
                    <th>Год</th>
                    <th>Цена ($)</th>
                </tr>
                <?php foreach ($cars as $car): ?>
                <tr>
                    <td><?= htmlspecialchars($car[0]) ?></td>
                    <td><?= htmlspecialchars($car[1]) ?></td>
                    <td><?= htmlspecialchars($car[2]) ?></td>
                    <td><?= htmlspecialchars($car[3]) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
        
        <p><small>Данные хранятся в файле <code>cars.csv</code></small></p>
    </div>
</body>
</html>