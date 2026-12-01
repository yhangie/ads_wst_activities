1. Write missing-css.html
@'
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Missing Asset 404 Test</title>
  <link rel="stylesheet" href="missing.css">
</head>
<body>
  <h1>Missing CSS 404 Test</h1>
</body>
</html>
'@ | Out-File -FilePath C:\xampp2\htdocs\ads-wst\week11\L2\task2\lesson1\missing-css.html -Encoding UTF8

        *Verification: 
        Open http://localhost/ads-wst/week11/L2/task2/lesson1/missing-css.html

2. Trigger a 403 Forbidden response
New-Item -ItemType Directory -Force -Path C:\xampp2\htdocs\ads-wst\week11\L2\task2\lesson1\private-test
'Require all denied' | Out-File -FilePath C:\xampp2\htdocs\ads-wst\week11\L2\task2\lesson1\private-test\.htaccess -Encoding ASCII
'secret' | Out-File -FilePath C:\xampp2\htdocs\ads-wst\week11\L2\task2\lesson1\private-test\index.html -Encoding ASCII

        *Verification: Visiting http://localhost/ads-wst/week11/L2/task2/lesson1/private-test/ returns 403 in Chrome and DevTools.

3. Trigger a 500 Internal Server Error
New-Item -ItemType Directory -Force -Path C:\xampp2\htdocs\ads-wst\week11\L2\task2\lesson1\server-error-test
'InvalidCommandExample' | Out-File -FilePath C:\xampp2\htdocs\ads-wst\week11\L2\task2\lesson1\server-error-test\.htaccess -Encoding ASCII

        *Verification: Visiting http://localhost/ads-wst/week11/L2/task2/lesson1/server-error-test/

4. Inspect Apache logs and clean up
Get-Content C:\xampp2\apache\logs\error.log -Tail 15
Get-Content C:\xampp2\apache\logs\access.log -Tail 10
Remove-Item -Recurse -Force C:\xampp2\htdocs\ads-wst\week11\L2\task2\lesson1\server-error-test

    * verification -- C:\xampp2\htdocs\ads-wst> Get-Content C:\xampp2\apache\logs\error.log -Tail 15
