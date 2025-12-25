CREATE TABLE `users` (
                         `user_id` VARCHAR(255) NOT NULL,
                         `username` VARCHAR(60) NOT NULL,
                         `email` VARCHAR(80) NOT NULL,
                         `password` VARCHAR(255) NOT NULL,
                         `banned` BOOLEAN NOT NULL DEFAULT FALSE,
                         PRIMARY KEY (`user_id`)
);

CREATE TABLE `roles` (
                         `role_id` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
                         `name` VARCHAR(80) NOT NULL,
                         PRIMARY KEY (`role_id`)
);

CREATE TABLE `user_roles` (
                              `user_id` VARCHAR(255) NOT NULL,
                              `role_id` TINYINT UNSIGNED NOT NULL,
                              PRIMARY KEY (`user_id`, `role_id`)
);

ALTER TABLE `user_roles`
    ADD CONSTRAINT fk_user_roles_user
        FOREIGN KEY (`user_id`)
            REFERENCES `users`(`user_id`)
            ON UPDATE NO ACTION
            ON DELETE CASCADE;

ALTER TABLE `user_roles`
    ADD CONSTRAINT fk_user_roles_role
        FOREIGN KEY (`role_id`)
            REFERENCES `roles`(`role_id`)
            ON UPDATE NO ACTION
            ON DELETE CASCADE;
