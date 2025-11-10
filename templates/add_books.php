<h2>Добавить новую книгу</h2>
<form action="index.php" method="post">
    <label for="name-book"> Наименование книги: </label>
    <input type="text"
           id="name-book"
           name="name-book"
           required
           minlength="4"
           size="50">
    </br>
    <label for="author">Автор: </label>
    <input type="text"
           id="author"
           name="author"
           required
           minlength="4"
           size="50">
    </br>

    <label for="price">Цена: </label>
    <input type="text"
           id="price"
           name="price"
           required
           minlength="4"
           size="50">
    </br>

    <button name="add-book">Добавить книгу</button>
</form>