>> Get-Content C:\xampp2\apache\logs\access.log -Tail 10
>> Remove-Item -Recurse -Force C:\xampp2\htdocs\ads-wst\week11\L2\task2\lesson1\server-error-test
[Tue Dec 01 02:40:37.008727 2026] [php:error] [pid 14796:tid 1928] [client ::1:50177] PHP Fatal error:  Uncaught Error: Failed opening required 'C:\\xampp2\\htdocs\\ads-wst\\week11-12/../db.php' (include_path='C:\\xampp2\\php\\PEAR') in C:\\xampp2\\htdocs\\ads-wst\\week11-12\\students.php:6\nStack trace:\n#0 {main}\n  thrown in C:\\xampp2\\htdocs\\ads-wst\\week11-12\\students.php on line 6
[Tue Dec 01 02:40:37.222575 2026] [php:warn] [pid 14796:tid 1928] [client ::1:50177] PHP Warning:  require_once(C:\\xampp2\\htdocs\\ads-wst\\week11-12/../db.php): Failed to open stream: No such file or directory in C:\\xampp2\\htdocs\\ads-wst\\week11-12\\students.php on line 6
[Tue Dec 01 02:40:37.223610 2026] [php:error] [pid 14796:tid 1928] [client ::1:50177] PHP Fatal error:  Uncaught Error: Failed opening required 'C:\\xampp2\\htdocs\\ads-wst\\week11-12/../db.php' (include_path='C:\\xampp2\\php\\PEAR') in C:\\xampp2\\htdocs\\ads-wst\\week11-12\\students.php:6\nStack trace:\n#0 {main}\n  thrown in C:\\xampp2\\htdocs\\ads-wst\\week11-12\\students.php on line 6
[Tue Dec 01 02:40:37.401444 2026] [php:warn] [pid 14796:tid 1928] [client ::1:50177] PHP Warning:  require_once(C:\\xampp2\\htdocs\\ads-wst\\week11-12/../db.php): Failed to open stream: No such file or directory in C:\\xampp2\\htdocs\\ads-wst\\week11-12\\students.php on line 6
[Tue Dec 01 02:40:37.401444 2026] [php:error] [pid 14796:tid 1928] [client ::1:50177] PHP Fatal error:  Uncaught Error: Failed opening required 'C:\\xampp2\\htdocs\\ads-wst\\week11-12/../db.php' (include_path='C:\\xampp2\\php\\PEAR') in C:\\xampp2\\htdocs\\ads-wst\\week11-12\\students.php:6\nStack trace:\n#0 {main}\n  thrown in C:\\xampp2\\htdocs\\ads-wst\\week11-12\\students.php on line 6
[Tue Dec 01 09:30:49.236724 2026] [php:error] [pid 14796:tid 1928] [client ::1:60963] PHP Fatal error:  Uncaught PDOException: SQLSTATE[42S22]: Column not found: 1054 Unknown column 'role' in 'field list' in C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php:7\nStack trace:\n#0 C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php(7): PDO->prepare('SELECT id, emai...')\n#1 C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php(23): findUserByEmail(Object(PDO), 'yang@gmail.com')\n#2 {main}\n  thrown in C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php on line 7, referer: http://localhost/ads-wst/week10/login.php
[Tue Dec 01 09:31:28.172216 2026] [php:error] [pid 14796:tid 1928] [client ::1:59398] PHP Fatal error:  Uncaught PDOException: SQLSTATE[42S22]: Column not found: 1054 Unknown column 'full_name' in 'field list' in C:\\xampp2\\htdocs\\ads-wst\\week10\\students.php:32\nStack trace:\n#0 C:\\xampp2\\htdocs\\ads-wst\\week10\\students.php(32): PDO->prepare('SELECT id, full...')\n#1 {main}\n  thrown in C:\\xampp2\\htdocs\\ads-wst\\week10\\students.php on line 32
[Tue Dec 01 09:34:08.081306 2026] [php:error] [pid 14796:tid 1928] [client ::1:49918] PHP Fatal error:  Uncaught PDOException: SQLSTATE[42S22]: Column not found: 1054 Unknown column 'role' in 'field list' in C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php:7\nStack trace:\n#0 C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php(7): PDO->prepare('SELECT id, emai...')\n#1 C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php(23): findUserByEmail(Object(PDO), 'yang@week10.tes...')\n#2 {main}\n  thrown in C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php on line 7, referer: http://localhost/ads-wst/week10/login.php
[Tue Dec 01 09:36:16.195758 2026] [php:error] [pid 14796:tid 1928] [client ::1:55634] PHP Fatal error:  Uncaught PDOException: SQLSTATE[42S22]: Column not found: 1054 Unknown column 'name' in 'field list' in C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php:9\nStack trace:\n#0 C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php(9): PDO->prepare('SELECT id, name...')\n#1 C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php(26): findUserByEmail(Object(PDO), 'yang@week10.tes...')\n#2 {main}\n  thrown in C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php on line 9, referer: http://localhost/ads-wst/week10/login.php
[Tue Dec 01 09:37:54.203551 2026] [php:error] [pid 14796:tid 1928] [client ::1:64141] PHP Parse error:  syntax error, unexpected token "else" in C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php on line 39, referer: http://localhost/ads-wst/week10/login.php
[Tue Dec 01 09:38:29.620811 2026] [php:error] [pid 14796:tid 1860] [client ::1:51590] PHP Parse error:  Unclosed '{' on line 28 in C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php on line 79, referer: http://localhost/ads-wst/week10/login.php
[Tue Dec 01 09:39:58.776796 2026] [php:error] [pid 14796:tid 1928] [client ::1:62477] PHP Parse error:  Unclosed '{' on line 28 in C:\\xampp2\\htdocs\\ads-wst\\week10\\login.php on line 76, referer: http://localhost/ads-wst/week10/login.php
[Tue Dec 01 10:53:21.652089 2026] [authz_core:error] [pid 14796:tid 1928] [client ::1:52766] AH01630: client denied by server configuration: C:/xampp2/htdocs/ads-wst/week11/L2/task2/lesson1/private-test/
[Tue Dec 01 10:54:19.036123 2026] [authz_core:error] [pid 14796:tid 1928] [client ::1:52505] AH01630: client denied by server configuration: C:/xampp2/htdocs/ads-wst/week11/L2/task2/lesson1/private-test/
[Tue Dec 01 10:54:43.325587 2026] [core:alert] [pid 14796:tid 1860] [client ::1:57204] C:/xampp2/htdocs/ads-wst/week11/L2/task2/lesson1/server-error-test/.htaccess: Invalid command 'InvalidCommandExample', perhaps misspelled or defined by a module not included in the server configuration
::1 - - [01/Dec/2026:10:54:06 +0800] "GET /.well-known/appspecific/com.chrome.devtools.json HTTP/1.1" 404 295 "-" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
::1 - - [01/Dec/2026:10:54:06 +0800] "GET /.well-known/appspecific/com.chrome.devtools.json HTTP/1.1" 404 295 "-" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
::1 - - [01/Dec/2026:10:54:08 +0800] "GET /ads-wst/week11/L2/task2/lesson1/missing-css.html HTTP/1.1" 200 217 "-" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
::1 - - [01/Dec/2026:10:54:08 +0800] "GET /ads-wst/week11/L2/task2/lesson1/missing.css HTTP/1.1" 404 295 "http://localhost/ads-wst/week11/L2/task2/lesson1/missing-css.html" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
::1 - - [01/Dec/2026:10:54:08 +0800] "GET /favicon.ico HTTP/1.1" 200 30894 "http://localhost/ads-wst/week11/L2/task2/lesson1/missing-css.html" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
::1 - - [01/Dec/2026:10:54:08 +0800] "GET /.well-known/appspecific/com.chrome.devtools.json HTTP/1.1" 404 295 "-" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
::1 - - [01/Dec/2026:10:54:19 +0800] "GET /ads-wst/week11/L2/task2/lesson1/private-test/ HTTP/1.1" 403 298 "-" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
::1 - - [01/Dec/2026:10:54:19 +0800] "GET /.well-known/appspecific/com.chrome.devtools.json HTTP/1.1" 404 295 "-" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
::1 - - [01/Dec/2026:10:54:43 +0800] "GET /ads-wst/week11/L2/task2/lesson1/server-error-test/ HTTP/1.1" 500 632 "-" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"
::1 - - [01/Dec/2026:10:54:43 +0800] "GET /.well-known/appspecific/com.chrome.devtools.json HTTP/1.1" 404 295 "-" "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36 Edg/157.0.0.0"