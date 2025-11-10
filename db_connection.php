<?php

const DB_HOST = 'lesson-6_db';
const DB_USER = 'db';
const DB_PASS = 'db';
const DB_NAME = 'db';


if($connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS,DB_NAME)){


}else{
    echo "Connection failed";
}
