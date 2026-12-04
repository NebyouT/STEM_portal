<?php

// Tier 3 — Operator Reactor (Module Chapter 2.8–2.10)

return [
    [
        'id' => 21,
        'title' => 'The Integer Division Trap',
        'mode' => 'predict',
        'game' => 'Output Oracle',
        'chapter' => '2.8',
        'concepts' => ['arithmetic', 'conversion'],
        'story' => 'The reactor divides 7 by 2 in three different ways.',
        'task' => 'Type exactly what this program prints (one line, values separated by spaces).',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int a = 7, b = 2;
            cout << a / b << " " << a % b << " " << (double)a / b << endl;
            return 0;
        }
        CPP,
        'answer' => '3 1 3.5',
        'hints' => [
            'int / int gives an int: the fraction is thrown away.',
            '% gives the remainder. (double)a converts a to 7.0 BEFORE dividing.',
            '7/2 = 3, 7%2 = 1, 7.0/2 = 3.5',
        ],
        'explain' => 'Integer division is one of the most common logic errors. Convert one side to double when you need decimals.',
    ],
    [
        'id' => 22,
        'title' => 'Compound Assignment Chain',
        'mode' => 'predict',
        'game' => 'Output Oracle',
        'chapter' => '2.8.1',
        'concepts' => ['arithmetic'],
        'story' => 'The reactor core changes x five times. Follow it!',
        'task' => 'What number is printed?',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int x = 10;
            x += 5;
            x *= 2;
            x -= 4;
            x /= 2;
            x %= 7;
            cout << x << endl;
            return 0;
        }
        CPP,
        'answer' => '6',
        'hints' => [
            'x += 5 means x = x + 5. Write down x after every line.',
            '10 → 15 → 30 → 26 → 13 → ?',
            '13 % 7 = 6',
        ],
        'explain' => 'Compound operators (+=, -=, *=, /=, %=) are short forms of x = x op value.',
    ],
    [
        'id' => 23,
        'title' => 'Prefix vs Postfix',
        'mode' => 'predict',
        'game' => 'Output Oracle',
        'chapter' => '2.8.8',
        'concepts' => ['increment'],
        'story' => 'Two kinds of ++. One uses then adds, the other adds then uses.',
        'task' => 'Which option is printed?',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int a = 5;
            int b = a++;
            int c = ++a;
            cout << a << " " << b << " " << c << endl;
            return 0;
        }
        CPP,
        'options' => ['7 5 7', '7 6 7', '6 5 6', '7 5 6'],
        'answer' => 0,
        'hints' => [
            'b = a++ : b gets the OLD value, then a grows.',
            'After line 2: b = 5, a = 6. ++a grows a first, then c gets it.',
            'a = 7, b = 5, c = 7',
        ],
        'explain' => 'Postfix (a++) uses the value then increments. Prefix (++a) increments then uses the new value.',
    ],
    [
        'id' => 24,
        'title' => 'Operator Reactor',
        'mode' => 'fill',
        'game' => 'Fill the Gap',
        'chapter' => '2.8',
        'concepts' => ['arithmetic', 'logic', 'increment'],
        'story' => 'Five operator slots power the reactor. Pick the right ones.',
        'task' => 'Choose the operator that makes each comment true.',
        'template' => <<<'CPP'
        cout << (17 [[0]] 5);            // prints 2
        cout << (3 [[1]] 4);             // prints 12
        bool ok = (age >= 18 [[2]] hasID); // BOTH must be true
        if (x [[3]] 0) { }               // x is NOT zero
        count[[4]];                      // add 1 to count
        CPP,
        'slots' => [
            ['options' => ['/', '%', '-', '*'], 'answer' => '%'],
            ['options' => ['+', '*', '^', '%'], 'answer' => '*'],
            ['options' => ['||', '&&', '!', '=='], 'answer' => '&&'],
            ['options' => ['!=', '==', '=', '<>'], 'answer' => '!='],
            ['options' => ['++', '+1', '=+', '--'], 'answer' => '++'],
        ],
        'hints' => [
            '17 divided by 5 is 3 remainder 2.',
            '&& = AND (both true), || = OR (at least one). "Not equal" is written != in C++.',
            '% / * / && / != / ++',
        ],
        'explain' => 'Note: ^ is NOT power in C++ and <> is not "not equal". Use pow() from <cmath> and !=.',
    ],
    [
        'id' => 25,
        'title' => 'Precedence Puzzle',
        'mode' => 'predict',
        'game' => 'Output Oracle',
        'chapter' => '2.8.9',
        'concepts' => ['arithmetic', 'increment'],
        'story' => 'Who goes first: + or * ?',
        'task' => 'Which number is printed?',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            cout << 2 + 3 * 4 - 6 / 2 << endl;
            return 0;
        }
        CPP,
        'options' => ['17', '11', '7', '14'],
        'answer' => 1,
        'hints' => [
            '* and / are done before + and -.',
            '3 * 4 = 12 and 6 / 2 = 3. Then go left to right.',
            '2 + 12 - 3 = 11',
        ],
        'explain' => 'Same rules as in math class. When in doubt, add parentheses: (2 + 3) * 4 is 20.',
    ],
    [
        'id' => 26,
        'title' => 'Logic Gates',
        'mode' => 'predict',
        'game' => 'Loop & Condition Circuitry',
        'chapter' => '2.8.6',
        'concepts' => ['logic'],
        'story' => 'Four logic gates light up as 1 (true) or 0 (false).',
        'task' => 'Type the four digits printed (no spaces between them).',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            bool a = true, b = false;
            cout << (a && b) << (a || b) << (!a) << (a && !b) << endl;
            return 0;
        }
        CPP,
        'answer' => '0101',
        'hints' => [
            'cout prints true as 1 and false as 0.',
            'true && false = false; true || false = true; !true = false.',
            'a && !b is true && true.',
        ],
        'explain' => 'Truth tables: && is true only when both are true; || is true when at least one is true; ! flips the value.',
    ],
    [
        'id' => 27,
        'title' => 'Average of Three',
        'mode' => 'code',
        'game' => 'Hello Terminal',
        'chapter' => '2.9',
        'concepts' => ['conversion', 'arithmetic', 'input'],
        'story' => 'The average must not lose its decimals!',
        'task' => "Read three whole numbers and print their average as a decimal number:\nAverage = <value>\n(4 5 7 → Average = 5.33333)",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int a, b, c;
            cin >> a >> b >> c;
            double avg = (a + b + c) / 3.0;
            cout << "Average = " << avg << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '4 5 7', 'out' => 'Average = 5.33333'],
            ['in' => '2 3 4', 'out' => 'Average = 3'],
            ['in' => '1 2 2', 'out' => 'Average = 1.66667', 'hidden' => true],
        ],
        'hints' => [
            'If you write (a + b + c) / 3 with ints, you get 5 instead of 5.33333.',
            'Make one side a double: divide by 3.0, or use (double)(a + b + c) / 3.',
            'double avg = (a + b + c) / 3.0;',
        ],
        'explain' => 'Type conversion (2.9): when an int meets a double in an expression, the int is promoted to double.',
    ],
    [
        'id' => 28,
        'title' => 'sizeof Scanner',
        'mode' => 'code',
        'game' => 'Hello Terminal',
        'chapter' => '2.8.7',
        'concepts' => ['types'],
        'story' => 'Scan the memory size (in bytes) of four data types.',
        'task' => "Use the sizeof operator to print the size of char, int, double and bool, each on its own line:\nchar: 1\nint: 4\ndouble: 8\nbool: 1",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            cout << "char: " << sizeof(char) << endl;
            cout << "int: " << sizeof(int) << endl;
            cout << "double: " << sizeof(double) << endl;
            cout << "bool: " << sizeof(bool) << endl;
            return 0;
        }
        CPP,
        'require' => ['sizeof' => 'Use the sizeof operator (don\'t just type the numbers).'],
        'tests' => [['out' => "char: 1\nint: 4\ndouble: 8\nbool: 1"]],
        'hints' => [
            'sizeof(int) gives the number of bytes an int uses.',
            'Print a label and then the sizeof value on each line.',
            'cout << "char: " << sizeof(char) << endl;  … repeat for int, double, bool.',
        ],
        'explain' => 'A byte is 8 bits. A 4-byte int can hold values up to about 2 billion.',
    ],
    [
        'id' => 29,
        'title' => 'Compiler Error Detective #2',
        'mode' => 'debug',
        'game' => 'Compiler Error Detective',
        'chapter' => '2.10',
        'concepts' => ['errors', 'input'],
        'story' => 'This calculator has FOUR bugs. The compiler finds some; others hide.',
        'task' => "Fix the program. It reads two whole numbers and prints:\nSum: <a+b>\nProduct: <a*b>",
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int a, b;
            cin << a << b;
            cout << "Sum: << a + b << endl;
            cout << "Product: " << a + b << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int a, b;
            cin >> a >> b;
            cout << "Sum: " << a + b << endl;
            cout << "Product: " << a * b << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '3 4', 'out' => "Sum: 7\nProduct: 12"],
            ['in' => '-2 5', 'out' => "Sum: 3\nProduct: -10"],
        ],
        'hints' => [
            'cin uses >> (arrows point INTO the variable). A string must be closed with a second ".',
            'After it compiles, test it: is the product really a product? That is a LOGIC error.',
            'cin >> a >> b;   "Sum: " << a + b   and   a * b for the product.',
        ],
        'explain' => 'Syntax errors are caught by the compiler. Logic errors (+ instead of *) compile fine — only testing finds them!',
    ],
    [
        'id' => 30,
        'title' => 'Error Type Classifier',
        'mode' => 'quiz',
        'game' => 'Compiler Error Detective',
        'chapter' => '2.10',
        'concepts' => ['errors'],
        'story' => 'Sort each bug into the right jail cell.',
        'task' => 'Answer every question correctly.',
        'questions' => [
            ['q' => 'What kind of error is this?', 'code' => 'cout << "Hi" << endl   // missing ;', 'options' => ['Syntax error', 'Run-time error', 'Logic (design) error'], 'answer' => 0],
            ['q' => 'The program compiles, but crashes when the user enters 0:', 'code' => "int x;\ncin >> x;\ncout << 100 / x;", 'options' => ['Syntax error', 'Run-time error', 'Logic (design) error'], 'answer' => 1],
            ['q' => 'The program runs but prints the wrong area:', 'code' => 'double area = width + height;', 'options' => ['Syntax error', 'Run-time error', 'Logic (design) error'], 'answer' => 2],
            ['q' => 'Which errors does the COMPILER find?', 'options' => ['Syntax errors', 'Logic errors', 'All errors', 'None'], 'answer' => 0],
        ],
        'hints' => [
            'Syntax = grammar of the language. Run-time = happens while running. Logic = wrong idea/formula.',
            'Dividing by zero only happens when the program runs with that input.',
            'Syntax / Run-time / Logic / Syntax errors',
        ],
        'explain' => 'Chapter 2.10: design (logic), syntax and run-time errors. Testing with many inputs is how you find logic errors.',
    ],
];
