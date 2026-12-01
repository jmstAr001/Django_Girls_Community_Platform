<?php
function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    $opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false];
    try {
        $server = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, $opts);
        $server->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', DB_NAME) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, $opts);
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(60) NOT NULL, last_name VARCHAR(60) NOT NULL,
            email VARCHAR(190) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, role ENUM('member','admin') NOT NULL DEFAULT 'member',
            bio TEXT NULL, interests VARCHAR(500) NULL, profile_image VARCHAR(255) NULL, is_mentor TINYINT(1) NOT NULL DEFAULT 0, status ENUM('active','suspended') NOT NULL DEFAULT 'active',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, last_login DATETIME NULL, login_count INT UNSIGNED NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $tables = [
            "CREATE TABLE IF NOT EXISTS events (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160) NOT NULL, description TEXT NOT NULL, event_type VARCHAR(60) NOT NULL DEFAULT 'Workshop', starts_at DATETIME NOT NULL, venue VARCHAR(160) NOT NULL, capacity INT UNSIGNED NULL, is_published TINYINT(1) NOT NULL DEFAULT 1, created_by INT UNSIGNED NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS event_registrations (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, event_id INT UNSIGNED NOT NULL, user_id INT UNSIGNED NOT NULL, status ENUM('registered','attended','cancelled') NOT NULL DEFAULT 'registered', registered_at DATETIME DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY event_member(event_id,user_id), FOREIGN KEY(event_id) REFERENCES events(id) ON DELETE CASCADE, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS resources (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160) NOT NULL, description TEXT NOT NULL, category VARCHAR(80) NOT NULL DEFAULT 'Learning', url VARCHAR(500) NOT NULL, difficulty VARCHAR(30) NOT NULL DEFAULT 'Beginner', is_published TINYINT(1) NOT NULL DEFAULT 1, created_by INT UNSIGNED NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS resource_progress (user_id INT UNSIGNED NOT NULL, resource_id INT UNSIGNED NOT NULL, completed_at DATETIME DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(user_id,resource_id), FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY(resource_id) REFERENCES resources(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS discussions (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, title VARCHAR(180) NOT NULL, body TEXT NOT NULL, topic VARCHAR(80) NOT NULL DEFAULT 'General', created_at DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS replies (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, discussion_id INT UNSIGNED NOT NULL, user_id INT UNSIGNED NOT NULL, body TEXT NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(discussion_id) REFERENCES discussions(id) ON DELETE CASCADE, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            "CREATE TABLE IF NOT EXISTS mentorship_requests (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, mentee_id INT UNSIGNED NOT NULL, mentor_id INT UNSIGNED NULL, message TEXT NOT NULL, status ENUM('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending', created_at DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(mentee_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY(mentor_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        ];
        foreach ($tables as $sql) $pdo->exec($sql);
        $eventColumns=$pdo->query('SHOW COLUMNS FROM events')->fetchAll(PDO::FETCH_COLUMN);
        if(!in_array('is_published',$eventColumns,true))$pdo->exec('ALTER TABLE events ADD is_published TINYINT(1) NOT NULL DEFAULT 1');
        $resourceColumns=$pdo->query('SHOW COLUMNS FROM resources')->fetchAll(PDO::FETCH_COLUMN);
        if(!in_array('difficulty',$resourceColumns,true))$pdo->exec("ALTER TABLE resources ADD difficulty VARCHAR(30) NOT NULL DEFAULT 'Beginner'");
        if(!in_array('is_published',$resourceColumns,true))$pdo->exec('ALTER TABLE resources ADD is_published TINYINT(1) NOT NULL DEFAULT 1');
        $mentorshipStatus=$pdo->query("SHOW COLUMNS FROM mentorship_requests LIKE 'status'")->fetch();
        if($mentorshipStatus&&(strpos($mentorshipStatus['Type'],'open')!==false||strpos($mentorshipStatus['Type'],'accepted')!==false||strpos($mentorshipStatus['Type'],'closed')!==false)){
            $pdo->exec("ALTER TABLE mentorship_requests MODIFY status ENUM('open','accepted','closed','pending','approved','rejected','completed') NOT NULL DEFAULT 'pending'");
            $pdo->exec("UPDATE mentorship_requests SET status=CASE status WHEN 'open' THEN 'pending' WHEN 'accepted' THEN 'approved' WHEN 'closed' THEN 'completed' ELSE status END");
            $pdo->exec("ALTER TABLE mentorship_requests MODIFY status ENUM('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending'");
        }
        // Upgrade the Assignment 1 users table without losing existing accounts.
        $columns = $pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);
        foreach ([
            'role' => "ALTER TABLE users ADD role ENUM('member','admin') NOT NULL DEFAULT 'member'",
            'bio' => 'ALTER TABLE users ADD bio TEXT NULL',
            'interests' => 'ALTER TABLE users ADD interests VARCHAR(500) NULL',
            'profile_image' => 'ALTER TABLE users ADD profile_image VARCHAR(255) NULL',
            'is_mentor' => 'ALTER TABLE users ADD is_mentor TINYINT(1) NOT NULL DEFAULT 0',
            'status' => "ALTER TABLE users ADD status ENUM('active','suspended') NOT NULL DEFAULT 'active'",
        ] as $col => $sql) if (!in_array($col, $columns, true)) $pdo->exec($sql);
        if ((int)$pdo->query('SELECT COUNT(*) FROM resources')->fetchColumn() === 0) {
            $seed = $pdo->prepare('INSERT INTO resources(title,description,category,url) VALUES(?,?,?,?)');
            foreach ([
                ['Django Girls tutorial','A beginner-friendly, hands-on guide to building your first website with Python and Django.','Web development','https://tutorial.djangogirls.org/'],
                ['PHP manual','The official PHP language reference and practical documentation.','PHP','https://www.php.net/manual/en/'],
                ['MDN Web Docs','Guides and references for HTML, CSS and JavaScript on the web.','Web fundamentals','https://developer.mozilla.org/en-US/docs/Learn'],
                ['GitHub Skills','Interactive exercises for learning GitHub and collaborative software workflows.','Collaboration','https://skills.github.com/'],
                ['Python tutorial','The official Python tutorial for learning core language concepts.','Python','https://docs.python.org/3/tutorial/'],
                ['SQLBolt lessons','Short interactive lessons covering SQL queries and database basics.','Databases','https://sqlbolt.com/'],
            ] as $row) $seed->execute($row);
        }
        if ((int)$pdo->query('SELECT COUNT(*) FROM events')->fetchColumn() === 0) {
            $seed=$pdo->prepare('INSERT INTO events(title,description,event_type,starts_at,venue,capacity) VALUES(?,?,?,?,?,?)');
            foreach ([
                ['Build your first web page','A welcoming, hands-on introduction to HTML and CSS. Bring a laptop and a question.','Workshop',date('Y-m-d 10:00:00',strtotime('+14 days')),'Venue to be confirmed',24],
                ['Python project lab','Pair up with other learners to turn a small Python idea into a working project.','Training',date('Y-m-d 14:00:00',strtotime('+28 days')),'Online details to be confirmed',30],
                ['Community demo and peer mentoring','Share a work in progress, meet local developers and find a supportive next step.','Community meetup',date('Y-m-d 11:00:00',strtotime('+42 days')),'Venue to be confirmed',40],
            ] as $row) $seed->execute($row);
        }
    } catch (PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        http_response_code(500);
        exit('Database connection failed. Check config.php and make sure MySQL is running.');
    }
    return $pdo;
}
