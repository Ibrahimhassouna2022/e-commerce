<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Not Allowed</title>
    <style>
        body{
            height: 100vh;
            display: flex ;
            justify-content: center;
            align-items: center;
            text-align: center;
            background:rgb(190, 184, 208) 
        }
        div a {
            display: inline-block;
            text-align: center;
            background: rgb(223, 119, 119);
            text-decoration: none ;
            border-radius: 5px;
            padding: 15px 20px;
            font-size:18; 
            color: black;

        }
    </style>
</head>
<body>
    <div><img src="{{asset('adminassets/img/notallowed.png')}}" alt="">
    <div style="margin: 16px" ><a href="{{route('home')}}">Home Page</a></div></div>
</body>
</html>