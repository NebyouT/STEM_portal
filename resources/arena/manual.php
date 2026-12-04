<?php

/*
| "man" pages for the Hacker Terminal (type: man cout). Short reminders
| that follow the module's wording and examples.
*/

return [
    'cout' => "cout — print to the screen (Ch 2.3)\n  #include <iostream>\n  cout << \"Text\" << variable << endl;\n  endl or \"\\n\" starts a new line. cout never adds spaces by itself.",
    'cin' => "cin — read from the keyboard (Ch 2.3)\n  int age;  cin >> age;\n  cin >> a >> b;   reads two values separated by spaces\n  getline(cin, s); reads a whole line including spaces",
    'types' => "Data types (Ch 2.5)\n  int 5   double 3.14   char 'A'   bool true/false   string \"Hi\"\n  sizeof(int) gives the size in bytes",
    'const' => "Constants (Ch 2.7)\n  const double PI = 3.14159;\n  #define PI 3.14159\n  A constant cannot be changed after it is created.",
    'operators' => "Operators (Ch 2.8)\n  + - * / %      7/2 = 3 (ints!)   7%2 = 1\n  += -= *= /= %=  ++ --\n  == != < > <= >=   && || !\n  (double)a / b   converts before dividing",
    'if' => "if / else (Ch 3.1-3.3)\n  if (x > 0) {\n      ...\n  } else if (x == 0) {\n      ...\n  } else {\n      ...\n  }\n  Never put ; right after if (...). Compare with ==, not =.",
    'switch' => "switch (Ch 3.4)\n  switch (choice) {\n      case 1: ...; break;\n      case 'a': ...; break;\n      default: ...;\n  }\n  Works with int and char. Don't forget break!",
    'while' => "while / do-while (Ch 3.5.1)\n  while (n > 0) { ...; n--; }\n  do { ... } while (answer != 0);   // runs at least once",
    'for' => "for loop (Ch 3.5.3)\n  for (int i = 1; i <= 10; i++) {\n      ...\n  }\n  break leaves the loop, continue skips to the next round.",
    'function' => "Functions (Ch 4)\n  int square(int x);            // prototype\n  int square(int x) { return x * x; }\n  void show(int &x)  — reference: changes the caller's variable",
    'recursion' => "Recursion (Ch 4.7)\n  int fact(int n) {\n      if (n <= 1) return 1;        // base case\n      return n * fact(n - 1);      // recursive step\n  }",
    'array' => "Arrays (Ch 5.2-5.3)\n  int a[5] = {1, 2, 3, 4, 5};   indexes 0..4\n  for (int i = 0; i < 5; i++) cout << a[i];\n  int g[3][4];  g[row][col]",
    'pointer' => "Pointers (Ch 5.4-5.5)\n  int x = 5;  int *p = &x;   // p holds the address of x\n  *p = 7;                     // changes x\n  int *q = nullptr;           // points to nothing — never use *q!\n  a[i] is the same as *(a + i)",
    'string' => "Strings (Ch 5.7)\n  #include <string>   string s = \"DDU\";  s.length()  s[0]  s + \"!\"\n  #include <cstring>  char c[20];  strlen strcpy strcat strcmp",
    'new' => "Dynamic memory (Ch 5.8)\n  int *a = new int[n];   ...   delete[] a;\n  int *p = new int;      ...   delete p;",
    'struct' => "Structures (Ch 6)\n  struct Student {\n      string name;\n      int age;\n  };                       // <- semicolon!\n  Student s = {\"Hanna\", 15};  s.age++;\n  Student cls[30];  cls[i].name",
    'fstream' => "Files (Ch 7)\n  #include <fstream>\n  ofstream out(\"a.txt\");  out << 5 << endl;  out.close();\n  ifstream in(\"a.txt\");   if (!in) { ... }   while (in >> x) { ... }\n  getline(in, line);  in.seekg(0);  in.tellg();",
    'argv' => "Command-line arguments (Ch 7.5)\n  int main(int argc, char *argv[])\n  argc = number of words (program name included), argv[1] = first argument",
    'vector' => "STL (hero)\n  #include <vector>  #include <algorithm>\n  vector<int> v(n);  v.push_back(4);  v.size()\n  sort(v.begin(), v.end());",
];
