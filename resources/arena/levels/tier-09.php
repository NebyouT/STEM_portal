<?php

// Tier 9 — Struct Blueprint Forge (Module Chapter 6)

return [
    [
        'id' => 81,
        'title' => 'Blueprint Basics',
        'mode' => 'quiz',
        'game' => 'Struct Blueprint Forge',
        'chapter' => '6.1',
        'concepts' => ['structs'],
        'story' => 'A struct is a blueprint: it describes what every record contains.',
        'task' => 'Answer every question correctly.',
        'questions' => [
            ['q' => 'What does a struct do?', 'options' => ['Groups related variables (possibly of different types) under one name', 'Repeats code', 'Makes a loop', 'Stores only ints'], 'answer' => 0],
            ['q' => 'What is missing at the end of this definition?', 'code' => "struct Student {\n    string name;\n    int age;\n}", 'options' => ['Nothing', 'A semicolon ; after the }', 'The word end', 'A return statement'], 'answer' => 1],
            ['q' => 'Student s; — how do you set the age of s?', 'options' => ['s->age = 15;', 'age.s = 15;', 's.age = 15;', 'Student.age = 15;'], 'answer' => 2],
            ['q' => 'Student cls[30]; — how do you print the name of the 3rd student?', 'options' => ['cout << cls.name[2];', 'cout << cls[2].name;', 'cout << cls[3].name;', 'cout << name[2];'], 'answer' => 1],
        ],
        'hints' => [
            'Members are accessed with the dot operator.',
            'A struct definition ends with }; — just like a statement.',
            'groups variables / semicolon / s.age / cls[2].name',
        ],
        'explain' => 'Forgetting the ; after a struct\'s } produces confusing compiler errors on the NEXT line.',
    ],
    [
        'id' => 82,
        'title' => 'Fill the Blueprint',
        'mode' => 'fill',
        'game' => 'Struct Blueprint Forge',
        'chapter' => '6.1–6.2',
        'concepts' => ['structs'],
        'story' => 'Complete the robot blueprint and build one robot.',
        'task' => 'Fill in the slots.',
        'template' => <<<'CPP'
        [[0]] Robot {
            string name;
            int battery;
        }[[1]]

        Robot r1 = {"Kebu", 80};
        r1[[2]]battery = 100;
        cout << r1.name;
        Robot team[[[3]]];      // room for 5 robots
        team[0] = r1;
        CPP,
        'slots' => [
            ['options' => ['struct', 'class Robot :', 'int', 'record'], 'answer' => ['struct', 'class']],
            ['options' => [';', ',', '.', ''], 'answer' => ';'],
            ['options' => ['.', '->', ':', '::'], 'answer' => '.'],
            ['options' => ['5', '4', '6', 'Robot'], 'answer' => '5'],
        ],
        'hints' => [
            'The keyword that starts a structure definition.',
            'Definitions end with a semicolon; members are reached with a dot.',
            'struct / ; / . / 5',
        ],
        'explain' => 'Structs can be copied as a whole (team[0] = r1;) — every member is copied.',
    ],
    [
        'id' => 83,
        'title' => 'Copying Structs',
        'mode' => 'predict',
        'game' => 'Struct Blueprint Forge',
        'chapter' => '6.2',
        'concepts' => ['structs'],
        'story' => 'Is a copied struct connected to the original?',
        'task' => 'Type exactly what is printed (one line).',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        struct Point {
            int x;
            int y;
        };

        int main() {
            Point a = {3, 4};
            Point b = a;
            b.x = 10;
            cout << a.x << " " << b.x << " " << a.y + b.y << endl;
            return 0;
        }
        CPP,
        'answer' => '3 10 8',
        'hints' => [
            'Point b = a; copies all members of a into b.',
            'Changing b.x does not change a.x.',
            'a.x = 3, b.x = 10, a.y + b.y = 4 + 4.',
        ],
        'explain' => 'Struct variables behave like int variables: assignment makes an independent copy.',
    ],
    [
        'id' => 84,
        'title' => 'Assemble the Book Record',
        'mode' => 'blocks',
        'game' => 'Struct Blueprint Forge',
        'chapter' => '6.1–6.2',
        'concepts' => ['structs'],
        'story' => 'The library needs a Book blueprint. Assemble it.',
        'task' => "Build the program: define struct Book (title, pages), read one book (title is one word) and print:\n<title> has <pages> pages",
        'fixed_top' => "#include <iostream>\n#include <string>\nusing namespace std;",
        'solution' => <<<'CPP'
        struct Book {
        string title;
        int pages;
        };
        int main() {
        Book b;
        cin >> b.title >> b.pages;
        cout << b.title << " has " << b.pages << " pages" << endl;
        return 0;
        }
        CPP,
        'decoys' => ['}', 'cin >> title >> pages;'],
        'tests' => [['in' => 'Fikir 320', 'out' => 'Fikir has 320 pages'], ['in' => 'Oromay 210', 'out' => 'Oromay has 210 pages']],
        'hints' => [
            'The struct definition comes before main and ends with };',
            'Inside main create a Book variable and use b.title / b.pages.',
            'One "}" block without the semicolon is a trap for the struct. "cin >> title" is a trap — title is a member, use b.title.',
        ],
        'explain' => 'Members only exist inside a struct variable: b.title, never just title.',
    ],
    [
        'id' => 85,
        'title' => 'Rectangle Blueprint',
        'mode' => 'code',
        'game' => 'Struct Blueprint Forge',
        'chapter' => '6.1',
        'concepts' => ['structs', 'functions'],
        'story' => 'Every rectangle knows its width and height.',
        'task' => "Define struct Rectangle { double width, height; }. Read width and height, then print:\nArea: <area>\nPerimeter: <perimeter>",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        struct Rectangle {
            double width, height;
        };
        int main() {
            Rectangle r;
            cin >> r.width >> r.height;
            cout << "Area: " << r.width * r.height << endl;
            cout << "Perimeter: " << 2 * (r.width + r.height) << endl;
            return 0;
        }
        CPP,
        'require' => ['struct\s+Rectangle' => 'Define and use struct Rectangle.'],
        'match' => 'tail',
        'tests' => [
            ['in' => '3 4', 'out' => "Area: 12\nPerimeter: 14"],
            ['in' => '2.5 2', 'out' => "Area: 5\nPerimeter: 9"],
            ['in' => '10 0.5', 'out' => "Area: 5\nPerimeter: 21", 'hidden' => true],
        ],
        'hints' => [
            'struct Rectangle { double width, height; };  — before main.',
            'Rectangle r; cin >> r.width >> r.height;',
            'Area = width * height, Perimeter = 2 * (width + height).',
        ],
        'explain' => 'Grouping width and height into one struct makes it easy to pass a whole rectangle to a function.',
    ],
    [
        'id' => 86,
        'title' => 'Student Record',
        'mode' => 'code',
        'game' => 'Struct Blueprint Forge',
        'chapter' => '6.2',
        'concepts' => ['structs', 'conversion'],
        'story' => 'Store a student and their three test marks in one record.',
        'task' => "Read a name (one word) and three whole-number marks into a struct. Print:\n<name> <average>\nExample: Abebe 80 90 70 → Abebe 80",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <string>
        using namespace std;
        struct Student {
            string name;
            int marks[3];
        };
        int main() {
            Student s;
            cin >> s.name >> s.marks[0] >> s.marks[1] >> s.marks[2];
            double avg = (s.marks[0] + s.marks[1] + s.marks[2]) / 3.0;
            cout << s.name << " " << avg << endl;
            return 0;
        }
        CPP,
        'require' => ['\bstruct\b' => 'Use a struct to store the student.'],
        'match' => 'tail',
        'tests' => [
            ['in' => 'Abebe 80 90 70', 'out' => 'Abebe 80'],
            ['in' => 'Sara 85 90 92', 'out' => 'Sara 89'],
            ['in' => 'Kebede 50 61 70', 'out' => 'Kebede 60.3333', 'hidden' => true],
        ],
        'hints' => [
            'A struct member can be an array: int marks[3];',
            'Divide by 3.0 to keep the decimals.',
            'struct Student { string name; int marks[3]; };',
        ],
        'explain' => 'Structs can contain arrays, and arrays can contain structs — next level!',
    ],
    [
        'id' => 87,
        'title' => 'Top Student',
        'mode' => 'code',
        'game' => 'Struct Blueprint Forge',
        'chapter' => '6.3',
        'concepts' => ['structs', 'arrays'],
        'story' => 'An array of structures: the whole class in one variable.',
        'task' => "Read n (1..50), then n lines: name (one word) and score (whole number).\nPrint the name and score of the student with the highest score. If there is a tie, print the FIRST one.",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <string>
        using namespace std;
        struct Student { string name; int score; };
        int main() {
            int n;
            Student cls[50];
            cin >> n;
            for (int i = 0; i < n; i++) cin >> cls[i].name >> cls[i].score;
            int best = 0;
            for (int i = 1; i < n; i++)
                if (cls[i].score > cls[best].score) best = i;
            cout << cls[best].name << " " << cls[best].score << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => "3\nHanna 88\nDawit 95\nLiya 91", 'out' => 'Dawit 95'],
            ['in' => "2\nAmir 70\nBeti 70", 'out' => 'Amir 70'],
            ['in' => "1\nSolo 12", 'out' => 'Solo 12', 'hidden' => true],
            ['in' => "4\nA 10\nB 20\nC 30\nD 40", 'out' => 'D 40', 'hidden' => true],
        ],
        'hints' => [
            'Student cls[50]; then read cls[i].name and cls[i].score in a loop.',
            'Remember the INDEX of the best student, starting with 0.',
            'Use > (not >=) so a tie keeps the first student.',
        ],
        'explain' => 'Arrays of structures (6.3) are how real programs store tables of records.',
    ],
    [
        'id' => 88,
        'title' => 'Struct Through a Function',
        'mode' => 'predict',
        'game' => 'Struct Blueprint Forge',
        'chapter' => '6.2',
        'concepts' => ['structs', 'parameters'],
        'story' => 'Two birthday functions — only one really works.',
        'task' => 'What is printed?',
        'code' => <<<'CPP'
        #include <iostream>
        #include <string>
        using namespace std;

        struct Person {
            string name;
            int age;
        };

        void birthday(Person p)     { p.age++; }
        void birthdayRef(Person &p) { p.age++; }

        int main() {
            Person x = {"Liya", 14};
            birthday(x);
            birthdayRef(x);
            birthday(x);
            cout << x.name << " " << x.age << endl;
            return 0;
        }
        CPP,
        'options' => ['Liya 14', 'Liya 15', 'Liya 16', 'Liya 17'],
        'answer' => 1,
        'hints' => [
            'Pass by value copies the whole struct.',
            'Only the version with & changes x.',
            'Only one of the three calls counts.',
        ],
        'explain' => 'Large structs are often passed by reference (const Person &p) to avoid copying — and by non-const reference when the function must change them.',
    ],
    [
        'id' => 89,
        'title' => 'Sort the Leaderboard',
        'mode' => 'code',
        'game' => 'Struct Blueprint Forge',
        'chapter' => '6.3',
        'concepts' => ['structs', 'arrays', 'nested_loops'],
        'story' => 'Order the camp leaderboard from highest to lowest score.',
        'task' => "Read n, then n lines of name and score. Print every student as \"name score\" (one per line), sorted by score from HIGHEST to lowest. Equal scores keep their input order.\n(Use bubble sort — swap whole structs.)",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <string>
        using namespace std;
        struct Entry { string name; int score; };
        int main() {
            int n;
            Entry e[50];
            cin >> n;
            for (int i = 0; i < n; i++) cin >> e[i].name >> e[i].score;
            for (int pass = 0; pass < n - 1; pass++)
                for (int i = 0; i < n - 1 - pass; i++)
                    if (e[i].score < e[i + 1].score) {
                        Entry t = e[i];
                        e[i] = e[i + 1];
                        e[i + 1] = t;
                    }
            for (int i = 0; i < n; i++) cout << e[i].name << " " << e[i].score << endl;
            return 0;
        }
        CPP,
        'match' => 'exact',
        'tests' => [
            ['in' => "4\nHanna 70\nDawit 95\nLiya 80\nAbel 85", 'out' => "Dawit 95\nAbel 85\nLiya 80\nHanna 70"],
            ['in' => "3\nA 50\nB 60\nC 50", 'out' => "B 60\nA 50\nC 50"],
            ['in' => "1\nSolo 1", 'out' => 'Solo 1', 'hidden' => true],
            ['in' => "5\nE 1\nD 2\nC 3\nB 4\nA 5", 'out' => "A 5\nB 4\nC 3\nD 2\nE 1", 'hidden' => true],
        ],
        'hints' => [
            'Bubble sort: compare neighbours e[i] and e[i+1]; swap if they are in the wrong order. Repeat n-1 times.',
            'Wrong order (for highest first) means e[i].score < e[i+1].score. Use < (not <=) so ties keep their order.',
            'Swap whole structs with a temp: Entry t = e[i]; e[i] = e[i+1]; e[i+1] = t;',
        ],
        'explain' => 'Because structs copy as a whole, the swap from Tier 2 works for complete records too.',
    ],
    [
        'id' => 90,
        'title' => 'Inventory Report',
        'mode' => 'code',
        'game' => 'Struct Blueprint Forge',
        'chapter' => '6.3',
        'concepts' => ['structs', 'arrays', 'if'],
        'story' => 'The camp shop needs a stock report.',
        'task' => "Read n, then n items: name (one word), quantity (whole number), price (decimal).\nFirst print \"Restock: <name>\" for every item with quantity below 5 (in input order).\nThen print \"Total value: <sum of quantity × price>\".",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <string>
        using namespace std;
        struct Item { string name; int qty; double price; };
        int main() {
            int n;
            Item it[50];
            cin >> n;
            double total = 0;
            for (int i = 0; i < n; i++) {
                cin >> it[i].name >> it[i].qty >> it[i].price;
                total += it[i].qty * it[i].price;
            }
            for (int i = 0; i < n; i++)
                if (it[i].qty < 5) cout << "Restock: " << it[i].name << endl;
            cout << "Total value: " << total << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => "3\npen 10 5\nbook 2 50\nruler 4 12.5", 'out' => "Restock: book\nRestock: ruler\nTotal value: 200"],
            ['in' => "2\nbag 5 300\ncap 6 150", 'out' => 'Total value: 2400'],
            ['in' => "1\nchalk 0 2.5", 'out' => "Restock: chalk\nTotal value: 0", 'hidden' => true],
        ],
        'hints' => [
            'struct Item { string name; int qty; double price; };',
            'Add qty * price to a running total while reading. Then loop again to print the restock list.',
            'if (it[i].qty < 5) cout << "Restock: " << it[i].name << endl;',
        ],
        'explain' => 'You just wrote a mini database report: records (structs), a table (array), a filter (if) and a total (accumulator).',
    ],
];
