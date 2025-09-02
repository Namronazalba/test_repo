<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;



abstract class Animal {
    public $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function eat() {
        return "{$this->name} is eating.";
    }
}

class Bird extends Animal {
    public function fly() {
        return "{$this->name} is flying.";
    }
}

class Dog extends Animal {
    public function run() {
        return "{$this->name} is running.";
    }
}
class Fish extends Animal {
    public function swim() {
        return "{$this->name} is swimming.";
    }
}

class Monkey extends Animal {
    public function climb() {
        return "{$this->name} is climbing.";
    }
    public function run() {
        return "{$this->name} is running.";
    }
}

class Snake extends Animal {
    public function crawl() {
        return "{$this->name} is crawling.";
    }
}

class Cat extends Animal {
    public function run() {
        return "{$this->name} is running.";
    }
    public function climb() {
        return "{$this->name} is climbing.";
    }
}

class ProblemController extends Controller
{
    public function index(Request $request)
    {
        $selectedAction = $request->query('action');
        $actions = $selectedAction ? $this->zooDemo($selectedAction) : [];

        if (!Session::has('min')) {
            Session::put('min', 1);
            Session::put('max', 1000);
            Session::put('guessCount', 0);
        }

        $min = Session::get('min');
        $max = Session::get('max');
        $guess = intval(($min + $max) / 2);


        $selectedAction = $request->query('action');
        $actions = $selectedAction ? $this->zooDemo($selectedAction) : [];

        $subject = $request->input('subject');
        $grade = $request->input('grade');
        $gradeResult = $this->gradeDescription($subject, $grade);

        $numbers = $request->input('numbers') 
            ? array_map('intval', explode(',', $request->input('numbers'))) 
            : [];
        $totalScore = !empty($numbers) ? $this->calculateArrayScore($numbers) : null;

        return view('problems.index', compact(
            'actions', 
            'selectedAction',
            'guess', 
            'min', 
            'max',
            'actions', 
            'selectedAction', 
            'gradeResult', 
            'numbers', 
            'totalScore'));
    }


    public function zooDemo($selectedAction = null)
    {

        $animals = [
            new Bird("Parrot"), 
            new Dog("Bulldog"),  
            new Fish("Goldfish"),
            new Monkey("Chimp"),
            new Snake("Cobra"), 
            new Cat("Tiger"), 
        ];

        $allActions = ['fly', 'run', 'swim', 'climb', 'crawl', 'eat'];

        $actions = [];

        foreach ($allActions as $action) {
            foreach ($animals as $animal) {
                if (method_exists($animal, $action)) {
                    $actions[$action][] = $animal->$action();
                } else {
                    $actions[$action][] = "{$animal->name} cannot {$action}.";
                }
            }
        }

        if ($selectedAction && isset($actions[$selectedAction])) {
            return [$selectedAction => $actions[$selectedAction]];
        }

        return $actions;
    }

    public function guessNumber(Request $request)
    {
        $answer = $request->input('answer'); 
        $guess = Session::get('currentGuess', intval((Session::get('min') + Session::get('max')) / 2));
        $guessCount = Session::get('guessCount', 0);
        $min = Session::get('min', 1);
        $max = Session::get('max', 1000);

        $guessCount++;
        Session::put('guessCount', $guessCount);

        if ($answer === 'yes') {
            $message = "I guessed your number {$guess} in {$guessCount} attempts!";

            Session::forget(['min','max','guessCount','currentGuess']);
            return redirect()->route('problems')->with('message', $message);
        } else {

            $nextStep = $request->input('step', 'bigger'); 

            if ($nextStep === 'bigger') {
                $min = $guess + 1;
            } else {
                $max = $guess - 1;
            }
            Session::put('min', $min);
            Session::put('max', $max);
        }

        $newGuess = intval(($min + $max) / 2);
        Session::put('currentGuess', $newGuess);

        return redirect()->route('problems')->with('guess', $newGuess);
    }

    public function gradeDescription($subject = null, $grade = null)
    {

        if ($subject === null || $grade === null) {
            return null;
        }

        $grade = floatval($grade);
        $description = '';

        if ($grade > 90) {
            $description = 'Grade A';
        } elseif ($grade >= 81 && $grade <= 90) {
            $description = 'Grade B';
        } elseif ($grade >= 71 && $grade <= 80) {
            $description = 'Grade C';
        } elseif ($grade >= 50 && $grade <= 70) {
            $description = 'Grade D';
        } else {
            $description = 'Grade E';
        }

        return [
            'subject' => $subject,
            'grade' => $grade,
            'description' => $description
        ];
    }

    public function arrayScore(Request $request)
    {
        $arrayInput = $request->input('numbers');
        $numbers = array_map('intval', explode(',', $arrayInput));
        $totalScore = $this->calculateArrayScore($numbers);

        $actions = [];
        $selectedAction = null;
        $gradeResult = null;
        $guess = null;
        $min = null;
        $max = null;

        return view('problems.index', compact(
            'numbers', 
            'totalScore', 
            'actions', 
            'selectedAction', 
            'gradeResult', 
            'guess', 
            'min', 
            'max'
        ));
    }

    public function calculateArrayScore(array $numbers)
    {
        $score = 0;

        foreach ($numbers as $num) {
            if ($num === 8) {
                $score += 5;
            }
            if ($num % 2 === 0) {
                $score += 1;
            } else {
                $score += 3;
            }
        }

        return $score;
    }


}
