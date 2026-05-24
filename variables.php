<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Динамічна типізація та конкатенація</title>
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
    .student-info p {
      margin-bottom: 10px;
      font-size: 1rem;
      color: #334155;
    }
    .student-info p strong {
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
    <h1 class="mb-4">Динамічна типізація та конкатенація</h1>

    <div class="card">
      <div class="card-body p-4 student-info">
        <?php
          $studentName = "Олександр";
          $group = "КІ-21";
          $age = 18;
          $speciality = "Комп'ютерна інженерія та програмування";

          echo "<h2 class='h4 mb-4 font-weight-bold'>Інформація про студента</h2>";
          echo "<p><strong>Ім'я:</strong> " . $studentName . "</p>";
          echo "<p><strong>Група:</strong> " . $group . "</p>";
          echo "<p><strong>Вік:</strong> " . $age . " років</p>";
          echo "<p class='mb-0'><strong>Спеціальність:</strong> " . $speciality . "</p>";
        ?>
      </div>
    </div>
  </main>

</body>
</html>