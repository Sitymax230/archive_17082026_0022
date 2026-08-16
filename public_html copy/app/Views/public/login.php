<!-- login.php -->
<h1>Вход</h1>
<form method="POST">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
    <div class="form-group"><label>Пароль</label><input type="password" name="password" required></div>
    <button type="submit" class="btn btn-red">Войти</button>
</form>
<p>Нет аккаунта? <a href="/register">Зарегистрироваться</a></p>