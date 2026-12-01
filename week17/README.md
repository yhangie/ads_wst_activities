# Debugging & Testing Week 17

* powershell

PS C:\xampp2\htdocs\ads-wst> git checkout -b task1-bisect-hunt
Switched to a new branch 'task1-bisect-hunt'
PS C:\xampp2\htdocs\ads-wst> git add .
>> git commit -m "Update page subtitle formatting"
warning: in the working copy of 'week13/lesson2/vendor/alpine-3.17.5.min.js', LF will be replaced by CRLF the next time Git touches it
warning: in the working copy of 'week13/lesson2/vendor/bootstrap-5.3.3.bundle.min.js', LF will be replaced by CRLF the next time Git touches it
warning: in the working copy of 'week13/lesson2/vendor/bootstrap-5.3.3.min.css', LF will be replaced by CRLF the next time Git touches it
warning: in the working copy of 'week16/lesson1/README.md', LF will be replaced by CRLF the next time Git touches it
Enumerating objects: 551, done.
Counting objects: 100% (551/551), done.
Delta compression using up to 16 threads
Compressing objects: 100% (499/499), done.
Writing objects: 100% (551/551), done.
Total 551 (delta 160), reused 0 (delta 0), pack-reused 0 (from 0)
Enumerating cruft objects: 2, done.
Traversing cruft objects: 3, done.
Counting objects: 100% (2/2), done.
Delta compression using up to 16 threads
Compressing objects: 100% (2/2), done.
Writing objects: 100% (2/2), done.
Total 2 (delta 0), reused 0 (delta 0), pack-reused 0 (from 0)
[task1-bisect-hunt a0de1cc] Update page subtitle formatting
 67 files changed, 3243 insertions(+), 4 deletions(-)
 create mode 100644 week13/README.md
 create mode 100644 week13/lesson1/assets/img/sample-800.jpg
 create mode 100644 week13/lesson1/assets/img/sample.jpg
 create mode 100644 week13/lesson1/assets/media/captions.vtt
 rename week4/t => week13/lesson1/assets/media/demo.webm (100%)
 create mode 100644 week13/lesson1/assets/media/meow.mp4
 create mode 100644 week13/lesson1/assets/media/poster.jpg
 create mode 100644 week13/lesson1/index.html
 create mode 100644 week13/lesson1/structure
 create mode 100644 week13/lesson2/README.md
 create mode 100644 week13/lesson2/assets/custom.css
 create mode 100644 week13/lesson2/db.php
 create mode 100644 week13/lesson2/index.php
 create mode 100644 week13/lesson2/vendor/alpine-3.17.5.min.js
 create mode 100644 week13/lesson2/vendor/bootstrap-5.3.3.bundle.min.js
 create mode 100644 week13/lesson2/vendor/bootstrap-5.3.3.min.css
 create mode 100644 week14/README.md
 create mode 100644 week14/lesson1/index.html
 create mode 100644 week14/lesson1/script.js
 create mode 100644 week14/lesson1/style.css
 create mode 100644 week14/lesson2/constrained_students.php
 create mode 100644 week14/lesson2/task2-fixed.php
 create mode 100644 week14/lesson2/task3_hallucination.php
 create mode 100644 week14/lesson2/vague_students.php
 create mode 100644 week14/structure
 create mode 100644 week15-16/README.md
 create mode 100644 week15-16/dashboard.php
 create mode 100644 week15-16/db.php
 create mode 100644 week15-16/login.php
 create mode 100644 week15-16/logout.php
 create mode 100644 week15-16/security_db.sql
 create mode 100644 week15-16/signup.php
 create mode 100644 week15-16/structure
 create mode 100644 week15-16/task1_xss.php
 create mode 100644 week15/README.md
 create mode 100644 week15/lesson1/README.md
 create mode 100644 week15/lesson1/assets/style.css
 create mode 100644 week15/lesson1/create.php
 create mode 100644 week15/lesson1/includes/db.php
 create mode 100644 week15/lesson1/search_safe.php
 create mode 100644 week15/lesson1/search_vuln.php
 create mode 100644 week15/lesson1/upload.php
 create mode 100644 week15/lesson2/README.md
 create mode 100644 week15/lesson2/assets/app.js
 rename week4/test => week15/lesson2/assets/style.css (100%)
 create mode 100644 week15/lesson2/comments_safe.php
 create mode 100644 week15/lesson2/comments_vuln.php
 create mode 100644 week15/lesson2/destinations.php
 create mode 100644 week15/lesson2/includes/csp.php
 create mode 100644 week16/README.md
 create mode 100644 week16/lesson1/README.md
 create mode 100644 week16/lesson1/dashboard.php
 create mode 100644 week16/lesson1/db.php
 create mode 100644 week16/lesson1/login.php
 create mode 100644 week16/lesson1/logout.php
 create mode 100644 week16/lesson1/register.php
 create mode 100644 week16/lesson1/session_init.php
 create mode 100644 week16/lesson1/view_note.php
 create mode 100644 week16/lesson2/.gitignore
 create mode 100644 week16/lesson2/README.md
 create mode 100644 week16/lesson2/a
 create mode 100644 week16/lesson2/attacker/attacker.html
 create mode 100644 week16/lesson2/public/headers.php
 create mode 100644 week16/lesson2/public/index.php
 create mode 100644 week16/lesson2/public/style.css
