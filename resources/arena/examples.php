<?php

/*
| Playground examples — programs in the style of the module, one or more per chapter.
| Some deliberately use the module's Turbo C++ style (void main, iostream.h, getch)
| to show that the Arena can run them.
*/

return [
    [
        'chapter' => 'Ch 2 — Basics',
        'title' => 'Hello (module style: iostream.h + void main)',
        'stdin' => '',
        'code' => <<<'CPP'
        #include <iostream.h>
        #include <conio.h>

        void main()
        {
            clrscr();
            cout << "Hello from the STEM module!" << endl;
            getch();
        }
        CPP,
    ],
    [
        'chapter' => 'Ch 2 — Basics',
        'title' => 'Shop total (Chapter 1.2 algorithm in C++)',
        'stdin' => "25.5 4 150",
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            double unitPrice, paid;
            int quantity;
            cout << "Unit price, quantity, paying amount: ";
            cin >> unitPrice >> quantity >> paid;

            double total = unitPrice * quantity;
            double change = paid - total;

            cout << "\nTotal price: " << total << endl;
            cout << "Change: " << change << endl;
            return 0;
        }
        CPP,
    ],
    [
        'chapter' => 'Ch 2 — Operators',
        'title' => 'Increment and decrement',
        'stdin' => '',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int num = 4;
            cout << num++ << endl;   // prints 4, then num becomes 5
            cout << num << endl;     // 5
            cout << ++num << endl;   // num becomes 6, then prints 6
            cout << num-- << endl;   // prints 6, then num becomes 5
            cout << --num << endl;   // num becomes 4, prints 4
            return 0;
        }
        CPP,
    ],
    [
        'chapter' => 'Ch 3 — Control',
        'title' => 'Membership menu (switch)',
        'stdin' => "2",
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int choice;
            cout << "1. Standard Adult Membership\n";
            cout << "2. Child Membership\n";
            cout << "3. Senior Citizen Membership\n";
            cout << "4. Quit the Program\n";
            cout << "Enter your choice: ";
            cin >> choice;

            switch (choice) {
                case 1: cout << "\nAdult: 40 birr per month\n"; break;
                case 2: cout << "\nChild: 20 birr per month\n"; break;
                case 3: cout << "\nSenior: 30 birr per month\n"; break;
                case 4: cout << "\nGoodbye!\n"; break;
                default: cout << "\nInvalid choice\n";
            }
            return 0;
        }
        CPP,
    ],
    [
        'chapter' => 'Ch 3 — Loops',
        'title' => 'Countdown (while)',
        'stdin' => "10",
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int n;
            cout << "Enter the starting number > ";
            cin >> n;
            while (n > 0) {
                cout << n << ", ";
                --n;
            }
            cout << "FIRE!\n";
            return 0;
        }
        CPP,
    ],
    [
        'chapter' => 'Ch 3 — Loops',
        'title' => 'Multiplication table (nested for)',
        'stdin' => '',
        'code' => <<<'CPP'
        #include <iostream>
        #include <iomanip>
        using namespace std;

        int main() {
            for (int row = 1; row <= 5; row++) {
                for (int col = 1; col <= 5; col++)
                    cout << setw(4) << row * col;
                cout << endl;
            }
            return 0;
        }
        CPP,
    ],
    [
        'chapter' => 'Ch 4 — Functions',
        'title' => 'Recursive factorial and GCD',
        'stdin' => "5 48 18",
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int factorial(int n);
        int gcd(int x, int y);

        int main() {
            int n, a, b;
            cin >> n >> a >> b;
            cout << n << "! = " << factorial(n) << endl;
            cout << "gcd(" << a << ", " << b << ") = " << gcd(a, b) << endl;
            return 0;
        }

        int factorial(int n) {
            if (n == 0) return 1;          // base case
            return n * factorial(n - 1);   // recursive case
        }

        int gcd(int x, int y) {
            if (x % y == 0) return y;
            return gcd(y, x % y);
        }
        CPP,
    ],
    [
        'chapter' => 'Ch 5 — Arrays',
        'title' => 'Hours worked by employees (array)',
        'stdin' => "8 7 9 6 10 5",
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            const int NUM_EMPLOYEES = 6;
            int hours[NUM_EMPLOYEES];

            cout << "Enter the hours worked by " << NUM_EMPLOYEES << " employees: ";
            for (int i = 0; i < NUM_EMPLOYEES; i++)
                cin >> hours[i];

            cout << "\nThe hours you entered are:";
            for (int i = 0; i < NUM_EMPLOYEES; i++)
                cout << " " << hours[i];
            cout << endl;
            return 0;
        }
        CPP,
    ],
    [
        'chapter' => 'Ch 5 — Pointers & strings',
        'title' => 'Pointers and C-string functions',
        'stdin' => '',
        'code' => <<<'CPP'
        #include <iostream>
        #include <cstring>
        using namespace std;

        int main() {
            int x = 25;
            int *ptr = &x;
            cout << "Value of x: " << x << ", through pointer: " << *ptr << endl;

            char first[30] = "Dire ";
            char second[] = "Dawa";
            strcat(first, second);
            cout << first << " has " << strlen(first) << " characters" << endl;

            char copy[30];
            strcpy(copy, first);
            if (strcmp(copy, first) == 0)
                cout << "copy and first are equal" << endl;
            return 0;
        }
        CPP,
    ],
    [
        'chapter' => 'Ch 6 — Structures',
        'title' => 'Array of structures',
        'stdin' => '',
        'code' => <<<'CPP'
        #include <iostream>
        #include <string>
        using namespace std;

        struct Student {
            string name;
            int age;
            double gpa;
        };

        int main() {
            Student cls[3] = {
                {"Hanna", 15, 3.8},
                {"Dawit", 16, 3.5},
                {"Liya", 15, 3.9}
            };
            for (int i = 0; i < 3; i++)
                cout << cls[i].name << " (" << cls[i].age << ") GPA " << cls[i].gpa << endl;
            return 0;
        }
        CPP,
    ],
    [
        'chapter' => 'Ch 7 — Files',
        'title' => 'Write then read a file',
        'stdin' => '',
        'code' => <<<'CPP'
        #include <iostream>
        #include <fstream>
        #include <string>
        using namespace std;

        int main() {
            ofstream out("demofile.txt");
            out << "Abebe\n" << "Kebede\n" << "Almaz\n";
            out.close();
            cout << "Data written to the file.\n";

            ifstream in("demofile.txt");
            if (!in) {
                cout << "Error opening file.\n";
                return 1;
            }
            string name;
            while (getline(in, name))
                cout << "Read: " << name << endl;
            in.close();
            return 0;
        }
        CPP,
    ],
];
