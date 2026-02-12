<?php
$name = $_POST['name'];
$phone = $_POST['phone'];
$time = $_POST['time'];
$pcs = $_POST['pcs'];

$to = "daniyalkozhokmatov@gmail.com";
$subject = "Новая бронь";
$message = "Имя: $name\nТелефон: $phone\nВремя: $time\nКомпьютеров: $pcs";

mail($to, $subject, $message);
?>
