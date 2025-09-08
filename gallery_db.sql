-- `gallery_db`
CREATE DATABASE gallery_db;
USE gallery_db;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `filename` VARCHAR(255) NOT NULL,
  `user_id` INT NOT NULL,
  `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `comments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `image_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `text` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`image_id`) REFERENCES `images`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(57, 'user', '$2y$10$5iOHAQpEcvpBotlMSeO9Y.pwL9RRyHDyl.LIPIvLk9.FmuIATyY32', 'user@example.com', '2025-09-05 22:35:17');

INSERT INTO `images` (`id`, `filename`, `user_id`, `uploaded_at`) VALUES
(64, 'test-foto.jpg', 57, '2025-09-05 22:35:41');

INSERT INTO `comments` (`id`, `image_id`, `user_id`, `text`, `created_at`) VALUES
(226, 66, 57, 'Nice photo! I like it!', '2025-09-07 22:34:04');

COMMIT;

