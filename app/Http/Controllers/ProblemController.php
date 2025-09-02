<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// ✅ Move classes OUTSIDE the controller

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

class ProblemController extends Controller
{
    public function index()
    {
        $actions = $this->zooDemo(); 
        return view('problems.index', compact('actions'));
    }

    public function zooDemo()
    {

        $animals = [
            new Bird("Parrot"),
            new Dog("Bulldog"),
        ];

 
        $actions = [];
        foreach (['fly', 'run', 'eat'] as $action) {
            foreach ($animals as $animal) {
                if (method_exists($animal, $action)) {
                    $actions[$action][] = $animal->$action();
                } else {
                    $actions[$action][] = "{$animal->name} cannot {$action}.";
                }
            }
        }

        return $actions;
    }
}
