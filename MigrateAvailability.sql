/*
 * Run this only if the Availability table was already created from the original
 * CreateAvailability.sql. It removes the eight-character prefix primary key,
 * changes the lecturer field to VARCHAR, and changes the engine to InnoDB.
 */
USE `samberen_TiCN`;

ALTER TABLE `Availability`
    ENGINE=InnoDB,
    DROP PRIMARY KEY,
    MODIFY `Lecturer` VARCHAR(150) NOT NULL,
    ADD PRIMARY KEY (`Lecturer`);
