CREATE TABLE IF NOT EXISTS appcenter_apps(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,slug VARCHAR(140) NOT NULL UNIQUE,description TEXT NOT NULL,category ENUM('tools','productivity','media') NOT NULL DEFAULT 'tools',tag VARCHAR(60) NOT NULL DEFAULT 'APPLICATION',icon VARCHAR(12) NOT NULL DEFAULT '▦',url VARCHAR(500) NOT NULL DEFAULT '',status ENUM('active','coming_soon') NOT NULL DEFAULT 'coming_soon',sort_order INT NOT NULL DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO appcenter_apps(name,slug,description,category,tag,icon,url,status,sort_order) VALUES
('OSINT Toolkit','osint-toolkit','Practical utilities for responsible public-information research.','tools','RESEARCH','⌕','https://yusupindustries.page.gd/','active',1),
('App Center','app-center','Central hub for the Yusup Industries digital ecosystem.','productivity','WORKSPACE','▦','https://yusupindustries.page.gd/app-center/','active',2),
('Village Data','village-data','Resident data management with searchable records and controlled access.','productivity','DATA','⌂','','coming_soon',3),
('Music Player','music-player','A personal music listening experience with playlists and playback controls.','media','ENTERTAINMENT','♫','','coming_soon',4),
('Document Studio','document-studio','Create and organize documents with reusable templates and exports.','tools','UTILITY','▤','','coming_soon',5),
('Web Utilities','web-utilities','Lightweight helpers for everyday digital tasks.','tools','UTILITIES','⌘','','coming_soon',6);
