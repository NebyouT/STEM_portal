<?php

namespace App\Arena;

/**
 * Turns raw g++ messages into short, beginner-friendly explanations
 * (and a stable "error key" used for student telemetry).
 */
class ErrorExplainer
{
    /** pattern => [key, explanation] — checked in order, first match wins. */
    private const RULES = [
        ['/expected [\'‘]?;[\'’]? before/', 'missing_semicolon', 'A statement is missing its semicolon ";". In C++ almost every statement ends with ";". Look at the END of the line BEFORE the one shown.'],
        ['/[\'‘](cout|cin|endl|string)[\'’] was not declared/', 'missing_include', '"cout/cin/endl/string" are unknown. Add "#include <iostream>" (and <string> for string) at the top and "using namespace std;" — or write std::cout.'],
        ['/[\'‘](sqrt|pow|abs|fabs|ceil|floor)[\'’] was not declared/', 'missing_include', 'Math functions live in <cmath>. Add "#include <cmath>" at the top.'],
        ['/[\'‘](strcpy|strlen|strcat|strcmp|strncpy)[\'’] was not declared/', 'missing_include', 'C-string functions live in <cstring> (old name <string.h>). Add "#include <cstring>".'],
        ['/[\'‘](setw|setprecision|fixed)[\'’] was not declared/', 'missing_include', 'Formatting helpers like setw live in <iomanip>. Add "#include <iomanip>".'],
        ['/[\'‘](ifstream|ofstream|fstream)[\'’] was not declared/', 'missing_include', 'File streams live in <fstream>. Add "#include <fstream>".'],
        ['/[\'‘](vector|sort|map)[\'’] was not declared/', 'missing_include', 'Add the right header: <vector> for vector, <algorithm> for sort, <map> for map.'],
        ['/was not declared in this scope/', 'undeclared', 'You used a name the compiler does not know. Check the spelling (C++ is case-sensitive: Total ≠ total), that the variable is declared BEFORE it is used, and that it is declared inside the same { } block.'],
        ['/expected [\'‘]\}[\'’] at end of input/', 'missing_brace', 'A "{" was opened but never closed. Count your { and } — every block needs a matching "}".'],
        ['/expected [\'‘]\)[\'’]/', 'missing_paren', 'A "(" is not closed. Check the parentheses on this line.'],
        ['/expected primary-expression before/', 'bad_expression', 'Something is missing in this expression (for example a value after an operator, or an extra/missing symbol).'],
        ['/expected unqualified-id/', 'bad_syntax', 'The compiler did not expect this here. Often caused by a stray "}" or ";", or code written outside of main().'],
        ['/missing terminating [\'"‘]?["\'’]? character/', 'unclosed_string', 'A text (string) or character is not closed. Strings use double quotes "like this", characters use single quotes \'a\'.'],
        ['/redeclaration of|conflicting declaration|redefinition of/', 'redeclared', 'This name is declared twice in the same block. Declare a variable only once, then just assign: x = 5;'],
        ['/invalid conversion from/', 'type_mismatch', 'The value has the wrong type for where you put it (for example text into an int). Check your data types.'],
        ['/cannot convert/', 'type_mismatch', 'The value has the wrong type for where you put it. Check the data types of the variables and function parameters.'],
        ['/no match for [\'‘]operator(>>|<<)/', 'stream_operator', 'Check the arrows: cout uses << and cin uses >>. You may also be printing/reading a type the stream does not understand.'],
        ['/no match for [\'‘]operator/', 'bad_operator', 'This operator cannot be used with these types (for example adding a struct, or comparing different types).'],
        ['/invalid operands/', 'bad_operator', 'This operator cannot be used with these types. For example "%" only works with whole numbers (int), not double.'],
        ['/lvalue required/', 'lvalue', 'The left side of "=" must be a variable. Did you write "5 = x" or use "=" where you meant "=="?'],
        ['/assignment of read-only|read-only variable/', 'const_assign', 'You tried to change a const value. Constants cannot be changed after they are created.'],
        ['/too few arguments/', 'wrong_args', 'The function is called with too FEW values. Match the number of arguments to the function parameters.'],
        ['/too many arguments/', 'wrong_args', 'The function is called with too MANY values. Match the number of arguments to the function parameters.'],
        ['/no matching function for call/', 'wrong_args', 'No function matches this call. Check the function name, how many arguments you pass and their types.'],
        ['/return-statement with a value, in function returning [\'‘]void/', 'void_return', 'A void function cannot return a value. Either remove the value or change "void" to a type like int.'],
        ['/return-statement with no value/', 'missing_return_value', 'This function must return a value, e.g. "return 0;" or "return result;".'],
        ['/no return statement in function returning non-void|control reaches end of non-void/', 'no_return', 'This function promises to return a value but some path ends without "return". Add a return statement.'],
        ['/jump to case label|crosses initialization/', 'case_label', 'Variables declared inside a switch case need { } around that case, e.g. case 1: { int x = 5; ... break; }'],
        ['/duplicate case value/', 'case_label', 'Two case labels have the same value. Every case in a switch must be different.'],
        ['/case label .* not within a switch|break statement not within/', 'case_label', '"case"/"break" can only be used inside a switch or a loop.'],
        ['/switch quantity not an integer/', 'case_label', 'switch only works with whole numbers or characters (int, char) — not double or string.'],
        ['/is not a member of [\'‘]std/', 'missing_include', 'This standard-library name needs its header. Check the #include lines at the top.'],
        ['/has no member named/', 'no_member', 'This struct/object does not have that member. Check the spelling of the field name.'],
        ['/invalid types .* for array subscript|subscripted value is (not|neither)/', 'array_index', 'You used [ ] on something that is not an array (or you used the wrong variable).'],
        ['/array must be initialized with a brace|too many initializers/', 'array_init', 'Array initialization problem: use { } and do not put more values than the array size.'],
        ['/storage size of .* isn.t constant|variable-sized object may not be initialized/', 'array_size', 'The array size must be a constant (like 5 or a const int) when you initialize it with { }.'],
        ['/undefined reference to [\'‘`]main/', 'no_main', 'Your program has no main() function. Every C++ program starts running from int main().'],
        ['/undefined reference to/', 'undefined_reference', 'A function was declared (prototype) but its body was never written, or the name is spelled differently.'],
        ['/forbidden|ISO C\+\+ forbids/', 'iso_forbids', 'Standard C++ does not allow this form. Read the line carefully — often a missing type or a Turbo-C++-only feature.'],
        ['/declared void/', 'void_variable', 'A variable cannot have type void. Use int, double, char, bool or string.'],
        ['/does not name a type/', 'unknown_type', 'The compiler does not know this type. Check the spelling (int, double, string...), and that the struct is declared before it is used.'],
        ['/stray [\'‘]\\\\/', 'stray_char', 'There is an unexpected character (often a “smart quote” copied from a PDF/Word file). Retype the quotes and symbols on that line.'],
        ['/expected [\'‘][,;][\'’] or [\'‘][;,][\'’] before|expected initializer before/', 'missing_semicolon', 'Something is missing between two parts of a declaration — usually a ";" or "=".'],
        ['/expected/', 'syntax', 'The compiler expected a different symbol here. Look closely at this line and the one before it.'],
    ];

