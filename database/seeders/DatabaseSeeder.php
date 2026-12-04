<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Application;
use App\Models\Comment;
use App\Models\Course;
use App\Models\Cohort;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Message;
use App\Models\PracticeProblem;
use App\Models\Post;
use App\Models\ProjectShowcase;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ========== USERS ==========
        $admin = User::create([
            'name' => 'Dr. Abebe Kebede',
            'email' => 'admin@bootcamp.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+251911223344',
            'bio' => 'Director of the Summer Bootcamp Program at Dire Dawa University',
        ]);

        $lecturer1 = User::create([
            'name' => 'Mr. Daniel Tesfaye',
            'email' => 'lecturer@bootcamp.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
            'school_name' => 'Dire Dawa University',
            'phone' => '+251922334455',
            'bio' => 'Web Development & Python Instructor',
        ]);

        $lecturer2 = User::create([
            'name' => 'Ms. Fatima Hussein',
            'email' => 'fatima@bootcamp.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
            'school_name' => 'Dire Dawa University',
            'phone' => '+251933445566',
            'bio' => 'Computer Science & Scratch Programming Instructor',
        ]);

        $student1 = User::create([
            'name' => 'Yonas Alemayehu',
            'email' => 'student1@bootcamp.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'school_name' => 'Dire Dawa Preparatory School',
            'grade' => 10,
            'phone' => '+251944556677',
        ]);

        $student2 = User::create([
            'name' => 'Sara Mohammed',
            'email' => 'student2@bootcamp.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'school_name' => 'Kefira Secondary School',
            'grade' => 11,
            'phone' => '+251955667788',
        ]);

        $student3 = User::create([
            'name' => 'Dawit Getachew',
            'email' => 'student3@bootcamp.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'school_name' => 'Meshwalekia Secondary School',
            'grade' => 9,
            'phone' => '+251966778899',
        ]);

        $student4 = User::create([
            'name' => 'Hana Tadesse',
            'email' => 'student4@bootcamp.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'school_name' => 'Jijiga Road Secondary School',
            'grade' => 12,
            'phone' => '+251977889900',
        ]);

        $student5 = User::create([
            'name' => 'Abdi Rahman',
            'email' => 'student5@bootcamp.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'school_name' => 'Dire Dawa Preparatory School',
            'grade' => 10,
            'phone' => '+251988990011',
        ]);

        $students = [$student1, $student2, $student3, $student4, $student5];

        // ========== COHORTS ==========
        $currentCohort = Cohort::create([
            'name' => 'Summer Bootcamp 2025',
            'year' => 2025,
            'status' => 'active',
            'start_date' => '2025-07-15',
            'end_date' => '2025-09-15',
            'application_deadline' => '2025-07-10',
            'max_students' => 50,
            'description' => 'Our flagship summer program for grades 8-12 students in Dire Dawa. Learn web development, Python programming, and computational thinking.',
        ]);

        // ========== COURSES ==========
        $webCourse = Course::create([
            'title' => 'Web Development Basics',
            'description' => 'Learn HTML, CSS, and JavaScript to build your first websites. From zero to your own personal webpage.',
            'track' => 'web_basics',
            'published' => true,
            'created_by' => $lecturer1->id,
        ]);

        $pythonCourse = Course::create([
            'title' => 'Python Programming',
            'description' => 'Discover the power of Python through hands-on projects. Learn variables, loops, functions, and build simple games.',
            'track' => 'python',
            'published' => true,
            'created_by' => $lecturer1->id,
        ]);

        // ========== LESSONS ==========
        // Web Dev Lessons
        $webLessons = [
            ['title' => 'What is the Web?', 'content' => "## What is the Web?\n\nThe World Wide Web is a system of interconnected hypertext documents accessed via the Internet.\n\n### Key Concepts\n- **HTML** (HyperText Markup Language) - The structure of web pages\n- **CSS** (Cascading Style Sheets) - The appearance and layout\n- **JavaScript** - The interactive behavior\n\nWhen you visit any website, your browser downloads HTML, CSS, and JavaScript files and renders them into what you see on screen.\n\n### Your First HTML Page\n```html\n<!DOCTYPE html>\n<html>\n<head>\n    <title>My First Page</title>\n</head>\n<body>\n    <h1>Hello, Dire Dawa!</h1>\n    <p>This is my first web page.</p>\n</body>\n</html>\n```", 'sort_order' => 1, 'duration_minutes' => 20],
            ['title' => 'HTML Fundamentals', 'content' => "## HTML Fundamentals\n\nHTML uses **tags** to define elements on a page.\n\n### Common Tags\n- `<h1>` to `<h6>` — Headings\n- `<p>` — Paragraphs\n- `<a>` — Links\n- `<img>` — Images\n- `<div>` — Container\n- `<ul>`, `<ol>`, `<li>` — Lists\n\n### Exercise\nCreate a page about your favorite school subject using at least 5 different HTML tags.", 'sort_order' => 2, 'duration_minutes' => 25],
            ['title' => 'CSS Styling', 'content' => "## CSS Styling\n\nCSS makes your HTML look beautiful!\n\n### Example\n```css\nbody {\n    font-family: Arial, sans-serif;\n    background-color: #f0f0f0;\n}\n\nh1 {\n    color: #009A44;\n    text-align: center;\n}\n\n.card {\n    background: white;\n    border-radius: 8px;\n    padding: 20px;\n    margin: 10px;\n    box-shadow: 0 2px 4px rgba(0,0,0,0.1);\n}\n```\n\n### Task\nStyle your HTML page from the previous lesson. Add colors, fonts, and spacing.", 'sort_order' => 3, 'duration_minutes' => 30],
            ['title' => 'JavaScript Basics', 'content' => "## JavaScript Basics\n\nJavaScript makes your pages interactive!\n\n### Your First Script\n```javascript\n// Variables\nlet studentName = 'Yonas';\nlet grade = 10;\n\n// Condition\nif (grade >= 9) {\n    console.log(studentName + ' is eligible!');\n}\n\n// Function\nfunction greet(name) {\n    return 'Hello, ' + name + '!';\n}\n\nconsole.log(greet('Dire Dawa'));\n```\n\n### Challenge\nCreate a simple calculator that adds two numbers.", 'sort_order' => 4, 'duration_minutes' => 25],
            ['title' => 'Build Your Portfolio', 'content' => "## Build Your Portfolio Website\n\nIn this final lesson, combine everything you've learned!\n\n### Requirements\n1. A homepage with your name and photo\n2. An \"About Me\" section\n3. A \"My Projects\" section with at least 3 items\n4. A contact form\n5. Responsive design (looks good on mobile)\n\n### Tips\n- Use the color green (#009A44) to represent Ethiopian pride\n- Keep the design clean and simple\n- Test on your phone before submitting!", 'sort_order' => 5, 'duration_minutes' => 40],
        ];

        foreach ($webLessons as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $webCourse->id]));
        }

        // Python Lessons
        $pythonLessons = [
            ['title' => 'Introduction to Python', 'content' => "## Introduction to Python\n\nPython is one of the most popular programming languages in the world!\n\n### Why Python?\n- Easy to learn and read\n- Used for web apps, data science, AI, and more\n- Huge community and lots of resources\n\n### Your First Program\n```python\nprint(\"Hello, Dire Dawa!\")\nprint(\"Welcome to the Summer Bootcamp\")\n```\n\n### Variables\n```python\nname = \"Yonas\"\nage = 15\nis_student = True\n\nprint(f\"My name is {name}, I am {age} years old\")\n```", 'sort_order' => 1, 'duration_minutes' => 20],
            ['title' => 'Control Flow', 'content' => "## Control Flow\n\nControl flow lets your programs make decisions and repeat tasks.\n\n### If/Else\n```python\ngrade = 85\n\nif grade >= 90:\n    print(\"Excellent!\")\nelif grade >= 70:\n    print(\"Good job!\")\nelse:\n    print(\"Keep trying!\")\n```\n\n### For Loops\n```python\nfor i in range(1, 6):\n    print(f\"Lesson {i}\")\n\nschools = [\"Kefira\", \"Meshwalekia\", \"Prep School\"]\nfor school in schools:\n    print(f\"Welcome from {school}!\")\n```\n\n### Challenge\nWrite a program that prints all even numbers from 1 to 50.", 'sort_order' => 2, 'duration_minutes' => 25],
            ['title' => 'Functions & Lists', 'content' => "## Functions & Lists\n\n### Functions\n```python\ndef calculate_average(scores):\n    total = sum(scores)\n    return total / len(scores)\n\nstudent_scores = [85, 92, 78, 95, 88]\navg = calculate_average(student_scores)\nprint(f\"Average score: {avg:.1f}\")\n```\n\n### Lists\n```python\n# Creating lists\nlanguages = [\"Python\", \"JavaScript\", \"HTML\"]\n\n# Adding items\nlanguages.append(\"CSS\")\n\n# List comprehension\nweb_languages = [lang for lang in languages if lang in [\"HTML\", \"CSS\", \"JavaScript\"]]\n```\n\n### Mini Project: Grade Calculator\nBuild a program that takes a list of student grades and calculates the class average.", 'sort_order' => 3, 'duration_minutes' => 30],
            ['title' => 'File Handling & Dictionaries', 'content' => "## File Handling & Dictionaries\n\n### Dictionaries\n```python\nstudent = {\n    \"name\": \"Sara\",\n    \"school\": \"Kefira Secondary\",\n    \"grade\": 11,\n    \"scores\": [88, 92, 85]\n}\n\nprint(student[\"name\"])  # Sara\n```\n\n### Reading Files\n```python\n# Reading a text file\nwith open(\"students.txt\", \"r\") as file:\n    for line in file:\n        print(line.strip())\n\n# Writing to a file\nwith open(\"report.txt\", \"w\") as file:\n    file.write(\"Class Report\\n\")\n    file.write(f\"Average: {average}\\n\")\n```\n\n### Task\nCreate a program that reads student names from a file and sorts them alphabetically.", 'sort_order' => 4, 'duration_minutes' => 30],
            ['title' => 'Final Project: Student Manager', 'content' => "## Final Project: Student Manager\n\nBuild a complete student management system!\n\n### Requirements\n1. Add new students (name, school, grade)\n2. Record scores for each student\n3. View all students and their averages\n4. Find the top student\n5. Save data to a file\n\n### Starter Code\n```python\nstudents = []\n\ndef add_student(name, school, grade):\n    student = {\n        \"name\": name,\n        \"school\": school,\n        \"grade\": grade,\n        \"scores\": []\n    }\n    students.append(student)\n    return student\n\n# Your code here!\n```\n\n### Bonus\nAdd a menu system so users can choose actions from a numbered list.", 'sort_order' => 5, 'duration_minutes' => 45],
        ];

        foreach ($pythonLessons as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $pythonCourse->id]));
        }

        // ========== PRACTICE PROBLEMS ==========
        PracticeProblem::create([
            'course_id' => $webCourse->id,
            'title' => 'Build a Personal Introduction Page',
            'description' => "Create an HTML page that introduces yourself. Include:\n- Your name as a main heading\n- A paragraph about yourself\n- A list of your hobbies\n- A link to your favorite website\n\nSubmit your HTML code below.",
            'expected_output' => 'A valid HTML page with headings, paragraphs, lists, and at least one link.',
            'hints' => 'Remember to start with <!DOCTYPE html> and close all your tags!',
            'difficulty' => 1,
            'max_score' => 100,
        ]);

        PracticeProblem::create([
            'course_id' => $webCourse->id,
            'title' => 'Style a Card Component',
            'description' => "Create a styled card component using HTML and CSS. The card should have:\n- A title\n- An image placeholder\n- A paragraph of text\n- A \"Read More\" button\n- Rounded corners, shadows, and padding\n\nSubmit your HTML and CSS code.",
            'difficulty' => 2,
            'max_score' => 100,
        ]);

        PracticeProblem::create([
            'course_id' => $pythonCourse->id,
            'title' => 'Number Guessing Game',
            'description' => "Write a Python program that:\n1. Generates a random number between 1 and 20\n2. Asks the user to guess\n3. Tells them if they're too high, too low, or correct\n4. Keeps asking until they get it right\n5. Shows how many attempts it took\n\nSubmit your Python code below.",
            'expected_output' => 'A working Python program with input(), random module, and a loop.',
            'hints' => 'Import the random module: import random\nUse random.randint(1, 20) to generate the number.',
            'difficulty' => 2,
            'max_score' => 100,
        ]);

        PracticeProblem::create([
            'course_id' => $pythonCourse->id,
            'title' => 'Student Grade Calculator',
            'description' => "Create a Python program that:\n1. Stores student data in a list of dictionaries\n2. Calculates each student's average\n3. Finds the class average\n4. Identifies the top student\n5. Prints a formatted report\n\nSubmit your code below.",
            'difficulty' => 3,
            'max_score' => 150,
        ]);

        // ========== ENROLLMENTS ==========
        foreach ($students as $student) {
            Enrollment::create([
                'user_id' => $student->id,
                'course_id' => $webCourse->id,
                'cohort_id' => $currentCohort->id,
                'progress' => rand(10, 80),
                'status' => 'enrolled',
            ]);

            Enrollment::create([
                'user_id' => $student->id,
                'course_id' => $pythonCourse->id,
                'cohort_id' => $currentCohort->id,
                'progress' => rand(5, 60),
                'status' => 'enrolled',
            ]);
        }

        // ========== LESSON PROGRESS ==========
        $webLessonsAll = $webCourse->lessons()->get();
        $pythonLessonsAll = $pythonCourse->lessons()->get();

        foreach ($students as $student) {
            // Random progress on web lessons
            $completedCount = rand(1, 4);
            for ($i = 0; $i < $completedCount && $i < $webLessonsAll->count(); $i++) {
                LessonProgress::create([
                    'user_id' => $student->id,
                    'lesson_id' => $webLessonsAll[$i]->id,
                    'completed' => true,
                    'completed_at' => now()->subDays(rand(1, 14)),
                ]);
            }

            // Random progress on python lessons
            $completedCount = rand(0, 3);
            for ($i = 0; $i < $completedCount && $i < $pythonLessonsAll->count(); $i++) {
                LessonProgress::create([
                    'user_id' => $student->id,
                    'lesson_id' => $pythonLessonsAll[$i]->id,
                    'completed' => true,
                    'completed_at' => now()->subDays(rand(1, 14)),
                ]);
            }
        }

        // ========== APPLICATIONS ==========
        $applications = [
            ['applicant_name' => 'Bereket Siyoum', 'email' => 'bereket@email.com', 'school_name' => 'Dire Dawa Preparatory School', 'grade' => 9, 'motivation' => 'I want to learn programming to build apps that help our community. I am very motivated and eager to learn.', 'status' => 'accepted'],
            ['applicant_name' => 'Miriam Abdu', 'email' => 'miriam@email.com', 'school_name' => 'Kefira Secondary School', 'grade' => 11, 'motivation' => 'I am passionate about technology and want to pursue computer science in university. This bootcamp is a great opportunity.', 'status' => 'accepted'],
            ['applicant_name' => 'Tamrat Worku', 'email' => 'tamrat@email.com', 'school_name' => 'Meshwalekia Secondary School', 'grade' => 10, 'motivation' => 'I have been teaching myself HTML from YouTube videos and want to learn more in a structured environment.', 'status' => 'pending'],
            ['applicant_name' => 'Destya Mekonnen', 'email' => 'destya@email.com', 'school_name' => 'Jijiga Road Secondary School', 'grade' => 12, 'motivation' => 'As a final year student, I want to gain practical skills before university. I am especially interested in web development.', 'status' => 'pending'],
            ['applicant_name' => 'Ismael Omar', 'email' => 'ismael@email.com', 'school_name' => 'Dire Dawa Preparatory School', 'grade' => 8, 'motivation' => 'My older sister told me about this program. I am young but very curious about computers and technology.', 'status' => 'pending'],
        ];

        foreach ($applications as $app) {
            Application::create(array_merge($app, [
                'cohort_id' => $currentCohort->id,
                'guardian_name' => 'Parent of ' . $app['applicant_name'],
                'guardian_phone' => '+2519' . rand(10000000, 99999999),
            ]));
        }

        // ========== PROJECT SHOWCASES ==========
        ProjectShowcase::create([
            'title' => 'Ethiopian History Timeline',
            'description' => 'An interactive timeline showcasing major events in Ethiopian history, built with HTML, CSS, and JavaScript. Features smooth scrolling and animated reveals.',
            'student_name' => 'Yonas Alemayehu',
            'cohort_id' => $currentCohort->id,
            'featured' => true,
            'sort_order' => 1,
        ]);

        ProjectShowcase::create([
            'title' => 'Dire Dawa Weather App',
            'description' => 'A Python command-line application that fetches and displays weather information for Dire Dawa. Uses API integration and data formatting.',
            'student_name' => 'Sara Mohammed',
            'cohort_id' => $currentCohort->id,
            'featured' => true,
            'sort_order' => 2,
        ]);

        ProjectShowcase::create([
            'title' => 'Student Grade Tracker',
            'description' => 'A web-based grade tracking system where students can input their grades, calculate averages, and visualize performance with charts.',
            'student_name' => 'Dawit Getachew',
            'cohort_id' => $currentCohort->id,
            'featured' => true,
            'sort_order' => 3,
        ]);

        ProjectShowcase::create([
            'title' => 'Amharic Flashcard App',
            'description' => 'A Python quiz application that helps students learn Amharic vocabulary through spaced repetition and interactive flashcards.',
            'student_name' => 'Hana Tadesse',
            'cohort_id' => $currentCohort->id,
            'featured' => false,
            'sort_order' => 4,
        ]);

        // ========== POSTS ==========
        $post1 = Post::create([
            'user_id' => $lecturer1->id,
            'title' => 'Welcome to Summer Bootcamp 2025!',
            'body' => "Dear students,\n\nWelcome to the Dire Dawa University Summer Bootcamp! We are thrilled to have you join us this summer.\n\nThis year, we have an exciting curriculum covering:\n- **Web Development** (HTML, CSS, JavaScript)\n- **Python Programming** (from basics to projects)\n\nPlease make sure to:\n1. Check the course schedule regularly\n2. Complete lessons in order\n3. Ask questions whenever you're stuck\n4. Have fun and collaborate with your peers!\n\nLet's make this an amazing summer of learning! 🚀",
            'category' => 'announcement',
            'cohort_id' => $currentCohort->id,
            'pinned' => true,
        ]);

        $post2 = Post::create([
            'user_id' => $student1->id,
            'title' => 'Tips for learning HTML',
            'body' => "Hey everyone! Here are some tips I found helpful for learning HTML:\n\n1. **Practice daily** — even 15 minutes helps\n2. **Build real things** — don't just read, code!\n3. **Use the browser inspector** — it's your best friend\n4. **Don't memorize everything** — understanding patterns matters more\n\nFeel free to share your own tips below! 💡",
            'category' => 'discussion',
            'cohort_id' => $currentCohort->id,
        ]);

        $post3 = Post::create([
            'user_id' => $student2->id,
            'title' => 'Study group for Python',
            'body' => "Is anyone interested in forming a study group for the Python course? I think we could help each other with the practice problems.\n\nWe could meet in the computer lab after sessions or study online.\n\nWho's in? 🐍",
            'category' => 'discussion',
            'cohort_id' => $currentCohort->id,
        ]);

        $post4 = Post::create([
            'user_id' => $lecturer2->id,
            'title' => 'Lab Session This Saturday',
            'body' => "Dear students,\n\nThere will be an extra lab session this Saturday from 2:00 PM to 5:00 PM.\n\n**Topic:** Building your first interactive web page\n**Location:** Dire Dawa University Computer Lab B\n\nPlease bring:\n- Your laptops (if you have one)\n- A notebook\n- Your enthusiasm!\n\nSee you there!",
            'category' => 'announcement',
            'cohort_id' => $currentCohort->id,
        ]);

        // ========== COMMENTS ==========
        Comment::create([
            'post_id' => $post1->id,
            'user_id' => $student1->id,
            'body' => "Thank you Mr. Daniel! I'm so excited to start learning web development!",
        ]);

        Comment::create([
            'post_id' => $post1->id,
            'user_id' => $student2->id,
            'body' => "Looking forward to the Python track! 🐍",
        ]);

        Comment::create([
            'post_id' => $post2->id,
            'user_id' => $student3->id,
            'body' => "Great tips! I also recommend freeCodeCamp — it's free and very helpful.",
        ]);

        Comment::create([
            'post_id' => $post3->id,
            'user_id' => $student4->id,
            'body' => "I'm in! Let's create a WhatsApp group for coordination.",
        ]);

        Comment::create([
            'post_id' => $post3->id,
            'user_id' => $student5->id,
            'body' => "Count me in too! I'm struggling with the loops chapter.",
        ]);

        // ========== MESSAGES ==========
        Message::create([
            'sender_id' => $student1->id,
            'receiver_id' => $lecturer1->id,
            'body' => "Hello Mr. Daniel, I have a question about the CSS lesson. How do I center a div horizontally? I've been trying for an hour.",
            'read' => true,
        ]);

        Message::create([
            'sender_id' => $lecturer1->id,
            'receiver_id' => $student1->id,
            'body' => "Hi Yonas! Great question. You can center a div using:\n\n```css\n.container {\n    display: flex;\n    justify-content: center;\n}\n```\n\nOr with margin auto:\n```css\n.container {\n    width: 80%;\n    margin: 0 auto;\n}\n```\n\nTry both and see which one you prefer!",
            'read' => true,
        ]);

        Message::create([
            'sender_id' => $student2->id,
            'receiver_id' => $lecturer1->id,
            'body' => "Sir, I submitted my Python practice problem but haven't received feedback yet. Could you please review it when you get a chance?",
            'read' => false,
        ]);

        // ========== ANNOUNCEMENTS ==========
        Announcement::create([
            'user_id' => $admin->id,
            'cohort_id' => $currentCohort->id,
            'title' => 'Registration Now Open for Summer Bootcamp 2025',
            'body' => 'We are excited to announce that registration is now open for the Dire Dawa University Student Summer Bootcamp 2025! Students in grades 8-12 from Dire Dawa and surrounding areas are welcome to apply. The deadline is July 10, 2025.',
            'public' => true,
        ]);

        Announcement::create([
            'user_id' => $lecturer1->id,
            'cohort_id' => $currentCohort->id,
            'title' => 'New Practice Problems Available',
            'body' => 'Three new practice problems have been posted in both the Web Development and Python courses. Make sure to complete them before the deadline next Friday.',
            'public' => false,
        ]);
    }
}
