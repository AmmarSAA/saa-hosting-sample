-- WordPress-style database export for SAA Hosting sample
-- Domain replacement: localhost → your-subdomain.ammarsaa.com

CREATE TABLE IF NOT EXISTS `wp_options` (
  `option_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `option_name` varchar(191) NOT NULL DEFAULT '',
  `option_value` longtext NOT NULL,
  `autoload` varchar(20) NOT NULL DEFAULT 'yes',
  PRIMARY KEY (`option_id`),
  UNIQUE KEY `option_name` (`option_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `wp_options` (`option_name`, `option_value`, `autoload`) VALUES
('siteurl', 'http://localhost', 'yes'),
('blogname', 'SAA Hosting Demo', 'yes'),
('blogdescription', 'Powered by SAA Hosting', 'yes'),
('home', 'http://localhost', 'yes'),
('admin_email', 'admin@ammarsaa.com', 'yes');

CREATE TABLE IF NOT EXISTS `wp_posts` (
  `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `post_title` text NOT NULL,
  `post_content` longtext NOT NULL,
  `post_status` varchar(20) NOT NULL DEFAULT 'publish',
  `post_type` varchar(20) NOT NULL DEFAULT 'post',
  `post_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `wp_posts` (`post_title`, `post_content`, `post_status`, `post_type`) VALUES
('Welcome to SAA Hosting', 'This site was deployed automatically using SAA Hosting one-click GitHub deployment.', 'publish', 'post'),
('Getting Started', 'Connect your GitHub account and deploy any repository to your free subdomain on ammarsaa.com.', 'publish', 'post');
