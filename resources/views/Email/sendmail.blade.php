<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Message</h2>
        </div>
        
        <div class="content">
            <p>Hi <strong style="color:black;">{{ $first_name }} {{ $last_name }}</strong>,</p>
            
            <p style="color:black;">{{ $mailmessage }}</p>
            
            <br>
            <p>Best Regards,<br><strong>Admin</strong></p>
        </div>
    </div>
</body>
</html>