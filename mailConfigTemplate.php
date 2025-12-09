<?php

  use PHPMailer\PHPMailer\PHPMailer;
  
  return [
    "pw" => "",
    "host" => "smtp.gmail.com",
    "username" => "",
    "port" => 587,
    "auth" => true,
    "secure" => PHPMailer::ENCRYPTION_STARTTLS,
    "isHTML" => true,
    "charset" => "UTF-8"
  ];

?>