    private const WARNINGS = [
        ['/suggest parentheses around assignment|used as truth value/', 'assign_in_condition', 'You wrote "=" (assignment) inside a condition. To COMPARE use "==".'],
        ['/is used uninitialized|may be used uninitialized/', 'uninitialized', 'This variable is used before it gets a value. Give it a starting value, e.g. int sum = 0;'],
        ['/unused variable/', 'unused_variable', 'You created a variable but never used it.'],
        ['/comparison of integer expressions of different signedness/', 'signedness', 'Comparing int with an unsigned size (like s.length()). Usually fine for small programs.'],
        ['/statement has no effect|value computed is not used/', 'no_effect', 'This line does nothing. Did you mean to assign (x = x + 1) or print it?'],
        ['/array subscript .* is (above|below) array bounds/', 'out_of_bounds', 'You access an array outside its size. Valid indexes are 0 .. size-1.'],
        ['/control reaches end of non-void/', 'no_return', 'A function that returns a value can end without "return". Add a return at the end.'],
        ['/division by zero/', 'division_by_zero', 'Division by zero! Check the divisor.'],
    ];

    /** @return array<int, array{line:int, col:int, type:string, message:string, key:string, help:string}> */
    public static function parseDiagnostics(string $log): array
    {
        $out = [];
        foreach (preg_split('/\R/', $log) as $line) {
            if (preg_match('/^(?:.*?)main\.cpp:(\d+):(\d+):\s+(fatal error|error|warning):\s+(.*)$/', $line, $m)) {
                [$key, $help] = self::explain($m[4], $m[3] === 'warning');
                $out[] = [
                    'line' => (int) $m[1],
                    'col' => (int) $m[2],
                    'type' => $m[3] === 'warning' ? 'warning' : 'error',
                    'message' => $m[4],
                    'key' => $key,
                    'help' => $help,
                ];
            } elseif (preg_match('/(undefined reference to .*)$/', $line, $m)) {
                [$key, $help] = self::explain($m[1], false);
                $out[] = ['line' => 0, 'col' => 0, 'type' => 'error', 'message' => $m[1], 'key' => $key, 'help' => $help];
            } elseif (preg_match('/fatal error: (.*): No such file or directory/', $line, $m)) {
                $out[] = ['line' => 1, 'col' => 0, 'type' => 'error', 'message' => $line, 'key' => 'missing_header',
                    'help' => 'This header file does not exist. Check the spelling, e.g. <iostream>, <cmath>, <string>, <fstream>.'];
            }
            if (count($out) >= 25) {
                break;
            }
        }

        // Header-not-found is reported with the main.cpp prefix too: make it friendly.
        foreach ($out as &$d) {
            if (str_contains($d['message'], 'No such file or directory')) {
                $d['key'] = 'missing_header';
                $d['help'] = 'This header file does not exist. Check the spelling, e.g. <iostream>, <cmath>, <string>, <fstream>.';
            }
        }

        return $out;
    }

