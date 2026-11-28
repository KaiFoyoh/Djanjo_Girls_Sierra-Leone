Student Name: Emmanuel Kai Foyoh
Student ID: 905005293

WEB PROGRAMMING ASSIGNMENT 1 — PHP Authentication System and Dashboard

Requirements: PHP 8.0+ with PDO_SQLITE enabled. A web browser.

RUNNING LOCALLY
1. Extract the ZIP file.
2. Open a terminal in the django_girls_project folder.
3. Run: php -S localhost:8000
4. Open http://localhost:8000 in a browser.
5. Click Sign up, create an account, and view the dashboard.
6. Log out, then log back in to test authentication.

For XAMPP: place the project folder inside htdocs and open
http://localhost/django_girls_project/ . Enable pdo_sqlite in php.ini.

FILES
index.php = home page; signup.php = registration; login.php = authentication;
dashboard.php = protected personalized page; logout.php = secure session end;
config.php = database connection and helpers; header/footer = shared layout;
style.css = visual design; data/users.sqlite = automatically generated user database.

IMPORTANT
- The assignment refers to the Django Girls logo. The project currently uses a
  custom 'DG' typographic brand mark, NOT the official logo. Replace it with an
  approved Django Girls logo image if your instructor requires the exact logo.
- Replace the footer placeholders with your real first/last name, program,
  semester, student ID, and year before submission.
- The printed home-page screenshot must be captured from your own running site.
- The project was generated as source code; it has not been executed/tested
  against a PHP runtime here. Check it on your own computer.
- For deployment, keep the SQLite database outside the public web root.
