<?php

namespace App\Arena;

/**
 * Static checks on student code before it is compiled:
 *  - safety blocklist (defence in depth on top of the sandbox)
 *  - per-level "must use" / "must not use" rules (e.g. "solve it with a for loop")
 */
class SourceGuard
{
    private const BLOCKED = [
        '/#\s*include\s*[<"]\s*(sys\/|unistd|netinet|arpa\/|netdb|windows\.h|winsock|thread|future|filesystem|dlfcn|signal\.h|csignal|spawn|pthread|process\.h|dirent)/i'
            => 'This header is not allowed in the Arena (system / network / thread access).',
        '/\b(system|popen|_popen|fork|vfork|execl|execlp|execle|execv|execvp|execve|syscall|socket|connect|ptrace|dlopen|mmap|chroot|setuid|setgid|kill|raise)\s*\(/'
            => 'Calling the operating system (system, fork, exec, socket ...) is not allowed in the Arena.',
        '/\b(__asm__|asm)\s*[\(\{"]/' => 'Inline assembly is not allowed in the Arena.',
        '/std\s*::\s*filesystem|\bfilesystem\s*::/' => 'std::filesystem is not allowed in the Arena.',
        '/"\s*(\/|\\\\)(etc|proc|sys|dev|var|usr|home|root|tmp|bin|opt|app|srv|run|boot)\b/i'
            => 'Programs may only open files in their own folder (use a simple name like "data.txt").',
        '/"[^"\n]*\.\.[\/\\\\]/' => 'Programs may only open files in their own folder (no "../").',
    ];

    /** Returns an error message, or null when the code may be compiled. */
    public static function blocked(string $code): ?string
    {
        if (mb_strlen($code) > config('arena.max_code', 20000)) {
            return 'Your program is too long for the Arena.';
        }
        $clean = self::stripComments($code);
        // system("pause") / system("cls") are common in Windows examples: allowed (turned off at compile time).
        $clean = (string) preg_replace('/\bsystem\s*\(\s*"(pause|cls|clear)"\s*\)/i', '0', $clean);
        foreach (self::BLOCKED as $pattern => $message) {
            if (preg_match($pattern, $clean)) {
                return '🔒 '.$message;
            }
        }

        return null;
    }

    /**
     * Level rules, e.g. ['require' => ['for' => 'Use a for loop'], 'forbid' => ['while' => 'No while loops']]
     * Keys are regexes (without delimiters) checked on code with comments and strings removed.
     *
     * @return array<int,string> list of broken rules
     */
    public static function ruleViolations(string $code, array $level): array
    {
        $bare = self::stripStrings(self::stripComments($code));
        $problems = [];
        foreach ($level['require'] ?? [] as $pattern => $message) {
            if (! preg_match('~'.$pattern.'~', $bare)) {
                $problems[] = $message;
            }
        }
        foreach ($level['forbid'] ?? [] as $pattern => $message) {
            if (preg_match('~'.$pattern.'~', $bare)) {
                $problems[] = $message;
            }
        }

        return $problems;
    }

    public static function stripComments(string $code): string
    {
        // Remove // and /* */ comments but keep string literals intact.
        return (string) preg_replace_callback(
            '~("(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\')|//[^\n]*|/\*.*?\*/~s',
            fn ($m) => isset($m[1]) && $m[1] !== '' ? $m[1] : ' ',
            $code
        );
    }

    public static function stripStrings(string $code): string
    {
        return (string) preg_replace('~"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'~s', '""', $code);
    }
}