    /** @return array{0:string,1:string} */
    public static function explain(string $message, bool $warning = false): array
    {
        foreach ($warning ? self::WARNINGS : self::RULES as [$pattern, $key, $help]) {
            if (preg_match($pattern.'u', $message)) {
                return [$key, $help];
            }
        }

        return [$warning ? 'warning' : 'compile_error', $warning ? 'A warning: the program compiles, but this line may not do what you expect.' : 'Read the message carefully and look at the line number shown.'];
    }

    /** Friendly text for a failed run. */
    public static function runtime(array $run): array
    {
        return match ($run['status']) {
            'timeout' => ['timeout', '⏱ Time limit exceeded. Your program ran too long — usually an infinite loop (the loop condition never becomes false) or it is waiting for input that never comes.'],
            'output_limit' => ['output_limit', '📜 Too much output! Your program printed far more than expected — probably a loop that never stops.'],
            'crash' => match ($run['signal']) {
                'segfault' => ['segfault', '💥 Crash (segmentation fault): the program touched memory it does not own. Common causes: array index out of range (valid: 0..size-1), using a pointer that is NULL/uninitialized, or endless recursion with no base case.'],
                'fpe' => ['division_by_zero', '💥 Crash: division by zero (or % by zero) with integers.'],
                'abort' => ['abort', '💥 The program stopped itself (abort). Often an exception: out_of_range from .at(), bad_alloc from new, or a failed check.'],
                'memory' => ['memory', '💥 The program used too much memory or was killed by the system.'],
                default => ['crash', '💥 The program crashed while running.'],
            },
            default => ['runtime_error', 'The program finished with an error.'],
        };
    }
}
