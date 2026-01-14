use PHPMailer\PHPMailer\PHPMailer;

//Load Composer's autoloader
require 'vendor/autoload.php';
$mail = new PHPMailer(true);

//Server settings
$mail->SMTPDebug = 2;
$mail->isSMTP();                                                //Enable Verbase debug output
$mail->Host       = 'smtp.gmsil.com';                               //Send using SMTP
$mail->SMTPAuth   = true;                                         //Set the SMTP server to send through
$mail->Username   = 'user@example.com';                            //Enable SMTP outhentication
$mail->Password   = 'secret';                                      //SMTP Username
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mail->Port       = 465;

if (isset($_POST['kirim'])) {
    //recipients
    $mail->setFrom('tutormubatekno@gmail.com', 'Tutorial Muba Teknologi');
    $mail->addAddress($_POST['email_pertama']);  //penerima
    $mail->addReplyTo('tutormubatekno@gmail.com', 'Tutorial Muba Teknologi');

    $mail->Subject = $_POST['subject'];
    $mail->Body = $_POST['pesan'];

    if ($mail->send()) {
    echo "<script>
        alert('Email Berhasil Dikirimkan');
        document.location.href = 'email,php';
    </script>";
    } else {
    echo "<script>
        alert('Email Gagal Dikirimkan');
        document.location.href = 'email.php';
    </script>";
    }
    exit();
}