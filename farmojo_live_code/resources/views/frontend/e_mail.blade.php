<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer-master/src/Exception.php';
require './PHPMailer-master/src/PHPMailer.php';
require './PHPMailer-master/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $mail = new PHPMailer(true);
    try {
        date_default_timezone_set('Asia/Kolkata');

        // Sanitize inputs
        $name = str_replace(array("\r","\n"), array(" ", " "), strip_tags(trim($_POST["name"])));
        $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
        $phone = filter_var(trim($_POST["phone"]), FILTER_SANITIZE_STRING);
        $city = filter_var(trim($_POST["city"]), FILTER_SANITIZE_STRING);
        $district = filter_var(trim($_POST["district"]), FILTER_SANITIZE_STRING);
        $state = filter_var(trim($_POST["state"]), FILTER_SANITIZE_STRING);
        $exported_before = filter_var(trim($_POST["exported_before"]), FILTER_SANITIZE_STRING);

        $subject = 'Agri Exports Inquiry From ' . $name;
        $date = date('d M Y h:i A');
        $to = 'chandrashekar.p@versatileitsol.com';

        // Email HTML Body
        $msg = '
       
    <div class="" style="background-color:#ebebeb; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; height:100% !important; margin:0; padding:0; width:100% !important" leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" bgcolor="#ebebeb" height="100%" width="100%">
    <table align="center" bgcolor="#ebebeb" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" id="backgroundTable" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; background-color:#ebebeb; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; height:100% !important; margin:0; padding:0; width:100% !important;">
            <tbody style="width:100% !important;"><tr>
                <td align="center" valign="top" id="bodyCell" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; height:100% !important; margin:0; padding:0; width:100% !important;" height="100%" width="100%"> 
                  
                    <table border="0" cellpadding="0" cellspacing="0" id="templateTable" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:100% !important; background-color:#ffffff; -webkit-font-smoothing:antialiased" bgcolor="#ffffff">
                        <tbody style="width:100% !imortant;"><tr>
                            <td align="center" valign="top" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100% !important">
                             
                                <div class="header-container-wrapper">
</div><table border="0" cellpadding="0" cellspacing="0" width="100%" id="headerTable" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; background-color:#ebebeb; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:10px; line-height:120%; text-align:right; border-collapse:separate !important; width:100% !important;padding-right:30px" bgcolor="#ebebeb" align="right">
                                    <tbody style="width:100% !important;"><tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; width:100% !important; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
            <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; padding:0px !important; font-size:16px; line-height:1.5em; color:#000000";border: 1px solid; align="left">

</div>
   </td>
           </tr>
    </tbody></table>
   </td>
</tr>

                                </tbody></table>
                               
                            </td>
                        </tr>
                        
                        <tr>
                            <td align="center" valign="top" id="contentCell" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; background-color:#ebebeb" bgcolor="#ebebeb">
                              
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" id="contentTableOuter" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:separate !important; background-color:#ffffff; width:100% !important;" bgcolor="#ffffff">
                                    <tbody><tr>
                                        <td align="center" valign="top" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt">
                                            <div class="body-container-wrapper">
</div><table border="0" cellpadding="0" cellspacing="0" id="contentTableInner" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:600px" width="600">
                                                <tbody><tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:100% !important;">
            <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; padding:0px; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<div class="widget-span widget-type-custom_widget " style="" data-widget-type="custom_widget">
<div class="layout-widget-wrapper">
<div id="hs_cos_wrapper_module_150964864725218" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_custom_widget" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="custom_widget"><table style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; background-color:#fff; width:100%" bgcolor="#771023;border-bottom:2px solid "#f64339>
    <tbody style="width: 100% !important; border-bottom:2px solid #000"><tr class="cpi-template-header" style="min-height: 70px;">
         <td class="cpi-template-logo" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:70px; height:70px; min-height:70px; padding:10px 0 10px 15px; " width="70" height="70"><div id="hs_cos_wrapper_module_150964864725218_logo_image" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_logo" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="logo"><a href="https://farmojo.com/" id="hs-link-module_150964864725218_logo_image" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; border-width:0px; border:0px" data-hs-link-id="0" target="_blank"><img src="https://farmojo.com/assets/images/farmojo.png" class="hs-image-widget " style="vertical-align:bottom; -ms-interpolation-mode:bicubic; max-height:70px; border-width:0px; border:0px; width:100px; max-width:100px" width="70" alt="Farmojo" title="Farmojo"></a></div></td>
        <td class="cpi-template-title" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; padding:10px 20px 10px 0; color:#fff; text-align:right" align="right">
            <div id="hs_cos_wrapper_module_150964864725218_simple_text_field" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_text" style="color: #000; font-size: inherit; line-height: inherit;font-weight: 600;" data-hs-cos-general-type="widget" data-hs-cos-type="text">'.$date.'</div></td>
    </tr>
</tbody></table></div>
</div>
</div>
   </td>
           </tr>
    </tbody></table>
   </td>
</tr>
<tr>
    
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
            <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; padding:0px; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<table cellpadding="0" cellspacing="0" border="0" width="100%" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
    <tbody><tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
                <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; padding:20px; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<div class="widget-span widget-type-raw_jinja " style="" data-widget-type="raw_jinja">
<div id="hs_cos_wrapper_right_column" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_rich_text" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="rich_text"><div class="cpi-content-inner">
    <h3 style="display:block; font-weight:bold; margin-top:10; margin-right:0; margin-bottom:10px; margin-left:0; font-size:16px;text-align: center;color:#000">A Customer has just reached out! Check out the enquiry details here</h3>
<table class="gmail-table"  width="100%">
 
  <tbody>
    <tr>
       <th style="width: 100px;border-bottom: 1px solid #10000036;">Name :</th>
      <td style="border-bottom: 1px solid #10000036;">'.htmlspecialchars($name).'</td>
      
    </tr>
    <tr>
     <th style="width: 100px;border-bottom: 1px solid #10000036;">Email :</th>
      <td style="border-bottom: 1px solid #10000036;">'.htmlspecialchars($email).'</td>
      
    </tr>
    <tr>
      <th style="width: 100px;border-bottom: 1px solid #10000036;">Phone :</th>
      <td style="border-bottom: 1px solid #10000036;">'.htmlspecialchars($phone).'</td>
     
    </tr>
    <tr>
     <th style="width: 100px;border-bottom: 1px solid #10000036;">City :</th>
      <td style="border-bottom: 1px solid #10000036;">'.htmlspecialchars($city).'</td>
     
    </tr>
     <tr>
     <th style="width: 100px;border-bottom: 1px solid #10000036;">District :</th>
      <td style="border-bottom: 1px solid #10000036;">'.htmlspecialchars($district).'</td>
     
    </tr>
    <tr>
     <th style="width: 100px;border-bottom: 1px solid #10000036;">State :</th>
      <td style="border-bottom: 1px solid #10000036;">'.htmlspecialchars($state).'</td>
     
    </tr>
    <tr>
     <th style="width: 100px;border-bottom: 1px solid #10000036;">Exported Before :</th>
      <td style="border-bottom: 1px solid #10000036;">'.htmlspecialchars($exported_before).'</td>
     
    </tr>
  </tbody>
</table>

<table style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
<tbody><tr>
<td style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:12px; height:25px" width="12" height="25">&nbsp;</td>
<td style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:12px; height:25px" width="12" height="25">&nbsp;</td>
</tr>
</tbody></table>
</div></div></div>

       </td>
               </tr>
        </tbody></table>
       </td>
   </tr>
</tbody></table>
</td>
           </tr>
    </tbody></table>
   </td>
</tr>
<tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
            <tbody><tr>
<td valign="top" colspan="6" width="50.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:50.0%; text-align:left; padding:0; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<div class="widget-span widget-type-raw_jinja " style="" data-widget-type="raw_jinja">
<table style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:100% !important; background-image:linear-gradient(45deg, #82af24, #0a5000)" class="setFullWidth" cellpadding="0" cellspacing="0" width="300">
    <tbody><tr class="cpi-template-footer" style="background-image: linear-gradient(45deg, #82af24, #0a5000);width: 100% !important;">
        <td class="cpi-template-footer-callout-right" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; padding:10px 0">
            <div id="hs_cos_wrapper_left_column_phone" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_rich_text" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="rich_text"><div style="text-align: center;"><span style="color: #ffffff;"><strong>Copyright © 2024-20254 <a href="https://farmojo.com/" style="color:#fff">Farmojo </a></strong></span></div></div>
            </td>
    </tr>
</tbody></table></div>

   </td>

           </tr>
    </tbody></table>
   </td>
</tr>





                                            </tbody></table>
                                        </td>
                                    </tr>
                                </tbody></table>
                                
                            </td>
                        </tr>
                      
                    </tbody></table>
                   
                </td>
            </tr>
        </tbody></table>';

        // SMTP setup
        $mail->SMTPDebug = 0;  
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; 
        $mail->SMTPAuth = true;
        $mail->Username = 'farmojoapp@gmail.com';  
        $mail->Password = 'mqoi gllo mbtp bfib'; 
        $mail->SMTPSecure = 'tls'; 
        $mail->Port = 587; 

        $mail->setFrom('farmojoapp@gmail.com', 'Farmojo');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $msg;

        if ($mail->send()) {
            echo json_encode(array('msg' => 'Request has been sent successfully, We will get back to you soon.', 'status' => '200'));
        } else {
            echo json_encode(array('msg' => 'Failed to send email', 'status' => '400'));
        }

    } catch (Exception $e) {
        echo json_encode(array('msg' => "Mailer Error: {$mail->ErrorInfo}", 'status' => '500'));
    }
} else {
    echo json_encode(array('msg' => 'Invalid request method', 'status' => '405'));
}
?>
