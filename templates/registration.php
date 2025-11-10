<h2>Регистрация</h2>
<form action="../index.php" method="post">
    <label for="login"> Имя пользователя: </label>
    <input type="text"
           id="login"
           name="login"
           required
           minlength="4"
           size="25">
    </br>
    <label for="password">Пароль: </label>
    <input type="password"
           id="password"
           name="password"
           required
           minlength="4"
           size="25">
    </br>
    <label for="check-password">Повторите пароль: </label>
    <input type="password"
           id="check-password"
           name="check-password"
           required
           minlength="4"
           size="25">
    </br>
    <button name="sign-up">Зарегистрироваться</button>
</form>