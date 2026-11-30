CREATE DATABASE IF NOT EXISTS `memevote`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `memevote`;


-- Membres. Le role donne le niveau de connexion :
--   electeur = vote, candidat = propose un meme (ne vote pas), admin = gere
CREATE TABLE `user` (
  `idMembre` INT          NOT NULL AUTO_INCREMENT,
  `login`    VARCHAR(50)  NOT NULL,
  `password` VARCHAR(255) NOT NULL,            -- hash de password_hash()
  `email`    VARCHAR(100) NOT NULL,
  `contact`  VARCHAR(20)  DEFAULT NULL,        -- facultatif
  `role`     ENUM('electeur','candidat','admin') NOT NULL DEFAULT 'electeur',
  PRIMARY KEY (`idMembre`),
  UNIQUE KEY `uq_user_login` (`login`),
  UNIQUE KEY `uq_user_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user` (`idMembre`, 
                    `login`, 
                    `password`, 
                    `email`, 
                    `contact`, 
                    `role`) 
    VALUES (NULL, 
          'tixnah', 
          '$2y$12$KFnCDhITP7zQxYIGA6DxXesFWBG.caFJTJBt4fVoWx8dEqVX5/gGq', -- mdp : tixnahTest
          'tixnah@email.com', 
          '0', 
          'admin'); 