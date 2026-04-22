
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mail</title>
</head>
<body>
    <div class="container">
        <a href="{{route('update.password',['token' => $token , 'email'=> $email])}}" class="text-primary">Click hear for Reset Password</a>
    </div>
</body>
</html>
