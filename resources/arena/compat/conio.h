// Code Arena compatibility shim for Turbo C++ <conio.h>.
// The online judge has no keyboard/screen, so these do nothing.
#pragma once
inline int getch() { return 0; }
inline int getche() { return 0; }
inline void clrscr() {}
