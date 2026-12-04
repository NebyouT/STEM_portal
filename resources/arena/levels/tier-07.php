<?php

// Tier 7 — Array Grid & Maze Engine (Module Chapter 5.1–5.3)

return [
    [
        'id' => 61,
        'title' => 'Array Index Scanner',
        'mode' => 'predict',
        'game' => 'Output Oracle',
        'chapter' => '5.2.1',
        'concepts' => ['arrays'],
        'story' => 'Five boxes in a row, numbered from 0.',
        'task' => 'Type exactly what is printed.',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int a[5] = {10, 20, 30, 40, 50};
            cout << a[0] + a[4] << " " << a[2] << endl;
            a[1] = a[3] * 2;
            cout << a[1] << endl;
            return 0;
        }
        CPP,
        'answer' => "60 30\n80",
        'hints' => [
            'The first element is a[0], the last of 5 elements is a[4].',
            'a[0] = 10, a[4] = 50, a[2] = 30, a[3] = 40.',
            '10 + 50 = 60, then a[1] becomes 40 * 2.',
        ],
        'explain' => 'Indexes start at 0. An array of size 5 has indexes 0, 1, 2, 3, 4 — never 5!',
    ],
    [
        'id' => 62,
        'title' => 'Array Toolkit',
        'mode' => 'fill',
        'game' => 'Fill the Gap',
        'chapter' => '5.2.2',
        'concepts' => ['arrays', 'for'],
        'story' => 'Complete the program that adds up three marks.',
        'task' => 'Fill in the slots.',
        'template' => <<<'CPP'
        int marks[[[0]]] = {78, 92, 65};
        cout << marks[[[1]]];   // prints the FIRST mark (78)
        int sum = 0;
        for (int i = 0; i [[2]] 3; i++) {
            sum [[3]] marks[i];
        }
        CPP,
        'slots' => [
            ['options' => ['3', '2', '78', ''], 'answer' => '3'],
            ['options' => ['0', '1', '3', 'first'], 'answer' => '0'],
            ['options' => ['<', '<=', '>', '=='], 'answer' => '<'],
            ['options' => ['+=', '=', '==', '-='], 'answer' => '+='],
        ],
        'hints' => [
            'The size is the number of elements in the braces.',
            'Valid indexes are 0, 1, 2 — so the loop must stop BEFORE 3.',
            '3 / 0 / < / +=',
        ],
        'explain' => 'for (int i = 0; i < size; i++) is the standard way to visit every element exactly once.',
    ],
    [
        'id' => 63,
        'title' => 'Class Statistics',
        'mode' => 'code',
        'game' => 'Grid & Maze Path-Engine',
        'chapter' => '5.2',
        'concepts' => ['arrays', 'for'],
        'story' => 'The teacher wants the average and the highest mark of the class.',
        'task' => "Read n (1..100), then n whole-number marks into an array. Print:\nAverage: <average as decimal>\nHighest: <highest mark>",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int n, marks[100];
            cin >> n;
            for (int i = 0; i < n; i++) cin >> marks[i];
            int sum = 0, high = marks[0];
            for (int i = 0; i < n; i++) {
                sum += marks[i];
                if (marks[i] > high) high = marks[i];
            }
            cout << "Average: " << (double)sum / n << endl;
            cout << "Highest: " << high << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => "4\n70 85 90 65", 'out' => "Average: 77.5\nHighest: 90"],
            ['in' => "3\n50 60 70", 'out' => "Average: 60\nHighest: 70"],
            ['in' => "1\n42", 'out' => "Average: 42\nHighest: 42", 'hidden' => true],
            ['in' => "3\n0 0 1", 'out' => "Average: 0.333333\nHighest: 1", 'hidden' => true],
        ],
        'hints' => [
            'Declare int marks[100]; and read n values with a for loop.',
            'Start high with marks[0] (not 0!). Average = (double)sum / n.',
            'One loop can do both: sum += marks[i]; if (marks[i] > high) high = marks[i];',
        ],
        'explain' => 'Starting the maximum at marks[0] works even when all marks are negative or zero.',
    ],
    [
        'id' => 64,
        'title' => 'Find the Minimum',
        'mode' => 'blocks',
        'game' => 'Block Builder',
        'chapter' => '5.2',
        'concepts' => ['arrays', 'for', 'if'],
        'story' => 'The rover needs the lowest fuel reading. Assemble the scanner.',
        'task' => 'Build the program: read 5 numbers into an array and print the smallest one. Two blocks are traps.',
        'fixed_top' => "#include <iostream>\nusing namespace std;",
        'solution' => <<<'CPP'
        int main() {
        int a[5];
        for (int i = 0; i < 5; i++) {
        cin >> a[i];
        }
        int low = a[0];
        for (int i = 1; i < 5; i++) {
        if (a[i] < low) {
        low = a[i];
        }
        }
        cout << low << endl;
        return 0;
        }
        CPP,
        'decoys' => ['for (int i = 0; i <= 5; i++) {', 'int low = 0;'],
        'tests' => [['in' => '7 3 9 4 8', 'out' => '3'], ['in' => '5 6 7 8 9', 'out' => '5'], ['in' => '10 20 30 40 -1', 'out' => '-1']],
        'hints' => [
            'First fill the array, then search it.',
            'Start low at a[0]. "int low = 0;" fails when all numbers are positive. i <= 5 goes out of bounds.',
            'int low = a[0]; for (int i = 1; i < 5; i++) { if (a[i] < low) { low = a[i]; } }',
        ],
        'explain' => 'Using i <= 5 on a 5-element array reads a[5], which does not exist — a classic out-of-bounds bug.',
    ],
    [
        'id' => 65,
        'title' => 'Linear Search',
        'mode' => 'code',
        'game' => 'Grid & Maze Path-Engine',
        'chapter' => '5.2',
        'concepts' => ['arrays', 'for', 'break_continue'],
        'story' => 'Search the shelf one by one for a book number.',
        'task' => 'Read n, then n whole numbers, then a target. Print the index (starting from 0) of the FIRST place the target appears, or -1 if it is not there.',
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int n, a[100], target;
            cin >> n;
            for (int i = 0; i < n; i++) cin >> a[i];
            cin >> target;
            int pos = -1;
            for (int i = 0; i < n; i++) {
                if (a[i] == target) { pos = i; break; }
            }
            cout << pos << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => "5\n4 8 15 16 23\n15", 'out' => '2'],
            ['in' => "3\n1 2 3\n9", 'out' => '-1'],
            ['in' => "4\n7 7 7 7\n7", 'out' => '0', 'hidden' => true],
            ['in' => "4\n1 2 3 9\n9", 'out' => '3', 'hidden' => true],
        ],
        'hints' => [
            'Start with pos = -1 ("not found").',
            'Loop over the array; when a[i] == target, remember i and break.',
            'for (int i = 0; i < n; i++) if (a[i] == target) { pos = i; break; }',
        ],
        'explain' => 'Linear search checks every element: in the worst case n comparisons. Binary search (hero tier) is much faster on sorted data.',
    ],
    [
        'id' => 66,
        'title' => 'Bug Bounty: Array Edges',
        'mode' => 'quiz',
        'game' => 'Bug Bounty & Edge-Case Arena',
        'chapter' => '5.2',
        'concepts' => ['arrays', 'errors'],
        'story' => 'Hunt the bugs hiding at the edges of arrays.',
        'task' => 'Answer every question correctly.',
        'questions' => [
            ['q' => 'What is wrong with this loop?', 'code' => "int a[3] = {1, 2, 3};\nfor (int i = 0; i <= 3; i++)\n    cout << a[i];", 'options' => ['Nothing', 'It reads a[3], which is outside the array', 'It skips a[0]', 'Arrays cannot be printed'], 'answer' => 1],
            ['q' => 'int a[10]; — what are the first and last valid indexes?', 'options' => ['1 and 10', '0 and 10', '0 and 9', '1 and 9'], 'answer' => 2],
            ['q' => 'What does int b[5] = {4, 2}; contain?', 'options' => ['4 2 4 2 4', '4 2 and 3 random values', '4 2 0 0 0', 'It does not compile'], 'answer' => 2],
            ['q' => 'What usually happens when a program writes far outside an array?', 'options' => ['The array grows automatically', 'Undefined behavior — wrong values or a crash (segmentation fault)', 'The compiler always stops it', 'Nothing at all'], 'answer' => 1],
        ],
        'hints' => [
            'Size N → indexes 0 … N-1.',
            'Missing initializers become 0. C++ does not check array bounds for you.',
            'a[3] is outside / 0 and 9 / 4 2 0 0 0 / undefined behavior',
        ],
        'explain' => 'C++ trusts you with arrays. Out-of-range access is one of the most common causes of crashes.',
    ],
    [
        'id' => 67,
        'title' => 'Reverse It',
        'mode' => 'code',
        'game' => 'Grid & Maze Path-Engine',
        'chapter' => '5.2',
        'concepts' => ['arrays', 'for'],
        'story' => 'Signals arrive backwards. Turn them around.',
        'task' => 'Read n and then n whole numbers. Print them in reverse order on one line, separated by spaces.',
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int n, a[100];
            cin >> n;
            for (int i = 0; i < n; i++) cin >> a[i];
            for (int i = n - 1; i >= 0; i--) cout << a[i] << " ";
            cout << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => "5\n1 2 3 4 5", 'out' => '5 4 3 2 1'],
            ['in' => "3\n9 -4 7", 'out' => '7 -4 9'],
            ['in' => "1\n42", 'out' => '42', 'hidden' => true],
        ],
        'hints' => [
            'Store everything first, then print from the last index.',
            'The last index is n - 1. Count down to 0.',
            'for (int i = n - 1; i >= 0; i--) cout << a[i] << " ";',
        ],
        'explain' => 'A loop can count down as easily as up: start at n-1, test i >= 0, update i--.',
    ],
    [
        'id' => 68,
        'title' => 'Grid Coordinates',
        'mode' => 'predict',
        'game' => 'Grid & Maze Path-Engine',
        'chapter' => '5.3',
        'concepts' => ['arrays_2d'],
        'story' => 'A 2D array is a grid: first index = row, second = column.',
        'task' => 'Type exactly what is printed.',
        'code' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main() {
            int g[2][3] = {{1, 2, 3},
                           {4, 5, 6}};
            cout << g[1][0] + g[0][2] << endl;
            cout << g[1][2] * 2 << endl;
            return 0;
        }
        CPP,
        'answer' => "7\n12",
        'hints' => [
            'g[1][0] = row 1, column 0 — remember rows also start at 0.',
            'Row 0 is {1, 2, 3}, row 1 is {4, 5, 6}.',
            '4 + 3 = 7 and 6 * 2 = 12.',
        ],
        'explain' => 'g[row][col] — rows first, then columns. Nested loops visit every cell of a grid.',
    ],
    [
        'id' => 69,
        'title' => 'Maze Map Renderer',
        'mode' => 'code',
        'game' => 'Grid & Maze Path-Engine',
        'chapter' => '5.3',
        'concepts' => ['arrays_2d', 'nested_loops', 'if'],
        'story' => 'The rover sends its map as 0s and 1s. Render it as a picture!',
        'task' => "Read rows r and columns c, then an r × c grid of 0 (open) and 1 (wall).\nPrint the map: # for a wall, . for open — but print S at the top-left cell and E at the bottom-right cell.",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int r, c, g[20][20];
            cin >> r >> c;
            for (int i = 0; i < r; i++)
                for (int j = 0; j < c; j++)
                    cin >> g[i][j];
            for (int i = 0; i < r; i++) {
                for (int j = 0; j < c; j++) {
                    if (i == 0 && j == 0) cout << 'S';
                    else if (i == r - 1 && j == c - 1) cout << 'E';
                    else if (g[i][j] == 1) cout << '#';
                    else cout << '.';
                }
                cout << endl;
            }
            return 0;
        }
        CPP,
        'match' => 'exact',
        'visual' => ['type' => 'grid'],
        'tests' => [
            ['in' => "3 4\n0 1 0 0\n0 1 0 1\n0 0 0 0", 'out' => "S#..\n.#.#\n...E"],
            ['in' => "2 2\n0 1\n1 0", 'out' => "S#\n#E"],
            ['in' => "4 5\n0 0 0 1 0\n1 1 0 1 0\n0 0 0 0 0\n0 1 1 1 0", 'out' => "S..#.\n##.#.\n.....\n.###E", 'hidden' => true],
        ],
        'hints' => [
            'Use int g[20][20]; read it with two nested loops (rows outside, columns inside).',
            'When printing, check the special cells first: (0,0) is S, (r-1,c-1) is E.',
            'if (i == 0 && j == 0) S; else if (i == r-1 && j == c-1) E; else if (g[i][j] == 1) #; else .   and endl after each row.',
        ],
        'explain' => 'Grids model maps, game boards and images. In the Hero tier you will find the shortest path through a maze like this.',
    ],
    [
        'id' => 70,
        'title' => 'Row & Column Totals',
        'mode' => 'code',
        'game' => 'Grid & Maze Path-Engine',
        'chapter' => '5.3',
        'concepts' => ['arrays_2d', 'nested_loops'],
        'story' => 'The harvest table: totals for each farm (row) and each month (column).',
        'task' => "Read r and c, then an r × c table of whole numbers.\nFirst print the r row totals on one line, then the c column totals on the next line (numbers separated by spaces).",
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main() {
            int r, c, t[20][20];
            cin >> r >> c;
            for (int i = 0; i < r; i++)
                for (int j = 0; j < c; j++)
                    cin >> t[i][j];
            for (int i = 0; i < r; i++) {
                int s = 0;
                for (int j = 0; j < c; j++) s += t[i][j];
                cout << s << " ";
            }
            cout << endl;
            for (int j = 0; j < c; j++) {
                int s = 0;
                for (int i = 0; i < r; i++) s += t[i][j];
                cout << s << " ";
            }
            cout << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => "2 3\n1 2 3\n4 5 6", 'out' => "6 15\n5 7 9"],
            ['in' => "3 2\n1 1\n2 2\n3 3", 'out' => "2 4 6\n6 6", 'hidden' => true],
        ],
        'hints' => [
            'Row total: fix the row i, loop over all columns j.',
            'Column total: fix the column j, loop over all rows i. Reset the sum to 0 for every row/column!',
            'Two separate nested loops — the second one has j outside and i inside.',
        ],
        'explain' => 'Swapping which loop is outside changes whether you walk the grid by rows or by columns.',
    ],
];
