<?php



function add_book($connection,$data)
{
    $name = $data['name-book'];
    $author = $data['author'];
    $price = $data['price'];
    $query = "INSERT INTO books (name, author, price) VALUES ('$name', '$author', '$price')";
    mysqli_query($connection, $query);
    setcookie('last_book', $name, time() + 3600);
    header('location: index.php');
}

function get_books($connection){
    $query = "SELECT * FROM books";
    $result = mysqli_query($connection, $query);
    foreach ($result as $row) {
        $books[] = $row;
    }
    return $books;
}
//}
//$query = "CREATE TABLE IF NOT EXISTS books (
//    id INT AUTO_INCREMENT PRIMARY KEY,
//    name varchar(50) NOT NULL,
//    author varchar(50) NOT NULL,
//    price decimal(10,2) NOT NULL
//    )";
//mysqli_query($connection,$query);

//fill_book_table($connection);