<?php

    //주로 네임스페이스(namespace)에서 클래스, 함수, 상수를 가져오거나(import) 클로저(closure)에서 외부 변수를 참조할 때 사용
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;

    //다른 PHP 파일이나 파일을 현재 스크립트에 포함
    require 'src/Exception.php';
    require 'src/PHPMailer.php';
    require 'src/SMTP.php';
    $mailConfig = require 'mailConfig.php';
    $siteConfig = require 'siteConfig.php';

    $requestUrl = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method = $_SERVER["REQUEST_METHOD"];
    
    error_log($requestUrl);
    error_log($method);
    if($method === "POST" && $requestUrl === $siteConfig["postfix"].="/mail"){
        $data = json_decode(file_get_contents('php://input'), true);;
        sendEmail($data, $mailConfig);
    }

    //메일 전송 시 주의사항
    //SSL을 도중에 사용하는 거 같다. 
    //문제점1: 익스텐션을 관리하는 php.ini 파일이 없을 수도 있다. ini-dev나 ini-product 중 하나를 복사해서 ini로 바꿔라.
    //문제점2: 기본적으로 SSL은 비활성화 되어있다. ctrl+f로 extension=openssl을 찾아 맨앞의 ;를 지워라.
    //문제점3: 익스텐션이 어디있는지 컴퓨터가 모를 수도 있다. 
    /*
    ; On windows:
    extension_dir = "C:\php-8.5.0-Win32-vs17-x64\ext"
    */
    //위와 같이 바꾸어라.
    function sendEmail($data, $mailConfig){
        if(empty($data['sender']) || empty($data['title']) || empty($data['content'])){
            echo "모든 값을 입력해주세요.";
            error_log("every thing is empty");
            exit;
        }

        $sender = htmlspecialchars(trim($data['sender']));

        $title = htmlspecialchars(trim($data['title']));

        $content = htmlspecialchars(trim($data['content']));

        error_log($sender);
        error_log($title);
        error_log($content);

        $mail = new PHPMailer(true);

        try{

            $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->isSMTP();

            $mail->Host = $mailConfig['host'];
            $mail->SMTPAuth = $mailConfig['auth'];
            $mail->Username = $mailConfig['username'];
            $mail->Password = $mailConfig['pw'];
            $mail->SMTPSecure = $mailConfig['secure'];
            $mail->isHTML($mailConfig['isHTML']);
            $mail->CharSet = $mailConfig['charset'];
            $mail->Port = $mailConfig['port'];

            $mail->setFrom($mailConfig['username'], "사이트");
            $mail->addAddress($mailConfig['username']);
            $mail->addReplyTo($sender);
            $mail->Subject = $title;
            $mail->Body = "<b>테스트용 메일입니다.</b><br>$content";
            $mail->AltBody = "테스트용 메일입니다.\n$content";

            $mail->send();

            error_log("sended anyway");

        }catch(Exception $e){
            echo "Error: $mail->ErrorInfo";
            error_log($mail->ErrorInfo);
        }   
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <script>

        async function sendMail(e){
            e.preventDefault();

            const form = document.querySelector("#form-mail");
            const formData = new FormData(form);
            const data = {
                sender: formData.get("sender"),
                title: formData.get("title"),
                content: formData.get("content")
            }


            const resp = await fetch(
                "http://localhost:3000/formmail/index.php/mail",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(data)
                }
            );

            if(resp.ok){
                console.log("POST 요청 성공");
                alert("관리자에게 메일을 성공적으로 보냈습니다.")
                form.reset();
            }else{
                console.log("POST 요청 실패");
                alert("일시적인 오류로 메일 전송에 실패했습니다. 잠시 후 다시 시도해주세요.")
            }
        }
    </script>
</head>
<body>
<h2>테스트</h2>

<form id="form-mail" onsubmit="sendMail(event)">
    <label>고객님 이메일: <input type="email" name="sender"></label><br>
    <label>메일 제목:<input type="text" name="title"></label><br>
    <label>문의 내용: <input type="text" name="content"></label><br>
    <input type="submit" value="보내기">
</form>


</body>
</html>