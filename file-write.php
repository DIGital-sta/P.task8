<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Потокове збереження даних та файлова система</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8fafc;
      color: #0f172a;
    }
    .navbar {
      background-color: #ffffff !important;
      border-bottom: 1px solid #e2e8f0;
    }
    .navbar-brand {
      color: #4f46e5 !important;
      font-weight: 500;
      font-size: 0.95rem;
    }
    .card {
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    h1 {
      font-size: 1.8rem;
      font-weight: 700;
      color: #0f172a;
    }
    pre {
      background-color: #f1f5f9 !important;
      color: #334155 !important;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 16px;
      font-size: 0.9rem;
      max-height: 250px;
      overflow-y: auto;
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-light">
    <div class="container">
      <a href="index.html" class="navbar-brand">← Назад до панелі управління</a>
    </div>
  </nav>

  <main class="container py-5">
    <h1 class="mb-4">Потокове збереження даних та файлова система</h1>

    <div class="card mb-4">
      <div class="card-body p-4">
        <?php
          $fileName = "data.txt";
          $currentDate = date("Y-m-d H:i:s");
          $text = "Автоматичний запис системи: " . $currentDate . PHP_EOL;

          $file = fopen($fileName, "a+");

          if ($file) {
            fwrite($file, $text);
            fclose($file);

            echo "<div class='alert alert-success border-0 shadow-sm mb-4'>Службовий рядок успішно записано у файл data.txt.</div>";
          } else {
            echo "<div class='alert alert-danger border-0 shadow-sm mb-4'>Помилка: не вдалося відкрити файл для запису.</div>";
          }
        ?>

        <h2 class="h4 mb-3 font-weight-bold">Вміст текстового сховища (data.txt)</h2>
        <pre><?php
          if (file_exists($fileName)) {
            echo htmlspecialchars(file_get_contents($fileName));
          } else {
            echo "Файл поки що порожній або не ініціалізований.";
          }
        ?></pre>
      </div>
    </div>
  </main>

</body>
</html>