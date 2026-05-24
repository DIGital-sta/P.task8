<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Автоматизація та циклічні алгоритми</title>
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
    .list-group-item {
      border-color: #f1f5f9;
      color: #334155;
    }
    .list-group-item:first-child {
      border-top-left-radius: 8px;
      border-top-right-radius: 8px;
    }
    .list-group-item:last-child {
      border-bottom-left-radius: 8px;
      border-bottom-right-radius: 8px;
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
    <h1 class="mb-4">Автоматизація та циклічні алгоритми</h1>

    <div class="card">
      <div class="card-body p-4">
        <h2 class="h4 mb-4 font-weight-bold">Динамічне виведення елементів списку (1-10)</h2>

        <ul class="list-group">
          <?php
            for ($i = 1; $i <= 10; $i++) {
              echo "<li class='list-group-item py-3'>Елемент структури №$i</li>";
            }
          ?>
        </ul>
      </div>
    </div>
  </main>

</body>
</html>