<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <a href="{{route('indexPage')}}">Home</a>
    <div>Problems</div>
    <div>
            <h1>Zoo Simulation</h1>

    @foreach($actions as $action => $results)
        <h2>Action: {{ ucfirst($action) }}</h2>
        <ul>
            @foreach($results as $result)
                <li>{{ $result }}</li>
            @endforeach
        </ul>
    @endforeach
    </div>
</body>
</html>