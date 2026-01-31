<?php
require 'vendor/autoload.php'; // إذا أردت استخدام مكتبة PDF مثل TCPDF أو FPDF

use FPDF\FPDF;

$botToken = "8223461821:AAFwBAd2VlRGOPYP3Gj64YiM_jGO38joGME";
$chatId   = "6599507562";

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$title = $_POST['title'];
$type = $_POST['type'];
$description = $_POST['description'];

// إنشاء PDF يحتوي على كل البيانات + أسماء الملفات
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->MultiCell(0,8,"3D Project Request\n\n");
$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,6,"Name: $name\nEmail: $email\nPhone: $phone\nTitle: $title\nType: $type\nDescription:\n$description\n\n");

// أسماء الملفات
if(!empty($_FILES['files']['name'][0])){
    $pdf->MultiCell(0,6,"Uploaded Files:\n");
    foreach($_FILES['files']['name'] as $index => $fname){
        $pdf->MultiCell(0,6,"- " . $fname);
    }
}

// حفظ PDF مؤقتًا
$pdfFile = tempnam(sys_get_temp_dir(),"3D_Request").".pdf";
$pdf->Output('F', $pdfFile);

// إرسال PDF إلى Telegram
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.telegram.org/bot$botToken/sendDocument");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
    'chat_id' => $chatId,
    'document' => new CURLFile($pdfFile)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_exec($ch);
curl_close($ch);

// إرسال كل الملفات المرفوعة إلى Telegram
if(!empty($_FILES['files']['tmp_name'][0])){
    foreach($_FILES['files']['tmp_name'] as $index => $tmpName){
        $fileName = $_FILES['files']['name'][$index];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.telegram.org/bot$botToken/sendDocument");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'chat_id' => $chatId,
            'document' => new CURLFile($tmpName, mime_content_type($tmpName), $fileName)
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        curl_close($ch);
    }
}

echo "تم إرسال الطلب بنجاح!";
?>
