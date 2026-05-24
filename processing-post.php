<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Результат обробки транзакції (POST)</title>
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
    .data-item p {
      margin-bottom: 10px;
      font-size: 1rem;
      color: #334155;
    }
    .data-item p strong {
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
      <a href="form-post.html" class="navbar-brand">← Назад до форми POST</a>
    </div>
  </nav>

  <main class="container py-5">
    <h1 class="mb-4">Результат обробки транзакції (POST)</h1>

    <div class="card mb-4">
      <div class="card-body p-4 data-item">
        <?php
          $firstName = $_POST["first_name"] ?? "";
          $lastName = $_POST["last_name"] ?? "";
          $email = $_POST["email"] ?? "";
          $payment = $_POST["payment"] ?? "";
          $comment = $_POST["comment"] ?? "";

          echo "<h2 class='h4 mb-4 font-weight-bold'>Отримані дані транзакції</h2>";
          echo "<p><strong>Ім'я:</strong> " . htmlspecialchars($firstName) . "</p>";
          echo "<p><strong>Прізвище:</strong> " . htmlspecialchars($lastName) . "</p>";
          echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
          echo "<p><strong>Форма оплати:</strong> " . htmlspecialchars($payment) . "</p>";
          echo "<p class='mb-0'><strong>Коментар:</strong> " . nl2br(htmlspecialchars($comment)) . "</p>";

          $fileName = "data.txt";
          $record = "------------------------------" . PHP_EOL;
          $record .= "Дата: " . date("Y-m-d H:i:s") . PHP_EOL;
          $record .= "Ім'я: " . $firstName . PHP_EOL;
          $record .= "Прізвище: " . $lastName . PHP_EOL;
          $record .= "Email: " . $email . PHP_EOL;
          $record .= "Форма оплати: " . $payment . PHP_EOL;
          $record .= "Коментар: " . $comment . PHP_EOL;
          $record .= PHP_EOL;

          $result = file_put_contents($fileName, $record, FILE_APPEND | LOCK_EX);

          if ($result !== false) {
            echo "<div class='alert alert-success mt-4 border-0 shadow-sm'>Дані транзакції успішно записано у системний лог.</div>";
          } else {
            echo "<div class='alert alert-danger mt-4 border-0 shadow-sm'>Помилка: не вдалося зберегти дані.</div>";
          }
        ?>
      </div>
    </div>

    <div class="card">
      <div class="card-body p-4">
        <h2 class="h4 mb-3 font-weight-bold">Поточний вміст сховища логів (data.txt)</h2>
        <pre><?php
          if (file_exists("data.txt")) {
            echo htmlspecialchars(file_get_contents("data.txt"));
          } else {
            echo "Файл логів ще не ініціалізовано.";
          }
        ?></pre>
      </div>
    </div>
  </main>

</body>
</html>