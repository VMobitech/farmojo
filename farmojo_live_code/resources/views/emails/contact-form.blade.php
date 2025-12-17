<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact Form Submission</title>
</head>
<body style="margin:0; padding:0; background-color:#ebebeb; font-family:'Helvetica Neue', Helvetica, Arial, sans-serif; width:100% !important; height:100% !important;">

    <table align="center" bgcolor="#ebebeb" width="100%" cellpadding="0" cellspacing="0" style="background-color:#ebebeb; width:100%; height:100%;">
        <tr>
            <td align="center" valign="top">
                <!-- Wrapper Table -->
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; width:600px;" bgcolor="#ffffff">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#ffffff; padding:10px 15px 5px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr style="border-bottom:2px solid #000;">
                                    <td width="100" style="padding:0;">
                                        <a href="https://farmojo.com/" target="_blank">
                                            <img src="{{ asset('farmojo.png') }}" alt="Farmojo" style="max-width:100px;">
                                        </a>
                                    </td>
                                    <td style="text-align:right; padding-right:10px; font-weight:bold; color:#000; vertical-align:top;">
                                        {{ \Carbon\Carbon::parse($data['created_at'])->format('jS F Y g:ia') }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding:20px 30px 30px;">
                            <h3 style="text-align:center; color:#000; font-size:16px; font-weight:bold; margin:10px 0 15px;">
                                A Customer has just reached out! Check out the enquiry details here:
                            </h3>
                            <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse; font-size:14px;">
                                <tr>
                                    <th align="left" style="border-bottom:1px solid #ccc; width:120px;">Name:</th>
                                    <td style="border-bottom:1px solid #ccc;">{{ $data['name'] }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="border-bottom:1px solid #ccc;">Email:</th>
                                    <td style="border-bottom:1px solid #ccc;">
                                        <a href="mailto:{{ $data['email'] }}" style="color:#2E7D32;">{{ $data['email'] }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <th align="left" style="border-bottom:1px solid #ccc;">Phone:</th>
                                    <td style="border-bottom:1px solid #ccc;">{{ $data['phone'] }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="border-bottom:1px solid #ccc;">Subject:</th>
                                    <td style="border-bottom:1px solid #ccc;">{{ $data['subject'] }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="border-bottom:1px solid #ccc;">Message:</th>
                                    <td style="border-bottom:1px solid #ccc;">{{ $data['message'] }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:linear-gradient(45deg, #82af24, #0a5000); color:white; text-align:center; padding:15px;">
                            <strong>&copy; 2024-2025 <a href="https://farmojo.com/" style="color:white; text-decoration:none;">Farmojo</a></strong>
                        </td>
                    </tr>

                </table>
                <!-- End Wrapper -->
            </td>
        </tr>
    </table>
</body>
</html>
