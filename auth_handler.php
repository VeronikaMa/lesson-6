<?php

function save_session($data)
{
    $_SESSION["login"] = $data['login'];
    $_SESSION["password"] = $data['password'];
    header('location: index.php');
}