<?php

// Tier 6 — Function Lab & Recursion Tower (Module Chapter 4)

return [
    [
        'id' => 51,
        'title' => 'Function Anatomy',
        'mode' => 'quiz',
        'game' => 'Function Lab',
        'chapter' => '4.1–4.3',
        'concepts' => ['functions'],
        'story' => 'Dissect a function in the lab.',
        'task' => 'Answer every question about this function.',
        'questions' => [
            ['q' => 'In this function, what is the RETURN TYPE?', 'code' => "double average(int a, int b) {\n    return (a + b) / 2.0;\n}", 'options' => ['int', 'double', 'average', 'return'], 'answer' => 1],
            ['q' => 'Which line is a function PROTOTYPE?', 'options' => ['double average(int a, int b);', 'average(3, 4);', 'return (a + b) / 2.0;', '{ }'], 'answer' => 0],
            ['q' => 'In the call average(3, 4), the values 3 and 4 are called…', 'options' => ['arguments', 'prototypes', 'return types', 'headers'], 'answer' => 0],
            ['q' => 'A function that does not return any value has return type…', 'options' => ['int', 'null', 'void', 'empty'], 'answer' => 2],
            ['q' => 'Why do we need a prototype?', 'options' => ['To make the program faster', 'So the function can be called before its definition appears', 'To print the function', 'It is never needed'], 'answer' => 1],
        ],
        'hints' => [
            'returnType name(parameters) { body }',
            'A prototype is the header followed by a semicolon. Values passed in a call are arguments.',
            'double / the line ending with ; / arguments / void / call before definition',
        ],
        'explain' => 'Functions break a big program into small modules — like chapters of a book.',
    ],
    [
        'id' => 52,
        'title' => 'Build a Function',
        'mode' => 'blocks',
        'game' => 'Function Lab',
        'chapter' => '4.2–4.3',
        'concepts' => ['functions'],
        'story' => 'Assemble a program with a prototype, a call and a definition.',
        'task' => 'Arrange the blocks: prototype first, then main (which reads n and prints square(n)), then the function definition.',
        'fixed_top' => "#include <iostream>\nusing namespace std;",
        'solution' => <<<'CPP'
        int square(int x);
        int main() {
        int n;
        cin >> n;
        cout << square(n) << endl;
        return 0;
        }
        int square(int x) {
        return x * x;
        }
        CPP,
        'decoys' => ['void square(int x) {', 'return x * 2;'],
        'tests' => [['in' => '4', 'out' => '16'], ['in' => '-3', 'out' => '9'], ['in' => '0', 'out' => '0']],
        'hints' => [
            'The prototype ends with ; and comes before main.',
            'The definition has the same header as the prototype but with a body { … }.',
            'square must RETURN x * x — a void function cannot return a value.',
        ],
        'explain' => 'Prototype → call → definition. The prototype lets main call square even though its body comes later.',
    ],
    [
        'id' => 53,
        'title' => 'Pass by Value',
        'mode' => 'predict',
        'game' => 'Function Lab',
        'chapter' => '4.5',
        'concepts' => ['parameters'],
        'story' => 'The function receives a photocopy of the variable.',
        'task' => 'What does the program print?',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        void addTen(int x) {
            x = x + 10;
        }

        int main() {
            int a = 5;
            addTen(a);
            cout << a << endl;
            return 0;
        }
        CPP,
        'options' => ['15', '5', '10', '0'],
        'answer' => 1,
        'hints' => [
            'In pass by value the parameter x is a COPY of a.',
            'Changing the copy does not change the original.',
            'a is still 5.',
        ],
        'explain' => 'Pass by value protects the caller\'s variables. To change them, use a reference parameter (next level).',
    ],
    [
        'id' => 54,
        'title' => 'Pass by Reference',
        'mode' => 'predict',
        'game' => 'Function Lab',
        'chapter' => '4.6',
        'concepts' => ['parameters'],
        'story' => 'Now the function gets the ORIGINAL, not a copy. Notice the &.',
        'task' => 'Type what the program prints.',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        void addTen(int &x) {
            x = x + 10;
        }

        int main() {
            int a = 5;
            addTen(a);
            addTen(a);
            cout << a << endl;
            return 0;
        }
        CPP,
        'answer' => '25',
        'hints' => [
            'int &x makes x another name (a reference) for a.',
            'Each call really adds 10 to a.',
            '5 + 10 + 10',
        ],
        'explain' => 'Reference parameters (int &x) let a function change the caller\'s variable — used for swap and for returning several results.',
    ],
    [
        'id' => 55,
        'title' => 'maxOf Function',
        'mode' => 'code',
        'game' => 'Function Lab',
        'chapter' => '4.2',
        'concepts' => ['functions', 'if'],
        'story' => 'main is already written. The lab needs you to build the function.',
        'task' => 'Write the function int maxOf(int a, int b) that returns the larger of a and b. Do not change main.',
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        // write the function maxOf here


        int main() {
            int a, b;
            cin >> a >> b;
            cout << maxOf(a, b) << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int maxOf(int a, int b) {
            if (a > b) return a;
            return b;
        }
        int main() {
            int a, b;
            cin >> a >> b;
            cout << maxOf(a, b) << endl;
            return 0;
        }
        CPP,
        'require' => ['int\s+maxOf\s*\(\s*int\s+\w+\s*,\s*int\s+\w+\s*\)\s*\{' => 'Define the function: int maxOf(int a, int b) { … }'],
        'match' => 'tail',
        'tests' => [
            ['in' => '3 8', 'out' => '8'],
            ['in' => '10 -2', 'out' => '10'],
            ['in' => '5 5', 'out' => '5', 'hidden' => true],
            ['in' => '-7 -3', 'out' => '-3', 'hidden' => true],
        ],
        'hints' => [
            'The function header is int maxOf(int a, int b).',
            'Inside: compare a and b and RETURN the bigger one.',
            'int maxOf(int a, int b) { if (a > b) return a; return b; }',
        ],
        'explain' => 'Once maxOf exists you can reuse it: maxOf(maxOf(a, b), c) gives the largest of three!',
    ],
    [
        'id' => 56,
        'title' => 'Swap by Reference',
        'mode' => 'code',
        'game' => 'Function Lab',
        'chapter' => '4.6',
        'concepts' => ['parameters', 'functions'],
        'story' => 'Build a swap function that really changes the caller\'s variables.',
        'task' => 'Write void swapValues(int &a, int &b) that swaps the two values. main is given.',
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        // write swapValues here


        int main() {
            int x, y;
            cin >> x >> y;
            swapValues(x, y);
            cout << x << " " << y << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        void swapValues(int &a, int &b) {
            int t = a;
            a = b;
            b = t;
        }
        int main() {
            int x, y;
            cin >> x >> y;
            swapValues(x, y);
            cout << x << " " << y << endl;
            return 0;
        }
        CPP,
        'require' => ['void\s+swapValues\s*\(\s*int\s*&' => 'swapValues must take reference parameters: void swapValues(int &a, int &b)'],
        'match' => 'tail',
        'tests' => [
            ['in' => '1 2', 'out' => '2 1'],
            ['in' => '-5 9', 'out' => '9 -5', 'hidden' => true],
        ],
        'hints' => [
            'Without & the function swaps copies and main sees no change.',
            'Use the temp-variable swap from Tier 2 inside the function.',
            'void swapValues(int &a, int &b) { int t = a; a = b; b = t; }',
        ],
        'explain' => 'The & in the parameter list makes a and b aliases of x and y in main.',
    ],
    [
        'id' => 57,
        'title' => 'Prime Detector',
        'mode' => 'code',
        'game' => 'Function Lab',
        'chapter' => '4.2',
        'concepts' => ['functions', 'for', 'if'],
        'story' => 'Primes guard the cipher lab. Write a detector function.',
        'task' => 'Write bool isPrime(int n) and use it: read n and print Prime or Not prime. (1 and 0 are not prime.)',
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        bool isPrime(int n) {
            // your code here
        }

        int main() {
            int n;
            cin >> n;
            if (isPrime(n))
                cout << "Prime" << endl;
            else
                cout << "Not prime" << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        bool isPrime(int n) {
            if (n < 2) return false;
            for (int d = 2; d * d <= n; d++)
                if (n % d == 0) return false;
            return true;
        }
        int main() {
            int n;
            cin >> n;
            if (isPrime(n)) cout << "Prime" << endl;
            else cout << "Not prime" << endl;
            return 0;
        }
        CPP,
        'require' => ['bool\s+isPrime\s*\(' => 'Keep the function bool isPrime(int n).'],
        'match' => 'tail',
        'tests' => [
            ['in' => '7', 'out' => 'Prime'],
            ['in' => '9', 'out' => 'Not prime'],
            ['in' => '2', 'out' => 'Prime', 'hidden' => true],
            ['in' => '1', 'out' => 'Not prime', 'hidden' => true],
            ['in' => '97', 'out' => 'Prime', 'hidden' => true],
            ['in' => '0', 'out' => 'Not prime', 'hidden' => true],
        ],
        'hints' => [
            'A prime has no divisors between 2 and n-1. Numbers below 2 are not prime.',
            'Loop d from 2; if n % d == 0 return false. After the loop return true.',
            'if (n < 2) return false; for (int d = 2; d < n; d++) if (n % d == 0) return false; return true;',
        ],
        'explain' => 'Speed-up: you only need to test divisors up to √n (d * d <= n).',
    ],
    [
        'id' => 58,
        'title' => 'Recursion Tower: Factorial',
        'mode' => 'predict',
        'game' => 'Recursion Tower',
        'chapter' => '4.7.1',
        'concepts' => ['recursion'],
        'story' => 'Each call stacks a new floor on the tower. Each return removes one.',
        'task' => 'What number is printed?',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int fact(int n) {
            if (n <= 1)          // base case
                return 1;
            return n * fact(n - 1);
        }

        int main() {
            cout << fact(5) << endl;
            return 0;
        }
        CPP,
        'answer' => '120',
        'visual' => ['type' => 'stack', 'frames' => ['fact(5)', 'fact(4)', 'fact(3)', 'fact(2)', 'fact(1) → 1'], 'returns' => ['1', '2 × 1 = 2', '3 × 2 = 6', '4 × 6 = 24', '5 × 24 = 120']],
        'hints' => [
            'fact(5) = 5 * fact(4) = 5 * 4 * fact(3) …',
            'The base case fact(1) returns 1 and the tower starts to come down.',
            '5 × 4 × 3 × 2 × 1',
        ],
        'explain' => 'Every recursive call waits on the call stack until the base case returns — then the answers multiply on the way back down.',
    ],
    [
        'id' => 59,
        'title' => 'Recursive GCD',
        'mode' => 'code',
        'game' => 'Recursion Tower',
        'chapter' => '4.7.2',
        'concepts' => ['recursion', 'functions'],
        'story' => 'Euclid\'s algorithm (from the module): gcd(a, b) = gcd(b, a % b), and gcd(a, 0) = a.',
        'task' => 'Write a RECURSIVE function int gcd(int a, int b). Read two numbers and print their greatest common divisor. No loops allowed!',
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int gcd(int a, int b) {
            // base case?
            // recursive step?
        }

        int main() {
            int a, b;
            cin >> a >> b;
            cout << gcd(a, b) << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int gcd(int a, int b) {
            if (b == 0) return a;
            return gcd(b, a % b);
        }
        int main() {
            int a, b;
            cin >> a >> b;
            cout << gcd(a, b) << endl;
            return 0;
        }
        CPP,
        'forbid' => ['\b(for|while)\b' => 'Solve it with recursion — loops are not allowed in this level.'],
        'require' => ['gcd\s*\([^;{]*\)\s*\{[\s\S]*gcd\s*\(' => 'gcd must call itself (recursion).'],
        'match' => 'tail',
        'tests' => [
            ['in' => '48 18', 'out' => '6'],
            ['in' => '17 5', 'out' => '1'],
            ['in' => '100 75', 'out' => '25', 'hidden' => true],
            ['in' => '7 0', 'out' => '7', 'hidden' => true],
        ],
        'visual' => ['type' => 'stack', 'frames' => ['gcd(48, 18)', 'gcd(18, 12)', 'gcd(12, 6)', 'gcd(6, 0) → 6'], 'returns' => ['6', '6', '6', '6']],
        'hints' => [
            'Base case first: when b is 0, the answer is a.',
            'Otherwise call gcd again with (b, a % b).',
            'if (b == 0) return a; return gcd(b, a % b);',
        ],
        'explain' => 'Without the base case the recursion never stops and the program crashes with a stack overflow.',
    ],
    [
        'id' => 60,
        'title' => 'Recursive Digit Sum',
        'mode' => 'code',
        'game' => 'Recursion Tower',
        'chapter' => '4.7',
        'concepts' => ['recursion'],
        'story' => 'Top floor of the tower: add the digits of a number recursively.',
        'task' => 'Write a recursive int sumDigits(int n): sumDigits(1234) = 1+2+3+4 = 10. Read n (n ≥ 0) and print the sum. No loops!',
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int sumDigits(int n) {

        }

        int main() {
            int n;
            cin >> n;
            cout << sumDigits(n) << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int sumDigits(int n) {
            if (n < 10) return n;
            return n % 10 + sumDigits(n / 10);
        }
        int main() {
            int n;
            cin >> n;
            cout << sumDigits(n) << endl;
            return 0;
        }
        CPP,
        'forbid' => ['\b(for|while)\b' => 'Use recursion — no loops in this level.'],
        'match' => 'tail',
        'tests' => [
            ['in' => '1234', 'out' => '10'],
            ['in' => '9', 'out' => '9'],
            ['in' => '0', 'out' => '0', 'hidden' => true],
            ['in' => '99999', 'out' => '45', 'hidden' => true],
        ],
        'hints' => [
            'n % 10 is the last digit, n / 10 is the rest of the number.',
            'Base case: a one-digit number (n < 10) is its own digit sum.',
            'return n % 10 + sumDigits(n / 10);',
        ],
        'explain' => 'Recursive thinking: solve a small piece (last digit) and let the same function handle the rest.',
    ],
];
