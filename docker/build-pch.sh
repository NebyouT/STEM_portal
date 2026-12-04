#!/bin/bash
# Precompile <iostream> so student programs compile ~2x faster.
# The flags MUST match the start of ARENA_CXX_FLAGS (-std=c++17 -O0).
set -e
mkdir -p /opt/arena-pch
IOSTREAM=$(find /usr/include/c++ -maxdepth 2 -name iostream | sort -V | tail -1)
g++ -std=c++17 -O0 -x c++-header "$IOSTREAM" -o /opt/arena-pch/iostream.gch
chmod -R a+rX /opt/arena-pch
# Report whether the precompiled header is really used (does not fail the build).
printf '#include <iostream>\nint main(){std::cout<<"ok";}\n' > /tmp/pch-test.cpp
if g++ -std=c++17 -O0 -pipe -Wall -I/opt/arena-pch -H /tmp/pch-test.cpp -o /tmp/pch-test 2>&1 | grep -q '^! /opt/arena-pch/iostream.gch'; then
    echo "PCH: iostream.gch is used"
else
    echo "PCH: not used (compiles will still work, just slower)"
fi
rm -f /tmp/pch-test /tmp/pch-test.cpp
