<?php

// Tier 2 — Data Forge (Module Chapter 2.4–2.7)

return [
    [
        'id' => 11,
        'title' => 'Identifier Inspector',
        'mode' => 'quiz',
        'game' => 'Identifier Inspector',
        'chapter' => '2.4',
        'concepts' => ['identifiers'],
        'story' => 'The inspector checks every name before it enters the forge.',
        'task' => 'Answer every question correctly.',
        'questions' => [
            ['q' => 'Which one is a VALID identifier?', 'options' => ['2ndPlace', 'total_marks', 'my-age', 'float'], 'answer' => 1],
            ['q' => 'Which one is a C++ keyword?', 'options' => ['main', 'cout', 'int', 'Total'], 'answer' => 2],
            ['q' => 'Are "Sum" and "sum" the same identifier in C++?', 'options' => ['Yes, always', 'No — C++ is case-sensitive', 'Only inside main()', 'Only for int variables'], 'answer' => 1],
            ['q' => 'Which line is a correct ONE-line comment?', 'options' => ['# this is a comment', '<!-- comment -->', '// this is a comment', '** comment **'], 'answer' => 2],
            ['q' => 'What does the compiler do with comments?', 'options' => ['Prints them', 'Ignores them', 'Runs them first', 'Turns them into variables'], 'answer' => 1],
        ],
        'hints' => [
            'Identifiers may use letters, digits and _, but can\'t start with a digit or contain "-".',
            'Keywords are reserved words like int, double, if, while, return. main and cout are names, not keywords.',
            'total_marks / int / No / // comment / Ignores them',
        ],
        'explain' => 'Good names make programs readable: totalMarks, student_age, PI. Comments explain your code to humans; the compiler skips them.',
    ],
    [
        'id' => 12,
        'title' => 'Type Matcher',
        'mode' => 'fill',
        'game' => 'Type Matcher',
        'chapter' => '2.5',
        'concepts' => ['types'],
        'story' => 'Each value needs a container of the right shape.',
        'task' => 'Choose the best data type for each variable.',
        'template' => <<<'CPP'
        [[0]] age = 15;
        [[1]] price = 12.75;
        [[2]] grade = 'A';
        [[3]] passed = true;
        [[4]] city = "Dire Dawa";
        CPP,
        'slots' => [
            ['options' => ['int', 'double', 'char', 'bool', 'string'], 'answer' => 'int'],
            ['options' => ['int', 'double', 'char', 'bool', 'string'], 'answer' => ['double', 'float']],
            ['options' => ['int', 'double', 'char', 'bool', 'string'], 'answer' => 'char'],
            ['options' => ['int', 'double', 'char', 'bool', 'string'], 'answer' => 'bool'],
            ['options' => ['int', 'double', 'char', 'bool', 'string'], 'answer' => 'string'],
        ],
        'hints' => [
            'Whole numbers, numbers with a decimal point, one character, true/false, and text.',
            'Single quotes \'A\' = one char. Double quotes "…" = a string of text.',
            'int / double / char / bool / string',
        ],
        'explain' => 'int → whole numbers, double/float → decimals, char → one character, bool → true/false, string → text (needs #include <string>).',
    ],
    [
        'id' => 13,
        'title' => 'Variables in Motion',
        'mode' => 'predict',
        'game' => 'Output Oracle',
        'chapter' => '2.6',
        'concepts' => ['types'],
        'story' => 'A variable is a box. When you copy a box, do they stay connected?',
        'task' => 'Type exactly what this program prints.',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int a = 5;
            int b = a;
            a = 10;
            cout << a << " " << b << endl;
            return 0;
        }
        CPP,
        'answer' => '10 5',
        'hints' => [
            'b = a copies the VALUE of a at that moment.',
            'Changing a later does not change b.',
            'a is 10, b is still 5.',
        ],
        'explain' => 'Assignment copies a value. After the copy, the two variables are independent.',
    ],
    [
        'id' => 14,
        'title' => 'Echo Chamber',
        'mode' => 'code',
        'game' => 'Hello Terminal',
        'chapter' => '2.3',
        'concepts' => ['input', 'output'],
        'story' => 'The terminal repeats what you say. Teach it to listen with cin.',
        'task' => "Read one whole number and print:\nYou entered N\n(where N is the number).",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int n;
            cin >> n;
            cout << "You entered " << n << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '7', 'out' => 'You entered 7'],
            ['in' => '2025', 'out' => 'You entered 2025'],
            ['in' => '-3', 'out' => 'You entered -3', 'hidden' => true],
        ],
        'hints' => [
            'Declare an int variable, then read it with cin >> variable;',
            'Print text and the variable together: cout << "You entered " << n;',
            'int n; cin >> n; cout << "You entered " << n << endl;',
        ],
        'explain' => 'cin >> stores what the user types into a variable. You can print prompts like "Enter a number:" — the Arena only checks the end of your output.',
    ],
    [
        'id' => 15,
        'title' => 'Swap Machine',
        'mode' => 'blocks',
        'game' => 'Block Builder',
        'chapter' => '2.6',
        'concepts' => ['types', 'input'],
        'story' => 'Two boxes must swap their contents. You need a third, empty box.',
        'task' => 'Build a program that reads a and b, swaps them using temp, and prints the new a and b.',
        'fixed_top' => "#include <iostream>\nusing namespace std;",
        'solution' => <<<'CPP'
        int main() {
        int a, b, temp;
        cin >> a >> b;
        temp = a;
        a = b;
        b = temp;
        cout << a << " " << b << endl;
        return 0;
        }
        CPP,
        'decoys' => ['b = a;'],
        'tests' => [['in' => '3 8', 'out' => '8 3'], ['in' => '10 -2', 'out' => '-2 10']],
        'hints' => [
            'Declare and read the variables first.',
            'Save a in temp BEFORE you overwrite a. If you do a = b; b = a; both become the same!',
            'temp = a; a = b; b = temp;',
        ],
        'explain' => 'The three-step swap with a temporary variable is used again in sorting (Tier 9).',
    ],
    [
        'id' => 16,
        'title' => 'Invisible Ink',
        'mode' => 'predict',
        'game' => 'Output Oracle',
        'chapter' => '2.4',
        'concepts' => ['identifiers', 'output'],
        'story' => 'Some of this code is written in invisible ink (comments).',
        'task' => 'Which option shows what the program prints?',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            // cout << "A";
            cout << "B";
            /* cout << "C";
               cout << "D"; */
            cout << "E"; // cout << "F";
            return 0;
        }
        CPP,
        'options' => ['ABCDEF', 'BE', 'BEF', 'B'],
        'answer' => 1,
        'hints' => [
            '// hides the rest of ONE line.',
            '/* … */ hides everything between them, even many lines.',
            'Only "B" and "E" are outside comments.',
        ],
        'explain' => 'Commenting out lines is a common way to test parts of a program without deleting code.',
    ],
    [
        'id' => 17,
        'title' => 'Circle Constant',
        'mode' => 'code',
        'game' => 'Hello Terminal',
        'chapter' => '2.7',
        'concepts' => ['constants', 'types', 'input'],
        'story' => 'The forge needs a value that must NEVER change: PI.',
        'task' => "Declare a constant PI = 3.14159, read the radius (a decimal number) and print:\nArea = <area>\nUse area = PI * r * r and print with plain cout.",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            const double PI = 3.14159;
            double r;
            cin >> r;
            cout << "Area = " << PI * r * r << endl;
            return 0;
        }
        CPP,
        'require' => ['\bconst\b|#\s*define' => 'Use a constant for PI (const double PI = 3.14159; or #define).'],
        'match' => 'tail',
        'tests' => [
            ['in' => '2', 'out' => 'Area = 12.5664'],
            ['in' => '1', 'out' => 'Area = 3.14159'],
            ['in' => '10', 'out' => 'Area = 314.159', 'hidden' => true],
        ],
        'hints' => [
            'const double PI = 3.14159; — the word const makes it unchangeable.',
            'The radius can be a decimal, so read it into a double.',
            'cout << "Area = " << PI * r * r << endl;',
        ],
        'explain' => 'Constants protect important values. Try writing PI = 3; after declaring it — the compiler stops you!',
    ],
    [
        'id' => 18,
        'title' => 'Pocket Money',
        'mode' => 'code',
        'game' => 'Hello Terminal',
        'chapter' => '2.6',
        'concepts' => ['input', 'types', 'arithmetic'],
        'story' => 'Hanna saves the same amount of birr every day. How much after some days?',
        'task' => "Read two whole numbers: birr per day and number of days. Print:\nTotal: <total> birr",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int perDay, days;
            cin >> perDay >> days;
            cout << "Total: " << perDay * days << " birr" << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '20 7', 'out' => 'Total: 140 birr'],
            ['in' => '5 30', 'out' => 'Total: 150 birr'],
            ['in' => '0 10', 'out' => 'Total: 0 birr', 'hidden' => true],
        ],
        'hints' => [
            'You can read two numbers in one statement: cin >> a >> b;',
            'Multiply them with *.',
            'cout << "Total: " << perDay * days << " birr" << endl;',
        ],
        'explain' => 'Input → process → output: the same pattern as the shop algorithm in Tier 1.',
    ],
    [
        'id' => 19,
        'title' => 'The Undeclared Mystery',
        'mode' => 'debug',
        'game' => 'Compiler Error Detective',
        'chapter' => '2.6',
        'concepts' => ['types', 'errors', 'identifiers'],
        'story' => 'Someone wrote this in a hurry. The compiler says names "were not declared".',
        'task' => "Fix the program so it reads two whole numbers and prints:\nSum = <sum>",
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int first, second;
            cin >> first >> Second;
            total = first + second;
            cout << "Sum = " << Total << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int first, second;
            cin >> first >> second;
            int total = first + second;
            cout << "Sum = " << total << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '4 5', 'out' => 'Sum = 9'],
            ['in' => '-10 3', 'out' => 'Sum = -7'],
        ],
        'hints' => [
            'C++ is case-sensitive: Second and second are different names.',
            'A variable must be declared (with its type) before it is used. Is total declared?',
            'Use second (lowercase), declare int total = first + second; and print total (lowercase).',
        ],
        'explain' => '"was not declared in this scope" is the most common beginner error: a typo, wrong capital letter, or a missing declaration.',
    ],
    [
        'id' => 20,
        'title' => 'Student ID Card',
        'mode' => 'code',
        'game' => 'Hello Terminal',
        'chapter' => '2.5',
        'concepts' => ['types', 'input', 'output'],
        'story' => 'Print an ID card for each new camper.',
        'task' => "Read a first name (one word), an age (whole number) and a grade letter (one character). Print:\nName: <name>\nAge: <age>\nGrade: <grade>",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <string>
        using namespace std;
        int main() {
            string name;
            int age;
            char grade;
            cin >> name >> age >> grade;
            cout << "Name: " << name << endl;
            cout << "Age: " << age << endl;
            cout << "Grade: " << grade << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => 'Hanna 15 A', 'out' => "Name: Hanna\nAge: 15\nGrade: A"],
            ['in' => 'Yonas 16 B', 'out' => "Name: Yonas\nAge: 16\nGrade: B", 'hidden' => true],
        ],
        'hints' => [
            'Use three variables with three different types.',
            'string for the name (#include <string>), int for age, char for grade.',
            'string name; int age; char grade; cin >> name >> age >> grade;',
        ],
        'explain' => 'One cin can read values of different types in a row — it splits the input at spaces.',
    ],
];
