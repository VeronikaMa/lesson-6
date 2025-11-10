<?php
session_start();
require_once 'db_connection.php';
require_once "db_books.php";
require_once "auth_handler.php";


if(isset($_POST["sign-in"]) || isset($_POST["sign-up"])){
    save_session($_POST);
}


if(isset($_POST["add-book"])){
    add_book($connection,$_POST);
}

// Проверяем есть ли сессия
if(!isset($_SESSION['login']) && !isset($_SESSION['password'])){
    echo "<a href='templates/auth.php'>Войти</a> </br>";
    echo "<a href='templates/registration.php'>Регистрация</a>";
}else {
    require_once 'templates/add_books.php';
    echo "<a href='sign_out.php'>Выход</a>";
}
?>

    <h2>Список книг</h2>
<?php
//Вывод списка книг
$getBooks = get_books($connection);
foreach($getBooks as $book){
    echo "<p>Книга {$book['name']}, автор {$book['author']}, цена {$book['price']}</p>";

}
if(isset($_COOKIE["last_book"])){
    echo "<p> Последнняя добавленная книга: {$_COOKIE["last_book"]}</p>";
}






