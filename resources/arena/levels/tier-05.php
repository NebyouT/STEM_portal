<?php

// Tier 5 — Loop Factory (Module Chapter 3.5)

return [
    [
        'id' => 41,
        'title' => 'Countdown to FIRE!',
        'mode' => 'predict',
        'game' => 'Output Oracle',
        'chapter' => '3.5.1',
        'concepts' => ['while'],
        'story' => 'The module\'s rocket countdown. Trace the while loop.',
        'task' => 'Type exactly what is printed (one line).',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int n = 5;
            while (n > 0) {
                cout << n << " ";
                n--;
            }
            cout << "FIRE!" << endl;
            return 0;
        }
        CPP,
        'answer' => '5 4 3 2 1 FIRE!',
        'hints' => [
            'The loop runs while n > 0. Each round prints n then makes it smaller.',
            'When n becomes 0 the condition is false and the loop ends.',
            '5 4 3 2 1 then FIRE!',
        ],
        'explain' => 'A while loop checks its condition BEFORE every round. Something in the body must eventually make it false.',
    ],
    [
        'id' => 42,
        'title' => 'Sum Machine 1..N',
        'mode' => 'blocks',
        'game' => 'Block Builder',
        'chapter' => '3.5.3',
        'concepts' => ['for', 'arithmetic'],
        'story' => 'The factory adds 1 + 2 + … + N. Assemble the accumulator machine.',
        'task' => 'Build a program that reads n and prints the sum 1 + 2 + … + n. Two blocks are traps.',
        'fixed_top' => "#include <iostream>\nusing namespace std;",
        'solution' => <<<'CPP'
        int main() {
        int n;
        cin >> n;
        int sum = 0;
        for (int i = 1; i <= n; i++) {
        sum += i;
        }
        cout << sum << endl;
        return 0;
        }
        CPP,
        'decoys' => ['for (int i = 1; i < n; i++) {', 'sum = i;'],
        'tests' => [['in' => '5', 'out' => '15'], ['in' => '1', 'out' => '1'], ['in' => '100', 'out' => '5050']],
        'hints' => [
            'An accumulator starts at 0 BEFORE the loop and grows INSIDE the loop.',
            'To include n itself the condition must be i <= n.',
            'int sum = 0; for (int i = 1; i <= n; i++) { sum += i; } then print sum.',
        ],
        'explain' => 'Accumulator pattern: start at 0, add inside the loop, use the result after the loop.',
    ],
    [
        'id' => 43,
        'title' => 'Times Table Generator',
        'mode' => 'code',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '3.5.3',
        'concepts' => ['for', 'output'],
        'story' => 'Print a multiplication table in one loop.',
        'task' => "Read n and print 10 lines using a for loop:\nn x 1 = …\n…\nn x 10 = …\nExample for 3: 3 x 1 = 3, 3 x 2 = 6, … 3 x 10 = 30",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int n;
            cin >> n;
            for (int i = 1; i <= 10; i++)
                cout << n << " x " << i << " = " << n * i << endl;
            return 0;
        }
        CPP,
        'require' => ['\bfor\s*\(' => 'Use a for loop.'],
        'match' => 'tail',
        'tests' => [
            ['in' => '3', 'out' => "3 x 1 = 3\n3 x 2 = 6\n3 x 3 = 9\n3 x 4 = 12\n3 x 5 = 15\n3 x 6 = 18\n3 x 7 = 21\n3 x 8 = 24\n3 x 9 = 27\n3 x 10 = 30"],
            ['in' => '7', 'out' => "7 x 1 = 7\n7 x 2 = 14\n7 x 3 = 21\n7 x 4 = 28\n7 x 5 = 35\n7 x 6 = 42\n7 x 7 = 49\n7 x 8 = 56\n7 x 9 = 63\n7 x 10 = 70", 'hidden' => true],
        ],
        'hints' => [
            'The loop counter i goes from 1 to 10.',
            'Inside the loop print n, " x ", i, " = ", n * i and endl.',
            'for (int i = 1; i <= 10; i++) cout << n << " x " << i << " = " << n * i << endl;',
        ],
        'explain' => 'for (initialization; test; update) — the module\'s 4 steps: init once, test, body, update, test again…',
    ],
    [
        'id' => 44,
        'title' => 'do-while Always Runs Once',
        'mode' => 'predict',
        'game' => 'Output Oracle',
        'chapter' => '3.5.2',
        'concepts' => ['while'],
        'story' => 'The do-while machine starts before it checks.',
        'task' => 'Type exactly what is printed.',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int k = 10;
            do {
                cout << k << " ";
                k++;
            } while (k < 5);
            cout << "end" << endl;
            return 0;
        }
        CPP,
        'answer' => '10 end',
        'hints' => [
            'do-while runs the body FIRST, then checks the condition.',
            'After the first round k is 11. Is 11 < 5?',
            'One round only: "10 " then "end".',
        ],
        'explain' => 'Use do-while for menus and input validation — things that must happen at least once.',
    ],
    [
        'id' => 45,
        'title' => 'Digit Counter',
        'mode' => 'code',
        'game' => 'Bug Bounty & Edge-Case Arena',
        'chapter' => '3.5',
        'concepts' => ['while', 'arithmetic'],
        'story' => 'Count the digits of a number by chopping off the last digit again and again.',
        'task' => "Read a non-negative whole number and print how many digits it has.\nCareful: 0 has 1 digit!",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int n, count = 0;
            cin >> n;
            do {
                count++;
                n /= 10;
            } while (n > 0);
            cout << count << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '12345', 'out' => '5'],
            ['in' => '7', 'out' => '1'],
            ['in' => '1000', 'out' => '4', 'hidden' => true],
            ['in' => '0', 'out' => '1', 'hidden' => true],
        ],
        'hints' => [
            'n / 10 removes the last digit (1234 / 10 = 123). Count how many times you can do it.',
            'With while (n > 0) the number 0 gives 0 digits — wrong! Which loop runs at least once?',
            'do { count++; n /= 10; } while (n > 0);',
        ],
        'explain' => 'Edge cases like 0 are exactly where while and do-while behave differently.',
    ],
    [
        'id' => 46,
        'title' => 'Input Validator',
        'mode' => 'code',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '3.5',
        'concepts' => ['while', 'if', 'input'],
        'story' => 'The module uses loops to validate input. Reject bad values until a good one arrives.',
        'task' => "Keep reading whole numbers. For each number outside 1..10 print Invalid.\nWhen a number from 1 to 10 arrives, print Accepted N and stop.\nInput 15 -2 7 → Invalid Invalid Accepted 7",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int n;
            cin >> n;
            while (n < 1 || n > 10) {
                cout << "Invalid" << endl;
                cin >> n;
            }
            cout << "Accepted " << n << endl;
            return 0;
        }
        CPP,
        'tests' => [
            ['in' => '15 -2 7', 'out' => "Invalid\nInvalid\nAccepted 7"],
            ['in' => '1', 'out' => 'Accepted 1'],
            ['in' => '0 11 100 10', 'out' => "Invalid\nInvalid\nInvalid\nAccepted 10", 'hidden' => true],
        ],
        'hints' => [
            'Read once before the loop. The loop runs WHILE the value is bad.',
            'Bad means n < 1 OR n > 10. Inside the loop: print Invalid, then read again.',
            'while (n < 1 || n > 10) { cout << "Invalid" << endl; cin >> n; }',
        ],
        'explain' => 'If you forget to read again inside the loop, n never changes → infinite loop (try it and watch the time limit).',
    ],
    [
        'id' => 47,
        'title' => 'break & continue',
        'mode' => 'predict',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '3.5',
        'concepts' => ['break_continue', 'for'],
        'story' => 'continue skips a round. break shuts the machine down.',
        'task' => 'Type exactly what is printed (numbers separated by spaces).',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            for (int i = 1; i <= 10; i++) {
                if (i % 3 == 0)
                    continue;
                if (i > 7)
                    break;
                cout << i << " ";
            }
            cout << endl;
            return 0;
        }
        CPP,
        'answer' => '1 2 4 5 7',
        'hints' => [
            'Multiples of 3 (3, 6, 9) are skipped by continue.',
            'The first number above 7 that is NOT skipped stops the loop.',
            '8 % 3 is 2, so 8 reaches the break.',
        ],
        'explain' => 'continue → jump to the update (i++). break → leave the loop completely.',
    ],
    [
        'id' => 48,
        'title' => 'Star Triangle',
        'mode' => 'code',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '3.5',
        'concepts' => ['nested_loops', 'for'],
        'story' => 'Nested loops: a loop inside a loop draws shapes.',
        'task' => "Read n and print a triangle of stars: row 1 has 1 star, row 2 has 2 stars … row n has n stars.\nn = 3:\n*\n**\n***",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int n;
            cin >> n;
            for (int row = 1; row <= n; row++) {
                for (int s = 1; s <= row; s++)
                    cout << "*";
                cout << endl;
            }
            return 0;
        }
        CPP,
        'match' => 'exact',
        'tests' => [
            ['in' => '3', 'out' => "*\n**\n***"],
            ['in' => '5', 'out' => "*\n**\n***\n****\n*****"],
            ['in' => '1', 'out' => '*', 'hidden' => true],
        ],
        'hints' => [
            'The outer loop counts rows. The inner loop prints the stars of one row.',
            'Row number r needs r stars. After the inner loop, print endl.',
            'for (row 1..n) { for (s 1..row) cout << "*"; cout << endl; }',
        ],
        'explain' => 'Nested loops run the inner loop completely for every round of the outer loop — the base of tables and grids.',
    ],
    [
        'id' => 49,
        'title' => 'Sum Until Zero',
        'mode' => 'code',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '3.5',
        'concepts' => ['while', 'arithmetic'],
        'story' => 'A sentinel value (0) tells the machine to stop.',
        'task' => "Read whole numbers until 0 is entered. Then print:\nSum: <sum of the numbers>\nCount: <how many numbers before the 0>",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int x, sum = 0, count = 0;
            cin >> x;
            while (x != 0) {
                sum += x;
                count++;
                cin >> x;
            }
            cout << "Sum: " << sum << endl;
            cout << "Count: " << count << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '4 5 6 0', 'out' => "Sum: 15\nCount: 3"],
            ['in' => '0', 'out' => "Sum: 0\nCount: 0"],
            ['in' => '-5 10 -5 3 0', 'out' => "Sum: 3\nCount: 4", 'hidden' => true],
        ],
        'hints' => [
            'You need a counter (count++) and an accumulator (sum += x), both starting at 0.',
            'Read the first number before the loop; loop while it is not 0; read the next one at the end of the loop.',
            'while (x != 0) { sum += x; count++; cin >> x; }',
        ],
        'explain' => 'The sentinel (0) is not part of the data — that is why it is not added or counted.',
    ],
    [
        'id' => 50,
        'title' => 'Infinite Loop Overheat',
        'mode' => 'debug',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '3.5',
        'concepts' => ['while', 'errors'],
        'story' => '⚠ The machine is overheating! This loop never stops.',
        'task' => "Fix the loop so it prints the even numbers from 2 to 20 on one line:\n2 4 6 8 10 12 14 16 18 20",
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int i = 2;
            while (i <= 20) {
                cout << i << " ";
                i--;
            }
            cout << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int i = 2;
            while (i <= 20) {
                cout << i << " ";
                i += 2;
            }
            cout << endl;
            return 0;
        }
        CPP,
        'tests' => [['out' => '2 4 6 8 10 12 14 16 18 20']],
        'hints' => [
            'Press Run: the time limit is exceeded. Which variable must change so that i <= 20 becomes false?',
            'i-- makes i SMALLER — it will always be <= 20.',
            'Change i-- to i += 2.',
        ],
        'explain' => 'An infinite loop happens when the update moves the variable the wrong way (or not at all).',
    ],
];
