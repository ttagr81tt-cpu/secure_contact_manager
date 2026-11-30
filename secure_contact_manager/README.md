Secure Contact Manager



Project Description



Secure Contact Manager is a PHP and MySQL web application that allows an administrator to manage contacts securely.



Features



\* Admin login and logout.

\* Add new contacts.

\* View all contacts.

\* Edit contact information.

\* Delete contacts.

\* Input validation.

\* Password hashing.

\* Secure database queries using PDO prepared statements.

\* Output escaping using htmlspecialchars().



Technologies Used



\* PHP

\* MySQL

\* HTML

\* CSS

\* XAMPP

\* PDO



Installation



1\. Install and run XAMPP.

2\. Start Apache and MySQL.

3\. Create a database named secure\_contact\_manager.

4\. Import the provided SQL file using phpMyAdmin.

5\. Place the project folder inside htdocs.

6\. Open http://localhost/secure\_contact\_manager/



Admin Login



Username: admin



Password: Admin123!



Security Measures



\* Passwords are stored using password\_hash().

\* Passwords are checked using password\_verify().

\* PDO prepared statements help prevent SQL injection.

\* htmlspecialchars() helps prevent XSS.

\* Server-side validation checks user input.

\* Login sessions protect contact management pages.



AI Tool Usage



&#x20;was used for guidance, troubleshooting, and assistance during development