PS C:\xampp2\htdocs\ads-wst> git add .
>> git commit -m "Refine query filter condition"
On branch task1-bisect-hunt
nothing to commit, working tree clean
PS C:\xampp2\htdocs\ads-wst> git add .
>> git commit -m "Adjust footer spacing"
On branch task1-bisect-hunt
nothing to commit, working tree clean
PS C:\xampp2\htdocs\ads-wst> git bisect start
>> git bisect bad HEAD
>> git bisect good 925a5f9
status: waiting for both 'good' and 'bad' commits
status: waiting for 'good' commit(s), 'bad' commit known
a0de1cc971a0a70e63a48834528dd963a593e6ab is the first 'bad' commit
commit a0de1cc971a0a70e63a48834528dd963a593e6ab (HEAD -> task1-bisect-hunt)
Author: Gemmary Lapaz Velarde <yhangieelv@gmail.com>
Date:   Wed Dec 2 01:17:59 2026 +0800

    Update page subtitle formatting

 README.md                                          |  11 +-
 week13/README.md                                   |  49 +++++
 week13/lesson1/assets/img/sample-800.jpg           | Bin 0 -> 241617 bytes
 week13/lesson1/assets/img/sample.jpg               | Bin 0 -> 241617 bytes
 week13/lesson1/assets/media/captions.vtt           |  13 ++
 week4/t => week13/lesson1/assets/media/demo.webm   |   0
 week13/lesson1/assets/media/meow.mp4               | Bin 0 -> 626546 bytes
 week13/lesson1/assets/media/poster.jpg             | Bin 0 -> 241617 bytes
 week13/lesson1/index.html                          |  93 +++++++++
 week13/lesson1/structure                           |  17 ++
 week13/lesson2/README.md                           |  14 ++
 week13/lesson2/assets/custom.css                   |  27 +++
 week13/lesson2/db.php                              |  22 ++
 week13/lesson2/index.php                           | 177 ++++++++++++++++
 week13/lesson2/vendor/alpine-3.17.5.min.js         |  21 ++
 .../lesson2/vendor/bootstrap-5.3.3.bundle.min.js   |   7 +
 week13/lesson2/vendor/bootstrap-5.3.3.min.css      |   6 +
 week14/README.md                                   |  54 +++++
 week14/lesson1/index.html                          | 114 ++++++++++
 week14/lesson1/script.js                           | 156 ++++++++++++++
 week14/lesson1/style.css                           | 172 ++++++++++++++++
 week14/lesson2/constrained_students.php            |  34 +++
 week14/lesson2/task2-fixed.php                     | 171 +++++++++++++++
 week14/lesson2/task3_hallucination.php             | 229 +++++++++++++++++++++
 week14/lesson2/vague_students.php                  |  37 ++++
 week14/structure                                   |  14 ++
 week15-16/README.md                                |  28 +++
 week15-16/dashboard.php                            |  88 ++++++++
 week15-16/db.php                                   |  29 +++
 week15-16/login.php                                |  62 ++++++
 week15-16/logout.php                               |  13 ++
 week15-16/security_db.sql                          |  19 ++
 week15-16/signup.php                               |  94 +++++++++
 week15-16/structure                                |   8 +
 week15-16/task1_xss.php                            |  42 ++++
 week15/README.md                                   |   3 +
 week15/lesson1/README.md                           |  50 +++++
 week15/lesson1/assets/style.css                    | 187 +++++++++++++++++
 week15/lesson1/create.php                          | 104 ++++++++++
 week15/lesson1/includes/db.php                     |  19 ++
 week15/lesson1/search_safe.php                     |  15 ++
 week15/lesson1/search_vuln.php                     |  60 ++++++
 week15/lesson1/upload.php                          |  77 +++++++
 week15/lesson2/README.md                           |  97 +++++++++
 week15/lesson2/assets/app.js                       |   7 +
 week4/test => week15/lesson2/assets/style.css      |   0
 week15/lesson2/comments_safe.php                   |  59 ++++++
 week15/lesson2/comments_vuln.php                   |  54 +++++
 week15/lesson2/destinations.php                    |  54 +++++
 week15/lesson2/includes/csp.php                    |  12 ++
 week16/README.md                                   |  33 +++
 week16/lesson1/README.md                           | 117 +++++++++++
 week16/lesson1/dashboard.php                       |  68 ++++++
 week16/lesson1/db.php                              |  19 ++
 week16/lesson1/login.php                           |  67 ++++++
 week16/lesson1/logout.php                          |  22 ++
 week16/lesson1/register.php                        |  48 +++++
 week16/lesson1/session_init.php                    |  11 +
 week16/lesson1/view_note.php                       |  45 ++++
 week16/lesson2/.gitignore                          |   1 +
 week16/lesson2/README.md                           |  19 ++
 week16/lesson2/a                                   |  10 +
 week16/lesson2/attacker/attacker.html              |  16 ++
 week16/lesson2/public/headers.php                  |   6 +
 week16/lesson2/public/index.php                    | 122 +++++++++++
 week16/lesson2/public/style.css                    |  16 ++
 week9/queries.sql                                  |   8 +-
 67 files changed, 3243 insertions(+), 4 deletions(-)
 create mode 100644 week13/README.md
 create mode 100644 week13/lesson1/assets/img/sample-800.jpg
 create mode 100644 week13/lesson1/assets/img/sample.jpg
 create mode 100644 week13/lesson1/assets/media/captions.vtt
 rename week4/t => week13/lesson1/assets/media/demo.webm (100%)
 create mode 100644 week13/lesson1/assets/media/meow.mp4
 create mode 100644 week13/lesson1/assets/media/poster.jpg
 create mode 100644 week13/lesson1/index.html
 create mode 100644 week13/lesson1/structure
 create mode 100644 week13/lesson2/README.md
 create mode 100644 week13/lesson2/assets/custom.css
 create mode 100644 week13/lesson2/db.php
 create mode 100644 week13/lesson2/index.php
 create mode 100644 week13/lesson2/vendor/alpine-3.17.5.min.js
 create mode 100644 week13/lesson2/vendor/bootstrap-5.3.3.bundle.min.js
 create mode 100644 week13/lesson2/vendor/bootstrap-5.3.3.min.css
 create mode 100644 week14/README.md
 create mode 100644 week14/lesson1/index.html
 create mode 100644 week14/lesson1/script.js
 create mode 100644 week14/lesson1/style.css
 create mode 100644 week14/lesson2/constrained_students.php
 create mode 100644 week14/lesson2/task2-fixed.php
 create mode 100644 week14/lesson2/task3_hallucination.php
 create mode 100644 week14/lesson2/vague_students.php
 create mode 100644 week14/structure
 create mode 100644 week15-16/README.md
 create mode 100644 week15-16/dashboard.php
 create mode 100644 week15-16/db.php
 create mode 100644 week15-16/login.php
 create mode 100644 week15-16/logout.php
 create mode 100644 week15-16/security_db.sql
 create mode 100644 week15-16/signup.php
 create mode 100644 week15-16/structure
 create mode 100644 week15-16/task1_xss.php
 create mode 100644 week15/README.md
 create mode 100644 week15/lesson1/README.md
 create mode 100644 week15/lesson1/assets/style.css
 create mode 100644 week15/lesson1/create.php
 create mode 100644 week15/lesson1/includes/db.php
 create mode 100644 week15/lesson1/search_safe.php
 create mode 100644 week15/lesson1/search_vuln.php
 create mode 100644 week15/lesson1/upload.php
 create mode 100644 week15/lesson2/README.md
 create mode 100644 week15/lesson2/assets/app.js
 rename week4/test => week15/lesson2/assets/style.css (100%)
 create mode 100644 week15/lesson2/comments_safe.php
 create mode 100644 week15/lesson2/comments_vuln.php
 create mode 100644 week15/lesson2/destinations.php
 create mode 100644 week15/lesson2/includes/csp.php
 create mode 100644 week16/README.md
 create mode 100644 week16/lesson1/README.md
 create mode 100644 week16/lesson1/dashboard.php
 create mode 100644 week16/lesson1/db.php
 create mode 100644 week16/lesson1/login.php
 create mode 100644 week16/lesson1/logout.php
 create mode 100644 week16/lesson1/register.php
 create mode 100644 week16/lesson1/session_init.php
 create mode 100644 week16/lesson1/view_note.php
 create mode 100644 week16/lesson2/.gitignore
 create mode 100644 week16/lesson2/README.md
 create mode 100644 week16/lesson2/a
 create mode 100644 week16/lesson2/attacker/attacker.html
 create mode 100644 week16/lesson2/public/headers.php
 create mode 100644 week16/lesson2/public/index.php
 create mode 100644 week16/lesson2/public/style.css
