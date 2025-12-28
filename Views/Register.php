<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <title>Пользователи</title>
  <link rel="stylesheet" href="css/index.css">

</head>

<body>

  <div class="container">
    <h2>Добавить нового пользователя</h2>

    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert alert-error">
        <?= htmlspecialchars($_SESSION['error']) ?>
      </div>
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['messscore'])): ?>
      <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['messscore']) ?>
      </div>
      <?php unset($_SESSION['messscore']); ?>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="action" value="create_user">

      <input type="text"
        name="name"
        placeholder="Имя"
        required>

      <input type="text"
        name="surname"
        placeholder="Фамилия"
        required>

      <input type="email"
        name="email"
        placeholder="Email"
        required>



      <div>Пол</div>
      <label>
        <input type="radio" name="gender" value="1" required> муж
      </label>
      <label>
        <input type="radio" name="gender" value="2"> жен
      </label>



      <input type="text"
        name="group_number"
        placeholder="Номер группы"
        value=""
        required>

      <input type="number"
        name="score"
        placeholder="Сумма баллов ЕГЭ"
        required>

      <input type="number"
        name="birth_year"
        placeholder="Год рождения"
        required>

      <select name="local" required>
        <option value="">Местность</option>
        <option value="местный">Местный</option>
        <option value="иногородний">Иногородний</option>
      </select>
      <button type="submit">Добавить</button>
    </form>


  </div>

</body>

</html>