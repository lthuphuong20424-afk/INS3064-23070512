Homework 02 - Grade Calculator
Student: Le Thu Phuong (23070512)
Course: INS3064 - Multimedia Design and Web Development
Overview
GradeLab is a PHP-based student grade calculator. It uses arrays, loops, conditional statements and functions to process sample student scores and display class statistics.
Features
- Editable scores for five sample students across three subjects
- Individual averages, letter grades and pass/fail results
- Class average, highest and lowest averages, pass rate and grade distribution
- Server-side validation and a responsive dashboard
Grading Rules
The current implementation uses a sample 0–100 scale, equal subject weights, and grade boundaries A ≥ 90, B ≥ 80, C ≥ 70, D ≥ 60, F < 60. The passing threshold is 60. Verify these assumptions against the official homework instructions before submission.
Files
File	Purpose
grade_calculator.php	PHP calculation logic, HTML interface and embedded CSS
README.md	Documentation


How to Run
1. Place the repository inside C:\xampp\htdocs\.
2. Start Apache in XAMPP.
3. Open http://localhost/INS3064-23070512/week-02/homework/grade_calculator.php.
4. Edit the sample scores and click Calculate results.
Testing
- Default sample data: class average 73.53, highest 90.00, lowest 51.67, pass rate 80%.
- Test all five letter-grade boundaries and scores of 0 and 100.
- Verify that blank or out-of-range input is rejected.
- Verify that resetting restores the sample data.
What I Learned
- Practice using indexed and associative arrays to represent student records.
- Use foreach loops to process records and render a table.
- Use functions and conditional statements to calculate and classify grades.
- Validate numeric input before generating results.
Problems and How I Solved Them
TODO: Describe the actual issues encountered and how they were resolved.
Demo Video
## Demo Video

[Watch Homework 02 - Grade Calculator](https://youtu.be/Z0CwHXBKFQI)