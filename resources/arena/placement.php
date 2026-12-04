<?php

/*
| Placement check (about 5 minutes). One or two questions per tier.
| A student starts in the first tier where a question is answered wrongly.
*/

return [
    ['tier' => 1, 'q' => 'Which translator turns a whole C++ program into machine code before it runs?', 'options' => ['Interpreter', 'Compiler', 'Assembler', 'Browser'], 'answer' => 1],
    ['tier' => 1, 'q' => 'What does this print?', 'code' => "cout << \"A\";\ncout << \"B\" << endl;", 'options' => ['A B', "A\nB", 'AB', 'BA'], 'answer' => 2],
    ['tier' => 2, 'q' => 'Which data type should store the value 3.75?', 'options' => ['int', 'char', 'double', 'bool'], 'answer' => 2],
    ['tier' => 3, 'q' => 'What is the value of 17 / 5 + 17 % 5 in C++ (int values)?', 'options' => ['5', '5.4', '6', '3'], 'answer' => 0],
    ['tier' => 4, 'q' => 'What does this print?', 'code' => "int x = 7;\nif (x > 10) cout << \"A\";\nelse if (x > 5) cout << \"B\";\nelse cout << \"C\";", 'options' => ['A', 'B', 'C', 'BC'], 'answer' => 1],
    ['tier' => 5, 'q' => 'How many times does this loop print "Hi"?', 'code' => "for (int i = 0; i < 10; i += 3)\n    cout << \"Hi\";", 'options' => ['3', '4', '10', '9'], 'answer' => 1],
    ['tier' => 6, 'q' => 'What does this print?', 'code' => "void f(int &a) { a = a * 2; }\n\nint x = 4;\nf(x);\ncout << x;", 'options' => ['4', '8', '2', 'Error'], 'answer' => 1],
    ['tier' => 7, 'q' => 'int a[4] = {2, 4, 6, 8}; — what is a[1] + a[3]?', 'options' => ['8', '10', '12', '14'], 'answer' => 2],
    ['tier' => 8, 'q' => 'What does this print?', 'code' => "int x = 5;\nint *p = &x;\n*p = *p + 1;\ncout << x;", 'options' => ['5', '6', 'the address of x', 'Error'], 'answer' => 1],
    ['tier' => 9, 'q' => 'struct P { int age; }; P s; — how do you set age to 12?', 'options' => ['s->age = 12;', 'P.age = 12;', 's.age = 12;', 'age(s) = 12;'], 'answer' => 2],
    ['tier' => 10, 'q' => 'Which line opens a file named data.txt for READING?', 'options' => ['ofstream f("data.txt");', 'ifstream f("data.txt");', 'cin >> "data.txt";', 'fopen data.txt'], 'answer' => 1],
];
