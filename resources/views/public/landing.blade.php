<x-app-layout title="Dire Dawa University Summer Bootcamp">

    {{-- Hero Section — Clean, White, Logo-Centered --}}
    <section class="relative bg-white overflow-hidden">
        <div class="ddu-stripe h-1"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                {{-- Left: Text --}}
                <div class="flex-1 text-center lg:text-left">
                    <div class="inline-flex items-center bg-ddu-yellow-50 rounded-full px-4 py-1 mb-6 border border-ddu-yellow">
                        <span class="w-2 h-2 bg-ddu-green rounded-full mr-2 animate-pulse"></span>
                        <span class="text-ddu-bronze text-sm font-medium">
                            @if($activeCohort)
                                {{ $activeCohort->name }} — Now Enrolling!
                            @elseif($upcomingCohort)
                                {{ $upcomingCohort->name }} — Opening Soon!
                            @else
                                Summer Bootcamp Program
                            @endif
                        </span>
                    </div>

                    <h1 class="font-serif text-4xl md:text-5xl font-bold text-ddu-dark leading-tight mb-6">
                        Empowering<br>
                        <span class="text-ddu-blue">Ethiopia's</span> Next<br>
                        <span class="text-ddu-bronze">Tech Leaders</span>
                    </h1>

                    <p class="text-lg text-gray-600 max-w-xl mb-8 leading-relaxed">
                        A free summer bootcamp for students in grades 8–12 in Dire Dawa. Learn web development, Python programming, and computational thinking from university instructors.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        @if($activeCohort || $upcomingCohort)
                            <a href="{{ route('public.apply') }}" class="bg-ddu-blue text-white hover:bg-ddu-blue-dark px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg shadow-blue-100">
                                Apply Now →
                            </a>
                        @endif
                        <a href="{{ route('public.programs') }}" class="border-2 border-ddu-blue text-ddu-blue hover:bg-ddu-blue hover:text-white px-8 py-4 rounded-lg font-bold text-lg transition-all">
                            View Programs →
                        </a>
                    </div>
                </div>

                {{-- Right: Logo --}}
                <div class="flex-shrink-0">
                    <img src="{{ asset('ddu-logo.png') }}" alt="Dire Dawa University" class="w-64 h-64 md:w-80 md:h-80 rounded-full shadow-2xl border-4 border-white">
                </div>
            </div>
        </div>
    </section>

    {{-- Stats Bar --}}
    <section class="bg-ddu-blue-50 border-y border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div>
                    <div class="text-3xl font-bold text-ddu-blue">8–12</div>
                    <div class="text-gray-500 text-sm mt-1">Grade Levels</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-ddu-blue">{{ $pastCohorts->count() + ($activeCohort ? 1 : 0) }}</div>
                    <div class="text-gray-500 text-sm mt-1">Cohorts Completed</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-ddu-blue">{{ $courses->count() }}</div>
                    <div class="text-gray-500 text-sm mt-1">Courses Available</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-ddu-green">Free</div>
                    <div class="text-gray-500 text-sm mt-1">For All Students</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Programs Section --}}
    <section id="programs" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-ddu-dark mb-4">Our Programs</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Structured curriculum tracks designed for beginners, taught by university instructors.</p>
                <div class="w-16 h-1 bg-ddu-yellow mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 hover:shadow-lg transition-all">
                    <div class="h-3 bg-ddu-blue"></div>
                    <div class="p-8">
                        <div class="w-14 h-14 bg-ddu-blue-50 rounded-2xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-ddu-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">Web Development Basics</h3>
                        <p class="text-gray-600 text-sm mb-4">Learn HTML, CSS, and JavaScript to build your own websites.</p>
                        <ul class="text-sm text-gray-500 space-y-1 mb-6">
                            <li class="flex items-center"><span class="text-ddu-green mr-2">✓</span> HTML & Page Structure</li>
                            <li class="flex items-center"><span class="text-ddu-green mr-2">✓</span> CSS Styling & Layouts</li>
                            <li class="flex items-center"><span class="text-ddu-green mr-2">✓</span> JavaScript Interactivity</li>
                            <li class="flex items-center"><span class="text-ddu-green mr-2">✓</span> Build a Portfolio Website</li>
                        </ul>
                        <span class="text-ddu-blue font-semibold text-sm">5 Lessons • 8 Practice Problems</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 hover:shadow-lg transition-all">
                    <div class="h-3 bg-ddu-yellow"></div>
                    <div class="p-8">
                        <div class="w-14 h-14 bg-ddu-yellow-50 rounded-2xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-ddu-bronze" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-ddu-dark mb-2">Python Programming</h3>
                        <p class="text-gray-600 text-sm mb-4">Discover the power of Python through hands-on projects.</p>
                        <ul class="text-sm text-gray-500 space-y-1 mb-6">
                            <li class="flex items-center"><span class="text-ddu-green mr-2">✓</span> Variables, Loops & Functions</li>
                            <li class="flex items-center"><span class="text-ddu-green mr-2">✓</span> Lists & Dictionaries</li>
                            <li class="flex items-center"><span class="text-ddu-green mr-2">✓</span> File Handling</li>
                            <li class="flex items-center"><span class="text-ddu-green mr-2">✓</span> Build a Student Manager App</li>
                        </ul>
                        <span class="text-ddu-bronze font-semibold text-sm">5 Lessons • 8 Practice Problems</span>
                    </div>
                </div>
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('public.programs') }}" class="text-ddu-blue hover:text-ddu-blue-dark font-bold text-sm transition-colors">
                    View All Programs (Online & In-Person) →
                </a>
            </div>
        </div>
    </section>

    {{-- Student Showcase --}}
    @if($showcases->count())
    <section class="py-20 bg-ddu-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-ddu-dark mb-4">Student Showcase</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Projects built by our talented students during the bootcamp.</p>
                <div class="w-16 h-1 bg-ddu-yellow mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($showcases as $showcase)
                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-lg transition-all border border-gray-100">
                    <div class="h-40 bg-gradient-to-br from-ddu-blue to-blue-600 flex items-center justify-center">
                        <svg class="w-14 h-14 text-ddu-yellow opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="p-6">
                        <h3 class="font-serif text-lg font-bold text-ddu-dark mb-2">{{ $showcase->title }}</h3>
                        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($showcase->description, 120) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">by {{ $showcase->student_name }}</span>
                            @if($showcase->project_url)
                                <a href="{{ $showcase->project_url }}" class="text-ddu-blue hover:text-ddu-blue-dark text-sm font-medium">View →</a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- How to Apply --}}
    <section class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-ddu-dark mb-4">How to Apply</h2>
                <p class="text-gray-600">Simple 4-step process to join the bootcamp</p>
                <div class="w-16 h-1 bg-ddu-yellow mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Submit Application', 'desc' => 'Fill out the online form with your details.', 'icon' => '📝'],
                        ['num' => '02', 'title' => 'Review Process', 'desc' => 'Our team reviews all applications.', 'icon' => '👀'],
                        ['num' => '03', 'title' => 'Acceptance', 'desc' => 'Receive your notification via email.', 'icon' => '📬'],
                        ['num' => '04', 'title' => 'Start Learning!', 'desc' => 'Begin your bootcamp journey.', 'icon' => '🚀'],
                    ];
                @endphp
                @foreach($steps as $step)
                <div class="text-center">
                    <div class="w-16 h-16 bg-ddu-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl">{{ $step['icon'] }}</span>
                    </div>
                    <h3 class="font-serif font-bold text-ddu-dark mb-1">{{ $step['title'] }}</h3>
                    <p class="text-gray-500 text-sm">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                @if($activeCohort || $upcomingCohort)
                    <a href="{{ route('public.apply') }}" class="inline-block bg-ddu-blue text-white hover:bg-ddu-blue-dark px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg shadow-blue-100">
                        Start Your Application →
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Coming Soon Section --}}
    @if(isset($comingSoonProjects) && $comingSoonProjects->count())
    <section class="py-20 bg-ddu-sand-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center bg-white rounded-full px-4 py-1 mb-4 border border-ddu-sand">
                    <span class="w-2 h-2 bg-ddu-bronze rounded-full mr-2 animate-pulse"></span>
                    <span class="text-ddu-bronze text-sm font-medium">Coming Soon</span>
                </div>
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-ddu-dark mb-4">Exciting Things Ahead</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">New projects and programs launching soon. Register your interest!</p>
                <div class="w-16 h-1 bg-ddu-bronze mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($comingSoonProjects as $item)
                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-lg transition-all border border-gray-100">
                    <div class="h-24 bg-gradient-to-r from-ddu-yellow-50 to-ddu-blue-50 flex items-center justify-center">
                        <span class="text-4xl">@if($item->type === 'course') 📚 @elseif($item->type === 'program') 🚀 @else 💡 @endif</span>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-ddu-bronze bg-ddu-sand-50 px-2 py-1 rounded capitalize">{{ $item->type }}</span>
                            @if($item->expected_date)
                                <span class="text-xs text-gray-500">{{ $item->expected_date->format('M Y') }}</span>
                            @endif
                        </div>
                        <h3 class="font-serif text-lg font-bold text-ddu-dark mb-2">{{ $item->title }}</h3>
                        @if($item->description)
                            <p class="text-gray-600 text-sm mb-3">{{ Str::limit($item->description, 100) }}</p>
                        @endif

                        @if($item->accepting_registrations)
                            <div x-data="{ showForm: false }">
                                <button @click="showForm = !showForm" class="text-ddu-blue text-sm font-medium hover:underline">
                                    Register Interest ({{ $item->registrations_count }}) →
                                </button>
                                <div x-show="showForm" x-transition class="mt-3 space-y-2">
                                    <form method="POST" action="{{ route('public.register-interest') }}">
                                        @csrf
                                        <input type="hidden" name="coming_soon_project_id" value="{{ $item->id }}">
                                        <input type="text" name="name" placeholder="Your name" required class="w-full text-sm rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                                        <input type="email" name="email" placeholder="Your email" required class="w-full text-sm rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue">
                                        <button type="submit" class="w-full bg-ddu-blue text-white hover:bg-ddu-blue-dark py-2 rounded-lg text-sm font-bold">Submit Interest</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Announcements --}}
    @if($announcements->count())
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="font-serif text-3xl font-bold text-ddu-dark mb-4">Latest Announcements</h2>
                <div class="w-16 h-1 bg-ddu-yellow mx-auto rounded-full"></div>
            </div>

            <div class="space-y-4">
                @foreach($announcements as $announcement)
                <div class="ethiopian-border bg-ddu-blue-50 rounded-xl p-6">
                    <h3 class="font-serif text-lg font-bold text-ddu-dark">{{ $announcement->title }}</h3>
                    <p class="text-gray-600 text-sm mt-2">{{ Str::limit($announcement->body, 200) }}</p>
                    <span class="text-xs text-gray-400 mt-3 block">{{ $announcement->created_at->diffForHumans() }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- CTA Banner --}}
    <section class="py-16 bg-ddu-blue">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <img src="{{ asset('ddu-logo.png') }}" alt="DDU" class="w-20 h-20 rounded-full mx-auto mb-6 shadow-lg border-4 border-white">
            <h2 class="font-serif text-3xl font-bold text-white mb-4">Ready to Start Your Journey?</h2>
            <p class="text-blue-100 text-lg mb-8 max-w-xl mx-auto">Join hundreds of students who have learned to code through our bootcamp program.</p>
            @if($activeCohort || $upcomingCohort)
                <a href="{{ route('public.apply') }}" class="bg-ddu-yellow text-ddu-blue hover:bg-yellow-400 px-8 py-4 rounded-lg font-bold text-lg transition-all shadow-lg">
                    Apply Now — It's Free →
                </a>
            @endif
        </div>
    </section>
</x-app-layout>
