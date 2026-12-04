<?php

// Tier 4 — Decision Circuitry (Module Chapter 3.1–3.4)

return [
    [
        'id' => 31,
        'title' => 'The if Gate',
        'mode' => 'predict',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '3.1',
        'concepts' => ['if'],
        'story' => 'A gate opens only when the condition is true. But which lines belong to the gate?',
        'task' => 'Type exactly what is printed.',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int temp = 30;
            if (temp > 25)
                cout << "Hot ";
            cout << "Day" << endl;
            if (temp < 10)
                cout << "Cold ";
            cout << "Night" << endl;
            return 0;
        }
        CPP,
        'answer' => "Hot Day\nNight",
        'hints' => [
            'Without { }, an if controls only ONE statement — the next one.',
            '"Day" and "Night" are printed no matter what.',
            '30 > 25 is true, 30 < 10 is false.',
        ],
        'explain' => 'Indentation does not matter to the compiler — braces do. Use { } to group several statements under an if.',
    ],
    [
        'id' => 32,
        'title' => 'Pass or Fail',
        'mode' => 'code',
        'game' => 'Hello Terminal',
        'chapter' => '3.2',
        'concepts' => ['if', 'input'],
        'story' => 'The exam robot needs to decide fast.',
        'task' => 'Read a mark (whole number). Print Pass if it is 50 or more, otherwise print Fail.',
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int mark;
            cin >> mark;
            if (mark >= 50)
                cout << "Pass" << endl;
            else
                cout << "Fail" << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '75', 'out' => 'Pass'],
            ['in' => '49', 'out' => 'Fail'],
            ['in' => '50', 'out' => 'Pass', 'hidden' => true],
            ['in' => '0', 'out' => 'Fail', 'hidden' => true],
        ],
        'hints' => [
            'Use if (condition) … else …',
            '"50 or more" is >= 50. Test the edge: exactly 50 must pass.',
            'if (mark >= 50) cout << "Pass"; else cout << "Fail";',
        ],
        'explain' => 'Always test the boundary value (here 50). Off-by-one mistakes like > instead of >= hide there.',
    ],
    [
        'id' => 33,
        'title' => 'Even or Odd Circuit',
        'mode' => 'blocks',
        'game' => 'Block Builder',
        'chapter' => '3.2',
        'concepts' => ['if', 'arithmetic'],
        'story' => 'Wire the circuit that sorts numbers into Even and Odd.',
        'task' => 'Build the program: read n and print Even or Odd. Two blocks are traps.',
        'fixed_top' => "#include <iostream>\nusing namespace std;",
        'solution' => <<<'CPP'
        int main() {
        int n;
        cin >> n;
        if (n % 2 == 0) {
        cout << "Even" << endl;
        } else {
        cout << "Odd" << endl;
        }
        return 0;
        }
        CPP,
        'decoys' => ['if (n % 2 = 0) {', 'if (n / 2 == 0) {'],
        'tests' => [['in' => '4', 'out' => 'Even'], ['in' => '7', 'out' => 'Odd'], ['in' => '0', 'out' => 'Even'], ['in' => '-3', 'out' => 'Odd']],
        'hints' => [
            'A number is even when the remainder of dividing by 2 is 0.',
            '% gives the remainder. To COMPARE use ==, not =.',
            'if (n % 2 == 0) { Even } else { Odd }',
        ],
        'explain' => 'n % 2 == 0 is the classic even test. "=" inside if is assignment — a famous bug.',
    ],
    [
        'id' => 34,
        'title' => 'The Semicolon Trap',
        'mode' => 'predict',
        'game' => 'Compiler Error Detective',
        'chapter' => '3.1',
        'concepts' => ['if', 'errors'],
        'story' => 'Module 3.1 warns: misplaced semicolons! Can you see why?',
        'task' => 'What does this program print?',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int x = 3;
            if (x > 5);
            {
                cout << "Big";
            }
            cout << "!" << endl;
            return 0;
        }
        CPP,
        'options' => ['!', 'Big!', 'Nothing — it does not compile', 'Big'],
        'answer' => 1,
        'hints' => [
            'Look very closely at the end of the if line.',
            'if (x > 5);  — the ; is an EMPTY statement. The if controls nothing.',
            'The { } block always runs, so "Big" is printed, then "!".',
        ],
        'explain' => 'Never put ; directly after if (…). The compiler accepts it, so it becomes a hidden logic error.',
    ],
    [
        'id' => 35,
        'title' => '= vs ==',
        'mode' => 'predict',
        'game' => 'Compiler Error Detective',
        'chapter' => '3.1',
        'concepts' => ['if', 'logic', 'errors'],
        'story' => 'One equals sign assigns, two compare. This bug fooled many programmers.',
        'task' => 'What does this program print?',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int x = 0;
            if (x = 5)
                cout << "Yes " << x << endl;
            else
                cout << "No " << x << endl;
            return 0;
        }
        CPP,
        'options' => ['No 0', 'Yes 5', 'No 5', 'Yes 0'],
        'answer' => 1,
        'hints' => [
            'x = 5 is an ASSIGNMENT. It puts 5 into x.',
            'The value of the assignment is 5, and any non-zero number counts as true.',
            'x becomes 5, the condition is true → "Yes 5".',
        ],
        'explain' => 'g++ even warns: "suggest parentheses around assignment used as truth value". Read warnings!',
    ],
    [
        'id' => 36,
        'title' => 'Grade Machine',
        'mode' => 'code',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '3.3',
        'concepts' => ['if', 'input'],
        'story' => 'Convert a test score into a letter grade (like the module\'s if/else-if example).',
        'task' => "Read a score 0–100 and print only the letter:\n90–100 → A, 80–89 → B, 70–79 → C, 60–69 → D, below 60 → F",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int s;
            cin >> s;
            if (s >= 90) cout << "A" << endl;
            else if (s >= 80) cout << "B" << endl;
            else if (s >= 70) cout << "C" << endl;
            else if (s >= 60) cout << "D" << endl;
            else cout << "F" << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '95', 'out' => 'A'],
            ['in' => '80', 'out' => 'B'],
            ['in' => '79', 'out' => 'C'],
            ['in' => '60', 'out' => 'D', 'hidden' => true],
            ['in' => '59', 'out' => 'F', 'hidden' => true],
            ['in' => '100', 'out' => 'A', 'hidden' => true],
        ],
        'hints' => [
            'Use an if / else if / else chain — it stops at the FIRST true condition.',
            'Check from the top: if (s >= 90) … else if (s >= 80) … The order matters!',
            'The trailing else catches everything below 60 → F.',
        ],
        'explain' => 'Because the chain stops at the first true test, "else if (s >= 80)" already knows s < 90.',
    ],
    [
        'id' => 37,
        'title' => 'Largest of Three',
        'mode' => 'code',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '3.3',
        'concepts' => ['if', 'logic'],
        'story' => 'Three runners, one champion.',
        'task' => 'Read three whole numbers and print the largest one.',
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int a, b, c;
            cin >> a >> b >> c;
            int big = a;
            if (b > big) big = b;
            if (c > big) big = c;
            cout << big << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '3 9 5', 'out' => '9'],
            ['in' => '10 2 7', 'out' => '10'],
            ['in' => '-5 -1 -9', 'out' => '-1', 'hidden' => true],
            ['in' => '4 4 4', 'out' => '4', 'hidden' => true],
            ['in' => '1 2 3', 'out' => '3', 'hidden' => true],
        ],
        'hints' => [
            'Idea: assume the first number is the biggest, then challenge it.',
            'int big = a; if (b > big) big = b; …',
            'Or use &&: if (a >= b && a >= c) … — but test equal and negative numbers!',
        ],
        'explain' => 'The "assume and challenge" idea becomes the maximum-of-an-array algorithm in Tier 7.',
    ],
    [
        'id' => 38,
        'title' => 'Switch Board',
        'mode' => 'fill',
        'game' => 'Fill the Gap',
        'chapter' => '3.4',
        'concepts' => ['switch'],
        'story' => 'The membership menu from the module needs its switch wiring.',
        'task' => 'Complete the switch statement.',
        'template' => <<<'CPP'
        int choice;
        cin >> choice;
        [[0]] (choice) {
            [[1]] 1:
                cout << "Adult membership";
                [[2]];
            case 2:
                cout << "Child membership";
                break;
            [[3]]:
                cout << "Invalid choice";
        }
        CPP,
        'slots' => [
            ['options' => ['switch', 'if', 'while', 'case'], 'answer' => 'switch'],
            ['options' => ['case', 'if', 'when', 'option'], 'answer' => 'case'],
            ['options' => ['break', 'stop', 'exit', 'end'], 'answer' => 'break'],
            ['options' => ['default', 'else', 'otherwise', 'case 0'], 'answer' => 'default'],
        ],
        'hints' => [
            'A switch has case labels and a default label.',
            'Without break, execution "falls through" into the next case.',
            'switch / case / break / default',
        ],
        'explain' => 'switch works with int and char values. default runs when no case matches — like the trailing else.',
    ],
    [
        'id' => 39,
        'title' => 'Calculator Switch',
        'mode' => 'code',
        'game' => 'Hello Terminal',
        'chapter' => '3.4',
        'concepts' => ['switch', 'arithmetic', 'input'],
        'story' => 'Build the Arena calculator with a switch on the operator character.',
        'task' => "Read: a whole number, an operator (+ - * /) and another whole number, e.g. 6 * 7\nPrint the result. For / by zero print Error. For an unknown operator print Invalid.\nYou must use switch.",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int a, b;
            char op;
            cin >> a >> op >> b;
            switch (op) {
                case '+': cout << a + b << endl; break;
                case '-': cout << a - b << endl; break;
                case '*': cout << a * b << endl; break;
                case '/':
                    if (b == 0) cout << "Error" << endl;
                    else cout << a / b << endl;
                    break;
                default: cout << "Invalid" << endl;
            }
            return 0;
        }
        CPP,
        'require' => ['\bswitch\b' => 'Use a switch statement.'],
        'match' => 'tail',
        'tests' => [
            ['in' => '6 * 7', 'out' => '42'],
            ['in' => '9 - 12', 'out' => '-3'],
            ['in' => '8 / 2', 'out' => '4'],
            ['in' => '5 / 0', 'out' => 'Error', 'hidden' => true],
            ['in' => '3 + 4', 'out' => '7', 'hidden' => true],
            ['in' => '2 ^ 3', 'out' => 'Invalid', 'hidden' => true],
        ],
        'hints' => [
            'Read the operator into a char: char op; cin >> a >> op >> b;',
            'switch (op) { case \'+\': … break; … default: … } — chars use single quotes.',
            'Inside case \'/\': check if (b == 0) before dividing.',
        ],
        'explain' => 'Characters in case labels use single quotes: case \'+\'. Dividing an int by 0 crashes the program — that is why we check first.',
    ],
    [
        'id' => 40,
        'title' => 'Leap Year Detector',
        'mode' => 'code',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '3.3',
        'concepts' => ['logic', 'if'],
        'story' => 'Calendar systems need leap years. (Fun fact: the Ethiopian calendar has its own rule!)',
        'task' => "Gregorian rule: a year is a leap year if it is divisible by 4 and not by 100, OR divisible by 400.\nRead a year and print Leap or Not leap.",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int y;
            cin >> y;
            if ((y % 4 == 0 && y % 100 != 0) || y % 400 == 0)
                cout << "Leap" << endl;
            else
                cout << "Not leap" << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '2024', 'out' => 'Leap'],
            ['in' => '2023', 'out' => 'Not leap'],
            ['in' => '1900', 'out' => 'Not leap', 'hidden' => true],
            ['in' => '2000', 'out' => 'Leap', 'hidden' => true],
        ],
        'hints' => [
            '"divisible by 4" is y % 4 == 0.',
            'Combine with && and ||, using parentheses for the first part.',
            'if ((y % 4 == 0 && y % 100 != 0) || y % 400 == 0)',
        ],
        'explain' => '1900 is divisible by 4 AND by 100 — not a leap year. 2000 is divisible by 400 — leap. Edge cases matter!',
    ],
];
