<!-- register.php -->
<h1>Регистрация</h1>
<form method="POST">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <div class="form-group"><label>Имя</label><input type="text" name="name" required></div>
    <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
    <div class="form-group"><label>Телефон</label><input type="tel" name="phone"></div>
    <div class="form-group"><label>Пароль</label><input type="password" name="password" required></div>
    <button type="submit" class="btn btn-red">Зарегистрироваться</button>
</form>