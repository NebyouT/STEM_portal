<?php

// Tier 10 — File Vault & Hero Arena (Module Chapter 7 + hero challenges)

return [
    [
        'id' => 91,
        'title' => 'Streams & Files',
        'mode' => 'quiz',
        'game' => 'File Vault',
        'chapter' => '7.1–7.3',
        'concepts' => ['files'],
        'story' => 'Data in variables disappears when the program ends. Files keep it.',
        'task' => 'Answer every question correctly.',
        'questions' => [
            ['q' => 'Which header do you need for file streams?', 'options' => ['<iostream>', '<fstream>', '<cmath>', '<cstring>'], 'answer' => 1],
            ['q' => 'Which stream type WRITES to a file?', 'options' => ['ifstream', 'ofstream', 'cin', 'istream'], 'answer' => 1],
            ['q' => 'Which stream type READS from a file?', 'options' => ['ifstream', 'ofstream', 'cout', 'ostream'], 'answer' => 0],
            ['q' => 'How do you add text to the END of an existing file instead of erasing it?', 'options' => ['ofstream f("log.txt");', 'ofstream f("log.txt", ios::app);', 'ifstream f("log.txt");', 'ofstream f("log.txt", ios::in);'], 'answer' => 1],
            ['q' => 'What should you always check right after opening a file?', 'options' => ['That it opened successfully: if (!file) …', 'Its colour', 'The time', 'Nothing'], 'answer' => 0],
        ],
        'hints' => [
            'i = input (read), o = output (write).',
            'ios::app means append. A file may fail to open (missing file, wrong name).',
            '<fstream> / ofstream / ifstream / ios::app / check it opened',
        ],
        'explain' => 'A stream is a flow of characters: cin/cout flow to the keyboard/screen, file streams flow to the disk.',
    ],
    [
        'id' => 92,
        'title' => 'File Vault: Write a File',
        'mode' => 'code',
        'game' => 'File Vault',
        'chapter' => '7.3',
        'concepts' => ['files', 'for'],
        'story' => 'Lock the numbers 1 to 5 inside the vault (a file).',
        'task' => "Create a file named numbers.txt containing the numbers 1 to 5, one per line. Then print:\nSaved",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <fstream>
        using namespace std;
        int main() {
            ofstream out("numbers.txt");
            for (int i = 1; i <= 5; i++) out << i << endl;
            out.close();
            cout << "Saved" << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['out' => 'Saved', 'collect' => ['numbers.txt'], 'expect_files' => ['numbers.txt' => "1\n2\n3\n4\n5"]],
        ],
        'hints' => [
            '#include <fstream> and create ofstream out("numbers.txt");',
            'Write to the file just like cout: out << i << endl;',
            'for (int i = 1; i <= 5; i++) out << i << endl;  out.close();  cout << "Saved" << endl;',
        ],
        'explain' => 'The Arena checks the file your program created — exactly like a teacher opening it after the program ends.',
    ],
    [
        'id' => 93,
        'title' => 'Read the Score File',
        'mode' => 'code',
        'game' => 'File Vault',
        'chapter' => '7.4',
        'concepts' => ['files', 'while'],
        'story' => 'The vault holds scores.txt. Read until the end of the file.',
        'task' => "The file scores.txt contains whole numbers (you don't know how many). Read them all and print:\nCount: <how many>\nSum: <sum>\nAverage: <sum / count as decimal>",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <fstream>
        using namespace std;
        int main() {
            ifstream in("scores.txt");
            int x, count = 0, sum = 0;
            while (in >> x) { sum += x; count++; }
            cout << "Count: " << count << endl;
            cout << "Sum: " << sum << endl;
            cout << "Average: " << (double)sum / count << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['files' => ['scores.txt' => "70\n80\n90\n60\n"], 'out' => "Count: 4\nSum: 300\nAverage: 75"],
            ['files' => ['scores.txt' => "100 95\n81\n"], 'out' => "Count: 3\nSum: 276\nAverage: 92", 'hidden' => true],
            ['files' => ['scores.txt' => "1\n2\n"], 'out' => "Count: 2\nSum: 3\nAverage: 1.5", 'hidden' => true],
        ],
        'hints' => [
            'ifstream in("scores.txt");',
            'while (in >> x) keeps reading until there are no more numbers.',
            'Inside the loop: sum += x; count++;  After: Average = (double)sum / count.',
        ],
        'explain' => 'while (in >> x) is the cleanest end-of-file loop: the read itself is the condition.',
    ],
    [
        'id' => 94,
        'title' => 'Line & Word Counter',
        'mode' => 'code',
        'game' => 'File Vault',
        'chapter' => '7.4',
        'concepts' => ['files', 'strings'],
        'story' => 'Analyse a story file like a word processor does.',
        'task' => "Read the file story.txt and print:\nLines: <number of lines>\nWords: <number of words>\n(Words are separated by spaces or new lines.)",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <fstream>
        #include <sstream>
        #include <string>
        using namespace std;
        int main() {
            ifstream in("story.txt");
            string line, word;
            int lines = 0, words = 0;
            while (getline(in, line)) {
                lines++;
                stringstream ss(line);
                while (ss >> word) words++;
            }
            cout << "Lines: " << lines << endl;
            cout << "Words: " << words << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['files' => ['story.txt' => "Once upon a time\nin Dire Dawa\nthere was a coder\n"], 'out' => "Lines: 3\nWords: 11"],
            ['files' => ['story.txt' => "one\n"], 'out' => "Lines: 1\nWords: 1", 'hidden' => true],
            ['files' => ['story.txt' => "a b c\n\nd e\n"], 'out' => "Lines: 3\nWords: 5", 'hidden' => true],
        ],
        'hints' => [
            'getline(in, line) reads one line at a time — count the lines.',
            'To count words in a line you can use a stringstream: stringstream ss(line); while (ss >> word) words++;',
            'Or: count lines with getline in one pass, then reopen the file and count words with while (in >> word).',
        ],
        'explain' => 'getline reads whole lines; >> reads word by word. Combining them is a common file-processing pattern.',
    ],
    [
        'id' => 95,
        'title' => 'Missing File Guard',
        'mode' => 'code',
        'game' => 'Bug Bounty & Edge-Case Arena',
        'chapter' => '7.3',
        'concepts' => ['files', 'if', 'errors'],
        'story' => 'Sometimes the file is not there. A good program does not crash or print garbage.',
        'task' => "Open data.txt. If it cannot be opened print:\nCannot open file\nOtherwise print its FIRST line.",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <fstream>
        #include <string>
        using namespace std;
        int main() {
            ifstream in("data.txt");
            if (!in) {
                cout << "Cannot open file" << endl;
                return 1;
            }
            string line;
            getline(in, line);
            cout << line << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['name' => 'File exists', 'files' => ['data.txt' => "Hello from the vault\nsecond line\n"], 'out' => 'Hello from the vault'],
            ['name' => 'File missing', 'out' => 'Cannot open file'],
        ],
        'hints' => [
            'After ifstream in("data.txt"); test it: if (!in) { … }',
            'Inside the if, print the message and stop (return).',
            'string line; getline(in, line); cout << line;',
        ],
        'explain' => 'Checking if (!in) is how real programs avoid run-time errors with files.',
    ],
    [
        'id' => 96,
        'title' => 'Random Access: seekg & tellg',
        'mode' => 'predict',
        'game' => 'File Vault',
        'chapter' => '7.4.2',
        'concepts' => ['files'],
        'story' => 'Jump directly to any position inside a file.',
        'task' => 'Which option is printed?',
        'code' => <<<'CPP'
        #include <iostream>
        #include <fstream>
        using namespace std;

        int main() {
            ofstream out("letters.txt");
            out << "ABCDEFGHIJ";
            out.close();

            ifstream in("letters.txt");
            in.seekg(3);           // jump to position 3
            char c;
            in.get(c);
            cout << c << " " << in.tellg() << endl;
            return 0;
        }
        CPP,
        'options' => ['C 3', 'D 4', 'D 3', 'E 4'],
        'answer' => 1,
        'hints' => [
            'Positions start at 0: A is 0, B is 1, C is 2, D is 3.',
            'get(c) reads one character and moves the position forward by one.',
            'It reads D, then the position is 4.',
        ],
        'explain' => 'seekg moves the read ("get") position; tellg tells where it is. seekp/tellp do the same for writing.',
    ],
    [
        'id' => 97,
        'title' => 'Command-Line Greeter',
        'mode' => 'code',
        'game' => 'File Vault',
        'chapter' => '7.5',
        'concepts' => ['files', 'strings'],
        'story' => 'Programs can receive words when they are started: ./greet Hana',
        'task' => "Use int main(int argc, char *argv[]).\nIf a name was given, print Hello, <name>!  — otherwise print Hello, stranger!",
        'starter' => <<<'CPP'
        #include <iostream>
        using namespace std;

        int main(int argc, char *argv[]) {

            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        using namespace std;
        int main(int argc, char *argv[]) {
            if (argc > 1) cout << "Hello, " << argv[1] << "!" << endl;
            else cout << "Hello, stranger!" << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['name' => 'Run as: ./greet Hana', 'args' => ['Hana'], 'out' => 'Hello, Hana!'],
            ['name' => 'Run as: ./greet', 'args' => [], 'out' => 'Hello, stranger!'],
            ['args' => ['Bekele'], 'out' => 'Hello, Bekele!', 'hidden' => true],
        ],
        'hints' => [
            'argc counts the words, INCLUDING the program name itself.',
            'With one name given, argc is 2 and the name is argv[1].',
            'if (argc > 1) cout << "Hello, " << argv[1] << "!"; else cout << "Hello, stranger!";',
        ],
        'explain' => 'argv[0] is the program name, argv[1] the first argument. Tools like g++ itself read their options this way.',
    ],
    [
        'id' => 98,
        'title' => 'Bug Bounty: Safe Average',
        'mode' => 'code',
        'game' => 'Bug Bounty & Edge-Case Arena',
        'chapter' => 'Hero',
        'concepts' => ['algorithms', 'conversion', 'errors'],
        'story' => 'This average looks easy… but the hidden tests are adversarial: empty input and HUGE numbers.',
        'task' => "Read n (it can be 0) and then n whole numbers (each up to 2 000 000 000).\nIf n is 0 print No data. Otherwise print the average with exactly 2 decimals (use fixed and setprecision(2) from <iomanip>).",
        'starter' => <<<'CPP'
        #include <iostream>
        #include <iomanip>
        using namespace std;

        int main() {
            int n;
            cin >> n;
            int sum = 0;
            for (int i = 0; i < n; i++) {
                int x;
                cin >> x;
                sum += x;
            }
            cout << fixed << setprecision(2) << (double)sum / n << endl;
            return 0;
        }
        CPP,
        'solution' => <<<'CPP'
        #include <iostream>
        #include <iomanip>
        using namespace std;
        int main() {
            int n;
            cin >> n;
            if (n == 0) { cout << "No data" << endl; return 0; }
            long long sum = 0;
            for (int i = 0; i < n; i++) { long long x; cin >> x; sum += x; }
            cout << fixed << setprecision(2) << (double)sum / n << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => "3\n1 2 4", 'out' => '2.33'],
            ['in' => "2\n-5 5", 'out' => '0.00'],
            ['name' => 'Edge: no data', 'in' => '0', 'out' => 'No data', 'hidden' => true],
            ['name' => 'Edge: overflow', 'in' => "2\n2000000000 2000000000", 'out' => '2000000000.00', 'hidden' => true],
        ],
        'hints' => [
            'What happens when n is 0? Division by zero gives nan or garbage.',
            'An int holds at most about 2 147 483 647. 2 000 000 000 + 2 000 000 000 overflows!',
            'Check n == 0 first, and use long long for the sum.',
        ],
        'explain' => 'Professional programmers think like attackers: empty input, biggest values, negatives, duplicates. That is edge-case testing.',
    ],
    [
        'id' => 99,
        'title' => 'STL Speedrun: Sort & Unique',
        'mode' => 'code',
        'game' => 'STL Speedrun',
        'chapter' => 'Hero',
        'concepts' => ['algorithms', 'arrays'],
        'story' => 'The logistics hub needs every distinct package number, sorted. Use the Standard Library!',
        'task' => "Read n and n whole numbers. Print the distinct values in increasing order, separated by spaces.\nTip: vector, sort and unique from <vector> and <algorithm>.",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <vector>
        #include <algorithm>
        using namespace std;
        int main() {
            int n;
            cin >> n;
            vector<int> v(n);
            for (int &x : v) cin >> x;
            sort(v.begin(), v.end());
            v.erase(unique(v.begin(), v.end()), v.end());
            for (int x : v) cout << x << " ";
            cout << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'tests' => [
            ['in' => "7\n5 3 5 1 3 9 1", 'out' => '1 3 5 9'],
            ['in' => "4\n-2 -2 -2 -2", 'out' => '-2'],
            ['in' => "6\n10 9 8 7 6 5", 'out' => '5 6 7 8 9 10', 'hidden' => true],
        ],
        'hints' => [
            'vector<int> v(n); then read every element.',
            'sort(v.begin(), v.end()); puts equal values next to each other.',
            'v.erase(unique(v.begin(), v.end()), v.end()); removes the neighbouring duplicates.',
        ],
        'explain' => 'std::sort runs in O(n log n) — far faster than bubble sort for big data. Knowing the library is a hero skill.',
    ],
    [
        'id' => 100,
        'title' => 'Hero Finale: Rover Path-Engine',
        'mode' => 'code',
        'game' => 'Grid & Maze Path-Engine',
        'chapter' => 'Hero',
        'concepts' => ['algorithms', 'arrays_2d'],
        'story' => '🏆 Final mission: guide the rover from S to E through the maze in the FEWEST steps.',
        'task' => "Read r and c, then r lines of the map: S = start, E = exit, # = wall, . = open.\nThe rover moves up, down, left or right. Print the minimum number of moves from S to E, or -1 if E cannot be reached.\nHint: Breadth-First Search (BFS) with a queue.",
        'solution' => <<<'CPP'
        #include <iostream>
        #include <queue>
        #include <string>
        #include <vector>
        using namespace std;
        int main() {
            int r, c;
            cin >> r >> c;
            vector<string> g(r);
            for (auto &row : g) cin >> row;
            vector<vector<int>> dist(r, vector<int>(c, -1));
            queue<pair<int, int>> q;
            int er = -1, ec = -1;
            for (int i = 0; i < r; i++)
                for (int j = 0; j < c; j++) {
                    if (g[i][j] == 'S') { dist[i][j] = 0; q.push({i, j}); }
                    if (g[i][j] == 'E') { er = i; ec = j; }
                }
            int dr[] = {-1, 1, 0, 0}, dc[] = {0, 0, -1, 1};
            while (!q.empty()) {
                auto [y, x] = q.front();
                q.pop();
                for (int k = 0; k < 4; k++) {
                    int ny = y + dr[k], nx = x + dc[k];
                    if (ny < 0 || nx < 0 || ny >= r || nx >= c) continue;
                    if (g[ny][nx] == '#' || dist[ny][nx] != -1) continue;
                    dist[ny][nx] = dist[y][x] + 1;
                    q.push({ny, nx});
                }
            }
            cout << (er >= 0 ? dist[er][ec] : -1) << endl;
            return 0;
        }
        CPP,
        'match' => 'tail',
        'visual' => ['type' => 'maze'],
        'tests' => [
            ['in' => "3 4\nS#..\n.#.#\n...E", 'out' => '5'],
            ['in' => "2 2\nS#\n#E", 'out' => '-1'],
            ['in' => "5 5\nS....\n####.\n.....\n.####\n....E", 'out' => '16', 'hidden' => true],
            ['in' => "1 2\nSE", 'out' => '1', 'hidden' => true],
        ],
        'hints' => [
            'BFS explores cells in order of distance: all cells 1 step away, then 2 steps, …',
            'Keep a dist grid filled with -1 (unvisited). Push S with distance 0 into a queue<pair<int,int>>.',
            'Pop a cell, try its 4 neighbours: skip walls, outside cells and visited cells; set dist = dist + 1 and push. Print dist at E.',
        ],
        'explain' => 'You reached the top of the Arena! BFS powers GPS navigation, game AI and network routing. From cout to BFS — zero to hero. 🏆',
    ],
];
