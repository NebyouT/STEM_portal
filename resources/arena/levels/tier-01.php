<?php

// Tier 1 — Boot Sequence (Module Chapter 1 and 2.1–2.3)

return [
    [
        'id' => 1,
        'title' => 'What Is a Program?',
        'mode' => 'quiz',
        'game' => 'Translator Quiz',
        'chapter' => '1.1',
        'concepts' => ['problem_solving'],
        'story' => 'Welcome, recruit! Before you touch the terminal, the Arena checks that you know what programming really is.',
        'task' => 'Answer every question correctly to boot the system.',
        'questions' => [
            ['q' => 'What is a program?', 'options' => ['A computer screen', 'A detailed set of instructions that tells a computer how to solve a problem', 'Any file saved on a flash disk', 'The keyboard and mouse'], 'answer' => 1],
            ['q' => 'The module compares a program to a recipe. In a recipe, the list of ingredients is like the program\'s…', 'options' => ['input data', 'compiler', 'monitor', 'errors'], 'answer' => 0],
            ['q' => 'Which skill means "coming up with a sequence of simple steps that solve the problem, independent of any language"?', 'options' => ['Typing skill', 'Algorithm development', 'Drawing skill', 'Networking'], 'answer' => 1],
            ['q' => 'Who produces the applications that most computer users use?', 'options' => ['Programmers', 'The CPU', 'The monitor', 'Nobody — they appear by themselves'], 'answer' => 0],
        ],
        'hints' => [
            'Think of the recipe example from Chapter 1.1.',
            'A program = instructions + input data. The steps of a solution that do not depend on a language are called an algorithm.',
            'Answers: instructions… / input data / algorithm development / programmers.',
        ],
        'explain' => 'A program is a precise list of instructions. Like following a recipe, the computer executes the steps in order until it finishes.',
    ],
    [
        'id' => 2,
        'title' => 'Algorithm Chef: Shop Total',
        'mode' => 'blocks',
        'lang' => 'text',
        'game' => 'Algorithm Chef',
        'chapter' => '1.2',
        'concepts' => ['problem_solving'],
        'story' => 'A shop in Dire Dawa needs a cashier algorithm. Customers buy several items of one product and pay cash.',
        'task' => 'Drag the pseudocode steps into the right order so the algorithm computes the total price and the change. One block is a trap!',
        'solution' => <<<'TXT'
        Start
        Input Unit Price, Quantity, Paying Amount
        Compute Total Price = Unit Price * Quantity
        Compute Change = Paying Amount - Total Price
        Display Total Price and Change
        Stop
        TXT,
        'decoys' => ['Compute Total Price = Unit Price + Quantity'],
        'hints' => [
            'Every algorithm starts with Start and ends with Stop. What must you know BEFORE you can compute anything?',
            'Input comes first, then the calculations, then output. Change needs the total, so the total comes first.',
            'Order: Start → Input → Total = Unit Price * Quantity → Change → Display → Stop. The "+" block is the trap.',
        ],
        'explain' => 'This is exactly the module\'s problem-solving example: Input → Process → Output. Writing steps like this BEFORE coding is algorithm design.',
    ],
    [
        'id' => 3,
        'title' => 'Algorithm Chef: Bigger Number',
        'mode' => 'blocks',
        'lang' => 'text',
        'game' => 'Algorithm Chef',
        'chapter' => '1.2',
        'concepts' => ['problem_solving'],
        'story' => 'The referee needs an algorithm that announces the larger of two scores.',
        'task' => 'Arrange the pseudocode so it reads two numbers A and B and displays the larger one.',
        'solution' => <<<'TXT'
        Start
        Read A and B
        If A > B then
        Display A
        Else
        Display B
        End If
        Stop
        TXT,
        'decoys' => ['If A = B then Stop'],
        'hints' => [
            'You need both numbers before you can compare them.',
            'The decision (If … Else … End If) decides which number to display.',
            'Start, Read A and B, If A > B then, Display A, Else, Display B, End If, Stop.',
        ],
        'explain' => 'A decision step in an algorithm becomes an if/else statement in C++ — you will build that in Tier 4.',
    ],
    [
        'id' => 4,
        'title' => 'Languages & Translators',
        'mode' => 'quiz',
        'game' => 'Translator Quiz',
        'chapter' => '1.3',
        'concepts' => ['languages'],
        'story' => 'The Arena speaks many languages. Show you know who translates what.',
        'task' => 'Answer every question correctly.',
        'questions' => [
            ['q' => 'Which language does the CPU understand directly?', 'options' => ['C++', 'Machine language (0s and 1s)', 'English', 'Python'], 'answer' => 1],
            ['q' => 'Which translator converts assembly language into machine code?', 'options' => ['Compiler', 'Interpreter', 'Assembler', 'Editor'], 'answer' => 2],
            ['q' => 'A COMPILER…', 'options' => ['translates the whole program before it runs', 'translates and runs one line at a time', 'only checks spelling', 'is a type of keyboard'], 'answer' => 0],
            ['q' => 'An INTERPRETER…', 'options' => ['translates the whole program into an .exe first', 'translates and executes the program line by line', 'turns assembly into machine code', 'stores data on disk'], 'answer' => 1],
            ['q' => 'C++ is a…', 'options' => ['low-level language', 'high-level language', 'machine language', 'markup language'], 'answer' => 1],
        ],
        'hints' => [
            'Low-level = close to the machine. High-level = close to human language.',
            'Assembler: assembly → machine code. Compiler: whole program at once. Interpreter: line by line.',
            'Answers: machine language / assembler / whole program / line by line / high-level.',
        ],
        'explain' => 'C++ is compiled: g++ (the compiler used by this Arena) turns your whole program into machine code before it runs.',
    ],
    [
        'id' => 5,
        'title' => 'Block Builder: Hello, World!',
        'mode' => 'blocks',
        'game' => 'Block Builder',
        'chapter' => '2.1',
        'concepts' => ['structure', 'output'],
        'story' => 'Every coder\'s first program. Build it from blocks — the real g++ compiler will check it!',
        'task' => 'Arrange the blocks into a complete C++ program that prints exactly: Hello, World!',
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
        cout << "Hello, World!" << endl;
        return 0;
        }
        CPP,
        'decoys' => ['cout >> "Hello, World!" << endl;', 'int main();'],
        'tests' => [['out' => 'Hello, World!']],
        'hints' => [
            'A C++ program starts with the #include line, then using namespace std;, then main().',
            'main\'s body is between { and }. Printing uses cout with << (arrows point toward cout). "int main();" with a semicolon is a trap.',
            '#include <iostream> → using namespace std; → int main() { → cout << … → return 0; → }',
        ],
        'explain' => '#include <iostream> gives you cout. Execution always starts at main(). "return 0;" tells the system the program ended successfully.',
    ],
    [
        'id' => 6,
        'title' => 'Parts of a Program',
        'mode' => 'fill',
        'game' => 'Fill the Gap',
        'chapter' => '2.1',
        'concepts' => ['structure'],
        'story' => 'The Welcome program lost some of its words. Put them back!',
        'task' => 'Choose the missing piece for every slot.',
        'template' => <<<'CPP'
        #include <[[0]]>
        using [[1]] std;

        int [[2]]() {
            cout [[3]] "Welcome to DDU Summer Camp";
            return [[4]];
        }
        CPP,
        'slots' => [
            ['options' => ['iostream', 'stdio', 'main', 'cout'], 'answer' => 'iostream'],
            ['options' => ['namespace', 'library', 'include', 'class'], 'answer' => 'namespace'],
            ['options' => ['main', 'start', 'program', 'begin'], 'answer' => 'main'],
            ['options' => ['<<', '>>', '=', '<'], 'answer' => '<<'],
            ['options' => ['0', 'end', 'stop', 'main'], 'answer' => '0'],
        ],
        'hints' => [
            'cout lives in the iostream header.',
            'The function where every C++ program starts is main. cout uses the "put to" operator.',
            'iostream / namespace / main / << / 0',
        ],
        'explain' => 'These five pieces appear in almost every program you will write this summer.',
    ],
    [
        'id' => 7,
        'title' => 'Output Oracle: Where Do Lines Break?',
        'mode' => 'predict',
        'game' => 'Output Oracle',
        'chapter' => '2.3',
        'concepts' => ['output'],
        'story' => 'The Oracle shows you code. You tell it the future.',
        'task' => 'Which option shows EXACTLY what this program prints?',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            cout << "Coding";
            cout << "Camp" << endl;
            cout << "DDU";
            return 0;
        }
        CPP,
        'options' => ["Coding Camp DDU", "CodingCamp\nDDU", "Coding\nCamp\nDDU", "CodingCampDDU"],
        'answer' => 1,
        'hints' => [
            'cout does NOT add spaces or new lines by itself.',
            'Only endl (or "\n") moves to a new line.',
            '"Coding" and "Camp" are printed next to each other, then endl, then "DDU".',
        ],
        'explain' => 'cout prints exactly what you give it. Spaces and new lines must be written yourself (" ", endl, "\n").',
    ],
    [
        'id' => 8,
        'title' => 'Hello Terminal: First Login',
        'mode' => 'code',
        'game' => 'Hello Terminal',
        'chapter' => '2.3',
        'concepts' => ['output', 'structure'],
        'story' => 'You are breaking into the training mainframe. The login screen must show two exact lines.',
        'task' => "Write a program that prints exactly these two lines:\nACCESS GRANTED\nWelcome, coder!",
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            // print the two lines here

            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            cout << "ACCESS GRANTED" << endl;
            cout << "Welcome, coder!" << endl;
            return 0;
        }
        CPP,
        'match' => 'exact',
        'tests' => [['out' => "ACCESS GRANTED\nWelcome, coder!"]],
        'hints' => [
            'You need two cout statements (or one with endl in the middle).',
            'Text must match exactly — capital letters, comma and exclamation mark included.',
            'cout << "ACCESS GRANTED" << endl;  then  cout << "Welcome, coder!" << endl;',
        ],
        'explain' => 'In the terminal, the exact text matters. Computers compare output character by character.',
    ],
    [
        'id' => 9,
        'title' => 'Compiler Error Detective #1',
        'mode' => 'debug',
        'game' => 'Compiler Error Detective',
        'chapter' => '2.10',
        'concepts' => ['errors', 'structure'],
        'story' => 'A corrupted file arrived from the old lab computer. g++ refuses to compile it.',
        'task' => "Press Run to see the compiler errors, then fix them. The program must print:\nReady\nSet\nGo!",
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            cout << "Ready" << endl
            cot << "Set" << endl;
            cout << "Go!" << endl;
            retrun 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            cout << "Ready" << endl;
            cout << "Set" << endl;
            cout << "Go!" << endl;
            return 0;
        }
        CPP,
        'match' => 'exact',
        'tests' => [['out' => "Ready\nSet\nGo!"]],
        'hints' => [
            'Read the FIRST error message — the line number points near the problem.',
            '"expected ; before …" means the line ABOVE is missing a semicolon. Look for spelling mistakes too.',
            'Add ; after the first cout, fix "cot" → "cout" and "retrun" → "return".',
        ],
        'explain' => 'These are syntax errors (Chapter 2.10): the compiler finds them before the program can run. Always fix the first error first — it often causes the others.',
    ],
    [
        'id' => 10,
        'title' => 'ASCII Badge',
        'mode' => 'code',
        'game' => 'Hello Terminal',
        'chapter' => '2.3',
        'concepts' => ['output'],
        'story' => 'Print your coder badge to finish the Boot Sequence!',
        'task' => "Print exactly this badge (4 lines):\n+--------+\n| DDU    |\n| CODER  |\n+--------+",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            cout << "+--------+" << endl;
            cout << "| DDU    |" << endl;
            cout << "| CODER  |" << endl;
            cout << "+--------+" << endl;
            return 0;
        }
        CPP,
        'match' => 'exact',
        'tests' => [['out' => "+--------+\n| DDU    |\n| CODER  |\n+--------+"]],
        'hints' => [
            'One cout per line is the easiest way.',
            'Count the spaces carefully: "| DDU    |" has 4 spaces after DDU, "| CODER  |" has 2.',
            'Four lines: cout << "+--------+" << endl; cout << "| DDU    |" << endl; …',
        ],
        'explain' => 'You finished Tier 1! You can now design an algorithm and write, compile and run a C++ program.',
    ],
];
