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
    <div style="border: 1px solid black">
        <h1>Zoo Simulation</h1>

        <div>
            <a href="{{ route('problems', ['action' => 'fly']) }}">
                <button>Fly</button>
            </a>
            <a href="{{ route('problems', ['action' => 'run']) }}">
                <button>Run</button>
            </a>

            <a href="{{ route('problems', ['action' => 'swim']) }}">
                <button>Swim</button>
            </a>
            <a href="{{ route('problems', ['action' => 'climb']) }}">
                <button>Climb</button>
            </a>
            <a href="{{ route('problems', ['action' => 'crawl']) }}">
                <button>Crawl</button>
            </a>
            <a href="{{ route('problems', ['action' => 'eat']) }}">
                <button>Eat</button>
            </a>
            <a href="{{ route('problems') }}">
                <button>Clear selection</button>
            </a>
        </div>

        @if($actions)
            @foreach($actions as $action => $results)
                <h2>Action: {{ ucfirst($action) }}</h2>
                <ul>
                    @foreach($results as $result)
                        <li>{{ $result }}</li>
                    @endforeach
                </ul>
            @endforeach
        @else
            <p>Select one action to show animals.</p>
        @endif

    </div>

    <div style="border: 1px solid black">
        <h1>Number Guessing Game</h1>

        @if(session('message'))
            <p>{{ session('message') }}</p>
        @endif

        @php
            $currentGuess = session('guess', $guess ?? 500); 
        @endphp

        <form action="{{ route('problems.guess') }}" method="POST">
            @csrf
            <p>Is your number {{ $currentGuess }}?</p>
            <button type="submit" name="answer" value="yes">Yes</button>
            <button type="submit" name="answer" value="no">No</button>
        </form>

    </div>

    <div style="border: 1px solid black">
        <h1>Grade Calculator</h1>

        <form action="{{ route('problems') }}" method="GET">
            <label for="subject">Subject:</label>
            <input type="text" name="subject" id="subject" required placeholder="Enter subject">
            <br><br>
            <label for="grade">Grade:</label>
            <input type="number" name="grade" id="grade" required placeholder="Enter grade">
            <br><br>
            <button type="submit">Submit</button>
        </form>

        @if($gradeResult)
            <h2>Result</h2>
            <p>Subject: {{ $gradeResult['subject'] }}</p>
            <p>Grade: {{ $gradeResult['grade'] }}</p>
            <p>Description: {{ $gradeResult['description'] }}</p>
        @endif

    </div>

    <div style="border: 1px solid black">
        <h1>Array Score Calculator</h1>

        <form action="{{ route('problems.arrayScore') }}" method="POST">
            @csrf
            <label for="numbers">Enter integers separated by commas:</label><br>
            <input type="text" name="numbers" id="numbers" placeholder="e.g. 1,2,8,5,8,6,3" required>
            <br><br>
            <button type="submit">Calculate Score</button>
        </form>

        @if(isset($totalScore))
            <h2>Result</h2>
            <p>Array: {{ implode(', ', $numbers) }}</p>
            <p>Total Score: {{ $totalScore }}</p>
        @endif

    </div>
</body>
</html>