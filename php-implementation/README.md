

\# PHP Implementation — Milcah Chacha Portfolio



\## Overview



This folder contains the PHP source code demonstrating the

backend functionality of Milcah Chacha's portfolio website.



The implementation uses PHP and SQLite through PDO to

process and store contact enquiries.



\## Files



| File | Description |

|---|---|

| `contact-test.html` | HTML contact form used to submit enquiries |

| `submit.php` | Validates form submissions and stores enquiries |

| `config.example.php` | Example SQLite database connection configuration |

| `admin.php` | Administration dashboard for viewing enquiries |



\## Technologies Used



\- PHP

\- HTML5

\- SQLite

\- PDO (PHP Data Objects)

\- Prepared SQL statements



\## Main Features



1\. Accepts contact form submissions using HTTP POST.

2\. Validates required fields and email addresses.

3\. Enforces input length restrictions.

4\. Uses PDO prepared statements to insert enquiries.

5\. Logs database errors without exposing technical details

&#x20;  to website visitors.

6\. Provides an administration dashboard for viewing enquiries.



\## Database



The implementation uses an SQLite database containing an

`enquiry` table related to the portfolio profile.



The private database file is intentionally excluded from

this public source-code repository because it may contain

personal enquiry information.



\## Local Setup



1\. Install a PHP environment such as XAMPP.

2\. Enable the PDO SQLite extension.

3\. Copy `config.example.php` to `config.php`.

4\. Configure the database path in `config.php`.

5\. Place your own compatible SQLite database at the

&#x20;  configured location.

6\. Configure the administrator authentication securely

&#x20;  before using the dashboard.

7\. Run the project using a PHP-capable local server.



\## Security Notes



\- Do not publish `config.php`, passwords or private database files.

\- Use prepared statements for database operations.

\- Validate and sanitize submitted data.

\- Protect the administration dashboard with secure authentication.

\- Do not use demonstration credentials in production.



\## Deployment Note



GitHub Pages hosts static files and does not execute PHP.

The PHP backend must be deployed to a PHP-compatible hosting

environment to process actual contact form submissions.



\## Project



Student: Milcah Chacha  

Unit: ICS2216  

Assignment: Lab 2 — Portfolio Website and Database Implementation



