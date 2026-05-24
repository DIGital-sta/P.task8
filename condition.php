<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Керування логікою та розгалуження</title>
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
  </style>
</head>
<body>

  <nav class="navbar navbar-light">
    <div class="container">
      <a href="index.html" class="navbar-brand">← Назад до панелі управління</a>
    </div>
  </nav>

  <main class="container py-5">
    <h1 class="mb-4">Керування логікою та розгалуження</h1>

    <div class="card">
      <div class="card-body p-4">
        <?php
          $score = 82;

          echo "<h2 class='h4 mb-3 font-weight-bold'>Результат успішності</h2>";
          echo "<p class='mb-3'>Кількість набраних балів: <strong class='text-primary'>$score</strong> з 100</p>";

          if ($score >= 90) {
            echo "<div class='alert alert-success border-0 shadow-sm'>Оцінка: відмінно</div>";
          } elseif ($score >= 75) {
            echo "<div class='alert alert-primary border-0 shadow-sm'>Оцінка: добре</div>";
          } elseif ($score >= 60) {
            echo "<div class='alert alert-warning border-0 shadow-sm'>Оцінка: задовільно</div>";
          } else {
            echo "<div class='alert alert-danger border-0 shadow-sm'>Оцінка: незадовільно</div>";
          }
        ?>
      </div>
    </div>
  </main>

</body>
</html>