PS C:\xampp2\htdocs\ads-wst> # Run this if the bug IS present:
>> git bisect bad
>> 
>> # Run this if the app works fine:
>> git bisect good
a0de1cc971a0a70e63a48834528dd963a593e6ab is the first 'bad' commit
commit a0de1cc971a0a70e63a48834528dd963a593e6ab (HEAD -> task1-bisect-hunt)
Author: Gemmary Lapaz Velarde <yhangieelv@gmail.com>
Date:   Wed Dec 2 01:17:59 2026 +0800

    Update page subtitle formatting

 README.md                                          |  11 +-
 week13/README.md                                   |  49 +++++
 week13/lesson1/assets/img/sample-800.jpg           | Bin 0 -> 241617 bytes
 week13/lesson1/assets/img/sample.jpg               | Bin 0 -> 241617 bytes
 week13/lesson1/assets/media/captions.vtt           |  13 ++
 week4/t => week13/lesson1/assets/media/demo.webm   |   0
 week13/lesson1/assets/media/meow.mp4               | Bin 0 -> 626546 bytes
 week13/lesson1/assets/media/poster.jpg             | Bin 0 -> 241617 bytes
 week13/lesson1/index.html                          |  93 +++++++++
 week13/lesson1/structure                           |  17 ++
 week13/lesson2/README.md                           |  14 ++
 week13/lesson2/assets/custom.css                   |  27 +++
 week13/lesson2/db.php                              |  22 ++
 week13/lesson2/index.php                           | 177 ++++++++++++++++
 week13/lesson2/vendor/alpine-3.17.5.min.js         |  21 ++
 .../lesson2/vendor/bootstrap-5.3.3.bundle.min.js   |   7 +
 week13/lesson2/vendor/bootstrap-5.3.3.min.css      |   6 +
 week14/README.md                                   |  54 +++++
 week14/lesson1/index.html                          | 114 ++++++++++
 week14/lesson1/script.js                           | 156 ++++++++++++++
 week14/lesson1/style.css                           | 172 ++++++++++++++++
 week14/lesson2/constrained_students.php            |  34 +++
 week14/lesson2/task2-fixed.php                     | 171 +++++++++++++++
 week14/lesson2/task3_hallucination.php             | 229 +++++++++++++++++++++
 week14/lesson2/vague_students.php                  |  37 ++++
 week14/structure                                   |  14 ++
 week15-16/README.md                                |  28 +++
 week15-16/dashboard.php                            |  88 ++++++++
 week15-16/db.php                                   |  29 +++
 week15-16/login.php                                |  62 ++++++
 week15-16/logout.php                               |  13 ++
 week15-16/security_db.sql                          |  19 ++
 week15-16/signup.php                               |  94 +++++++++
 week15-16/structure                                |   8 +
 week15-16/task1_xss.php                            |  42 ++++
 week15/README.md                                   |   3 +
 week15/lesson1/README.md                           |  50 +++++
 week15/lesson1/assets/style.css                    | 187 +++++++++++++++++
 week15/lesson1/create.php                          | 104 ++++++++++
 week15/lesson1/includes/db.php                     |  19 ++
 week15/lesson1/search_safe.php                     |  15 ++
 week15/lesson1/search_vuln.php                     |  60 ++++++
 week15/lesson1/upload.php                          |  77 +++++++
 week15/lesson2/README.md                           |  97 +++++++++
 week15/lesson2/assets/app.js                       |   7 +
 week4/test => week15/lesson2/assets/style.css      |   0
 week15/lesson2/comments_safe.php                   |  59 ++++++
 week15/lesson2/comments_vuln.php                   |  54 +++++
 week15/lesson2/destinations.php                    |  54 +++++
 week15/lesson2/includes/csp.php                    |  12 ++
 week16/README.md                                   |  33 +++
 week16/lesson1/README.md                           | 117 +++++++++++
 week16/lesson1/dashboard.php                       |  68 ++++++
 week16/lesson1/db.php                              |  19 ++
 week16/lesson1/login.php                           |  67 ++++++
 week16/lesson1/logout.php                          |  22 ++
 week16/lesson1/register.php                        |  48 +++++
 week16/lesson1/session_init.php                    |  11 +
 week16/lesson1/view_note.php                       |  45 ++++
 week16/lesson2/.gitignore                          |   1 +
 week16/lesson2/README.md                           |  19 ++
 week16/lesson2/a                                   |  10 +
 week16/lesson2/attacker/attacker.html              |  16 ++
 week16/lesson2/public/headers.php                  |   6 +
 week16/lesson2/public/index.php                    | 122 +++++++++++
 week16/lesson2/public/style.css                    |  16 ++
 week9/queries.sql                                  |   8 +-
 67 files changed, 3243 insertions(+), 4 deletions(-)
 create mode 100644 week13/README.md
 create mode 100644 week13/lesson1/assets/img/sample-800.jpg
 create mode 100644 week13/lesson1/assets/img/sample.jpg
 create mode 100644 week13/lesson1/assets/media/captions.vtt
 rename week4/t => week13/lesson1/assets/media/demo.webm (100%)
 create mode 100644 week13/lesson1/assets/media/meow.mp4
 create mode 100644 week13/lesson1/assets/media/poster.jpg
 create mode 100644 week13/lesson1/index.html
 create mode 100644 week13/lesson1/structure
 create mode 100644 week13/lesson2/README.md
 create mode 100644 week13/lesson2/assets/custom.css
 create mode 100644 week13/lesson2/db.php
 create mode 100644 week13/lesson2/index.php
 create mode 100644 week13/lesson2/vendor/alpine-3.17.5.min.js
 create mode 100644 week13/lesson2/vendor/bootstrap-5.3.3.bundle.min.js
 create mode 100644 week13/lesson2/vendor/bootstrap-5.3.3.min.css
 create mode 100644 week14/README.md
 create mode 100644 week14/lesson1/index.html
 create mode 100644 week14/lesson1/script.js
 create mode 100644 week14/lesson1/style.css
 create mode 100644 week14/lesson2/constrained_students.php
 create mode 100644 week14/lesson2/task2-fixed.php
 create mode 100644 week14/lesson2/task3_hallucination.php
 create mode 100644 week14/lesson2/vague_students.php
 create mode 100644 week14/structure
 create mode 100644 week15-16/README.md
 create mode 100644 week15-16/dashboard.php
 create mode 100644 week15-16/db.php
 create mode 100644 week15-16/login.php
 create mode 100644 week15-16/logout.php
 create mode 100644 week15-16/security_db.sql
 create mode 100644 week15-16/signup.php
 create mode 100644 week15-16/structure
 create mode 100644 week15-16/task1_xss.php
 create mode 100644 week15/README.md
 create mode 100644 week15/lesson1/README.md
 create mode 100644 week15/lesson1/assets/style.css
 create mode 100644 week15/lesson1/create.php
 create mode 100644 week15/lesson1/includes/db.php
 create mode 100644 week15/lesson1/search_safe.php
 create mode 100644 week15/lesson1/search_vuln.php
 create mode 100644 week15/lesson1/upload.php
 create mode 100644 week15/lesson2/README.md
 create mode 100644 week15/lesson2/assets/app.js
 rename week4/test => week15/lesson2/assets/style.css (100%)
 create mode 100644 week15/lesson2/comments_safe.php
 create mode 100644 week15/lesson2/comments_vuln.php
 create mode 100644 week15/lesson2/destinations.php
 create mode 100644 week15/lesson2/includes/csp.php
 create mode 100644 week16/README.md
 create mode 100644 week16/lesson1/README.md
 create mode 100644 week16/lesson1/dashboard.php
 create mode 100644 week16/lesson1/db.php
 create mode 100644 week16/lesson1/login.php
 create mode 100644 week16/lesson1/logout.php
 create mode 100644 week16/lesson1/register.php
 create mode 100644 week16/lesson1/session_init.php
 create mode 100644 week16/lesson1/view_note.php
 create mode 100644 week16/lesson2/.gitignore
 create mode 100644 week16/lesson2/README.md
 create mode 100644 week16/lesson2/a
 create mode 100644 week16/lesson2/attacker/attacker.html
 create mode 100644 week16/lesson2/public/headers.php
 create mode 100644 week16/lesson2/public/index.php
 create mode 100644 week16/lesson2/public/style.css
a0de1cc971a0a70e63a48834528dd963a593e6ab was both 'good' and 'bad'
PS C:\xampp2\htdocs\ads-wst> git bisect reset
>> git checkout main
Already on 'task1-bisect-hunt'
Switched to branch 'main'
Your branch is up to date with 'origin/main'.