<?php

// Tier 8 — Pointer Surgeon & Cipher Lab (Module Chapter 5.4–5.8)

return [
    [
        'id' => 71,
        'title' => 'Address & Value',
        'mode' => 'predict',
        'game' => 'Pointer & Memory Surgeon',
        'chapter' => '5.4',
        'concepts' => ['pointers'],
        'story' => 'A pointer stores an address. Change the value at that address and the original changes too.',
        'task' => 'Type exactly what is printed.',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int x = 7;
            int *p = &x;
            *p = 20;
            cout << x << " " << *p << endl;
            x = x + 1;
            cout << *p << endl;
            return 0;
        }
        CPP,
        'answer' => "20 20\n21",
        'visual' => ['type' => 'memory', 'cells' => [
            ['name' => 'x', 'addr' => '0x1000', 'value' => '7 → 20 → 21'],
            ['name' => 'p', 'addr' => '0x1004', 'value' => '0x1000', 'points' => 'x'],
        ]],
        'hints' => [
            'p = &x stores the address of x in p.',
            '*p means "the value at the address in p" — that IS x.',
            '*p = 20 changes x to 20; later x becomes 21 and *p shows it.',
        ],
        'explain' => '& = "address of", * = "value at". A pointer and the variable it points to share the same memory cell.',
    ],
    [
        'id' => 72,
        'title' => 'Pointer Surgeon Basics',
        'mode' => 'quiz',
        'game' => 'Pointer & Memory Surgeon',
        'chapter' => '5.4–5.5',
        'concepts' => ['pointers'],
        'story' => 'Before surgery: the theory exam.',
        'task' => 'Answer every question correctly.',
        'questions' => [
            ['q' => 'int *p; — what can p store?', 'options' => ['A whole number like 5', 'The address of an int', 'A character', 'A function'], 'answer' => 1],
            ['q' => 'If p points to x, which expression gives the VALUE of x?', 'options' => ['p', '&p', '*p', '&x'], 'answer' => 2],
            ['q' => 'int a[4]; int *q = a; — q points to…', 'options' => ['a[0]', 'a[4]', 'the whole array copied', 'nothing'], 'answer' => 0],
            ['q' => 'Which is the safe way to say "this pointer points to nothing"?', 'options' => ['int *p = 0x0;', 'int *p = nullptr;', 'int *p = "none";', 'int *p = -1;'], 'answer' => 1],
            ['q' => 'What happens when you use *p while p is nullptr?', 'options' => ['It returns 0', 'The program crashes (segmentation fault)', 'It prints "null"', 'The compiler fixes it'], 'answer' => 1],
        ],
        'hints' => [
            'A pointer variable holds an address.',
            '* dereferences (follows the arrow). An array name is the address of its first element.',
            'address of an int / *p / a[0] / nullptr / crash',
        ],
        'explain' => 'Old code uses NULL or 0; modern C++ uses nullptr. Always check if (p != nullptr) before *p.',
    ],
    [
        'id' => 73,
        'title' => 'Pointer Arithmetic',
        'mode' => 'predict',
        'game' => 'Pointer & Memory Surgeon',
        'chapter' => '5.5',
        'concepts' => ['pointers', 'arrays'],
        'story' => 'Moving a pointer moves it whole elements, not bytes.',
        'task' => 'Type exactly what is printed (one line).',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int a[4] = {5, 10, 15, 20};
            int *p = a;
            p += 2;
            cout << *p << " " << *(p - 1) << " " << p[1] << " " << *a << endl;
            return 0;
        }
        CPP,
        'answer' => '15 10 20 5',
        'visual' => ['type' => 'memory', 'cells' => [
            ['name' => 'a[0]', 'addr' => '0x2000', 'value' => '5'],
            ['name' => 'a[1]', 'addr' => '0x2004', 'value' => '10'],
            ['name' => 'a[2]', 'addr' => '0x2008', 'value' => '15', 'points' => 'p'],
            ['name' => 'a[3]', 'addr' => '0x200C', 'value' => '20'],
        ]],
        'hints' => [
            'p starts at a[0]. p += 2 moves it to a[2].',
            '*(p - 1) is one element back. p[1] is the same as *(p + 1).',
            'a[2], a[1], a[3], a[0]',
        ],
        'explain' => 'a[i] is exactly *(a + i). That is why arrays and pointers work together so naturally.',
    ],
    [
        'id' => 74,
        'title' => 'Swap with Pointers',
        'mode' => 'code',
        'game' => 'Pointer & Memory Surgeon',
        'chapter' => '5.4',
        'concepts' => ['pointers', 'functions'],
        'story' => 'Same swap as before — but this time the surgeon uses pointers instead of references.',
        'task' => 'Write void swapPtr(int *a, int *b) that swaps the values the pointers point to. main is given.',
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        // write swapPtr here


        int main() {
            int x, y;
            cin >> x >> y;
            swapPtr(&x, &y);
            cout << x << " " << y << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        void swapPtr(int *a, int *b) {
            int t = *a;
            *a = *b;
            *b = t;
        }
        int main() {
            int x, y;
            cin >> x >> y;
            swapPtr(&x, &y);
            cout << x << " " << y << endl;
            return 0;
        }
        CPP,
        'require' => ['void\s+swapPtr\s*\(\s*int\s*\*' => 'swapPtr must take pointer parameters: void swapPtr(int *a, int *b)'],
        'match' => 'tail',
        'tests' => [
            ['in' => '3 4', 'out' => '4 3'],
            ['in' => '-1 100', 'out' => '100 -1', 'hidden' => true],
        ],
        'hints' => [
            'a and b are addresses. *a is the value at that address.',
            'Swap the VALUES: use *a and *b, not a and b.',
            'int t = *a; *a = *b; *b = t;',
        ],
        'explain' => 'main passes &x and &y (addresses). This is how C (and old C++) code changes the caller\'s variables.',
    ],
    [
        'id' => 75,
        'title' => 'C-string Toolkit',
        'mode' => 'fill',
        'game' => 'String & Cipher Lab',
        'chapter' => '5.7',
        'concepts' => ['strings'],
        'story' => 'The cipher lab works with old-school C-strings (char arrays).',
        'task' => 'Choose the correct function for each slot.',
        'template' => <<<'CPP'
        #include <[[0]]>
        char name[20] = "Dawit";
        char copy[20], greeting[40] = "Hello ";

        int len = [[1]](name);        // 5
        [[2]](copy, name);            // copy becomes "Dawit"
        [[3]](greeting, name);        // greeting becomes "Hello Dawit"
        if ([[4]](name, copy) == 0)   // are they equal?
            cout << "same";
        CPP,
        'slots' => [
            ['options' => ['cstring', 'iostream', 'cmath', 'string.cpp'], 'answer' => ['cstring', 'string.h']],
            ['options' => ['strlen', 'size', 'length', 'count'], 'answer' => 'strlen'],
            ['options' => ['strcpy', 'strcat', 'copy', 'strcmp'], 'answer' => 'strcpy'],
            ['options' => ['strcat', 'strcpy', 'append', 'join'], 'answer' => 'strcat'],
            ['options' => ['strcmp', 'strcpy', 'equals', 'compare'], 'answer' => 'strcmp'],
        ],
        'hints' => [
            'C-string functions start with "str" and live in <cstring> (old name <string.h>).',
            'len = length, cpy = copy, cat = concatenate (join), cmp = compare.',
            'cstring / strlen / strcpy / strcat / strcmp',
        ],
        'explain' => 'strcmp returns 0 when the strings are equal. Make sure the destination array is big enough for strcpy/strcat (buffer overflow, 5.7.3)!',
    ],
    [
        'id' => 76,
        'title' => 'Cipher Lab: Caesar Shift',
        'mode' => 'code',
        'game' => 'String & Cipher Lab',
        'chapter' => '5.7',
        'concepts' => ['strings', 'for', 'arithmetic'],
        'story' => 'An intercepted message must be encrypted with a Caesar cipher.',
        'task' => "Read a lowercase word and a shift k (0–25). Shift every letter k places forward, wrapping z → a.\nhello 3 → khoor   |   xyz 2 → zab",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <string>
        using namespace std;
        int main() {
            string w;
            int k;
            cin >> w >> k;
            for (int i = 0; i < (int)w.length(); i++)
                w[i] = (char)('a' + (w[i] - 'a' + k) % 26);
            cout << w << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => 'hello 3', 'out' => 'khoor'],
            ['in' => 'xyz 2', 'out' => 'zab'],
            ['in' => 'abc 0', 'out' => 'abc', 'hidden' => true],
            ['in' => 'zebra 25', 'out' => 'ydaqz', 'hidden' => true],
        ],
        'hints' => [
            'A char is a number: \'a\' is 97. w[i] - \'a\' gives 0 for a, 1 for b … 25 for z.',
            'Add k and use % 26 to wrap around, then add \'a\' again.',
            "w[i] = 'a' + (w[i] - 'a' + k) % 26;",
        ],
        'explain' => 'Characters are stored as numbers (ASCII). Arithmetic on chars powers ciphers, case conversion and more.',
    ],
    [
        'id' => 77,
        'title' => 'Vowel Counter',
        'mode' => 'code',
        'game' => 'String & Cipher Lab',
        'chapter' => '5.7.2',
        'concepts' => ['strings', 'if', 'for'],
        'story' => 'Count the vowels in a full line of text — spaces included.',
        'task' => 'Read a whole line (use getline) and print how many vowels (a, e, i, o, u — upper or lower case) it contains.',
        'solution' => <<<'CPP'
        #include <iostream>
        #include <string>
        using namespace std;
        int main() {
            string s;
            getline(cin, s);
            int count = 0;
            for (char ch : s) {
                char c = tolower(ch);
                if (c == 'a' || c == 'e' || c == 'i' || c == 'o' || c == 'u') count++;
            }
            cout << count << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => 'Dire Dawa University', 'out' => '8'],
            ['in' => 'C++ is fun', 'out' => '2'],
            ['in' => 'AEIOU aeiou', 'out' => '10', 'hidden' => true],
            ['in' => 'rhythm', 'out' => '0', 'hidden' => true],
        ],
        'hints' => [
            'cin >> stops at the first space. getline(cin, s) reads the whole line.',
            'Loop over every character. tolower(ch) makes \'A\' → \'a\' so you only test lowercase.',
            "if (c == 'a' || c == 'e' || c == 'i' || c == 'o' || c == 'u') count++;",
        ],
        'explain' => 'getline is the module\'s answer to reading strings with spaces (5.7.2 String Input).',
    ],
    [
        'id' => 78,
        'title' => 'Palindrome Detector',
        'mode' => 'code',
        'game' => 'String & Cipher Lab',
        'chapter' => '5.7.7',
        'concepts' => ['strings', 'for'],
        'story' => 'Some words read the same both ways: level, racecar, abba.',
        'task' => 'Read one lowercase word. Print Palindrome if it reads the same backwards, otherwise Not palindrome.',
        'solution' => <<<'CPP'
        #include <iostream>
        #include <string>
        using namespace std;
        int main() {
            string w;
            cin >> w;
            bool ok = true;
            int n = w.length();
            for (int i = 0; i < n / 2; i++)
                if (w[i] != w[n - 1 - i]) ok = false;
            cout << (ok ? "Palindrome" : "Not palindrome") << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => 'level', 'out' => 'Palindrome'],
            ['in' => 'ddu', 'out' => 'Not palindrome'],
            ['in' => 'abba', 'out' => 'Palindrome', 'hidden' => true],
            ['in' => 'a', 'out' => 'Palindrome', 'hidden' => true],
            ['in' => 'ab', 'out' => 'Not palindrome', 'hidden' => true],
        ],
        'hints' => [
            'Compare the first letter with the last, the second with the second-last…',
            'Position i matches position n - 1 - i. You only need to check the first half.',
            'for (int i = 0; i < n / 2; i++) if (w[i] != w[n - 1 - i]) ok = false;',
        ],
        'explain' => 'Two indexes moving toward each other is a powerful pattern for strings and arrays.',
    ],
    [
        'id' => 79,
        'title' => 'Dynamic Array',
        'mode' => 'code',
        'game' => 'Pointer & Memory Surgeon',
        'chapter' => '5.8',
        'concepts' => ['dynamic_memory', 'pointers', 'arrays'],
        'story' => 'You don\'t know the size until the program runs. Ask the heap for memory!',
        'task' => "Read n, create an int array of size n with new, read n numbers into it, print their sum, then free the memory with delete[].",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int n;
            cin >> n;
            int *a = new int[n];
            long long sum = 0;
            for (int i = 0; i < n; i++) { cin >> a[i]; sum += a[i]; }
            cout << sum << endl;
            delete[] a;
            return 0;
        }
        CPP,
        'require' => ['\bnew\s+int\s*\[' => 'Create the array with new int[n].', '\bdelete\s*\[\s*\]' => 'Free the memory with delete[] when you are done.'],
        'match' => 'tail',
        'tests' => [
            ['in' => "4\n1 2 3 4", 'out' => '10'],
            ['in' => "1\n-7", 'out' => '-7'],
            ['in' => "6\n10 20 30 40 50 60", 'out' => '210', 'hidden' => true],
        ],
        'visual' => ['type' => 'memory', 'cells' => [
            ['name' => 'a (stack)', 'addr' => '0x7ff0', 'value' => '0x5000', 'points' => 'heap'],
            ['name' => 'heap[0..n-1]', 'addr' => '0x5000', 'value' => 'n ints'],
        ]],
        'hints' => [
            'int *a = new int[n]; gives you n ints on the heap.',
            'Use a[i] just like a normal array.',
            'At the end: delete[] a;  (with [] because it is an array).',
        ],
        'explain' => 'Memory from new stays until you delete it. Forgetting delete causes a memory leak.',
    ],
    [
        'id' => 80,
        'title' => 'Memory Surgeon: Fix the Crash',
        'mode' => 'debug',
        'game' => 'Pointer & Memory Surgeon',
        'chapter' => '5.4',
        'concepts' => ['pointers', 'errors'],
        'story' => '🚨 The patient crashes on every run (segmentation fault). Operate!',
        'task' => "Fix the pointer bug so the program reads a number and prints:\nValue: <number>\nDouble: <2 × number>",
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int number;
            cin >> number;

            int *p = nullptr;
            *p = number;          // store the number through the pointer

            cout << "Value: " << *p << endl;
            cout << "Double: " << *p * 2 << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int number;
            cin >> number;
            int *p = &number;
            cout << "Value: " << *p << endl;
            cout << "Double: " << *p * 2 << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => '21', 'out' => "Value: 21\nDouble: 42"],
            ['in' => '-4', 'out' => "Value: -4\nDouble: -8", 'hidden' => true],
        ],
        'hints' => [
            'Press Run: "segmentation fault". Which pointer is used with * while it points to nothing?',
            'p is nullptr. A pointer must point to real memory before *p can be used.',
            'Make p point to number: int *p = &number;  (or allocate with new int and delete it later).',
        ],
        'explain' => 'Dereferencing nullptr or an uninitialized pointer is the #1 pointer crash. Always give a pointer a valid address first.',
    ],
];
