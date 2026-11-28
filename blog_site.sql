-- Lab 08: Creating a Basic MySQL Database with Different Data Types
-- Author: Dao Duy Kha (106390888)

CREATE DATABASE IF NOT EXISTS blog_site
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE blog_site;

CREATE TABLE IF NOT EXISTS users (
  user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS posts (
  post_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  title VARCHAR(100) NOT NULL,
  content TEXT NOT NULL,
  PRIMARY KEY (post_id),
  KEY idx_posts_user_id (user_id),
  CONSTRAINT fk_posts_user
    FOREIGN KEY (user_id)
    REFERENCES users (user_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (username, email, is_active) VALUES
  ('alex', 'alex@email.com', TRUE),
  ('mia', 'mia@email.com', FALSE);

INSERT INTO posts (user_id, title, content) VALUES
  (1, 'First Post', 'This is my first blog post.'),
  (2, 'Hello World', 'Mia is testing her first post.');
