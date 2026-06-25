CREATE DATABASE hospital_bd;

USE hospital_bd;

CREATE TABLE `medico` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(80) NOT NULL,
  `especialidade` VARCHAR(80) NOT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `paciente` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(80) NOT NULL,
  `tipo_sanguineo` VARCHAR(120) NULL,
  `data_nascimento` DATE NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `consulta`(
  `id` INT NOT NULL AUTO_INCREMENT,
  `id_medico` INT NOT NULL,
  `id_paciente` INT NOT NULL,
  `data_consulta` DATETIME NOT NULL,
  `observacoes` TEXT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_medico`) REFERENCES `medico`(`id`),
  FOREIGN KEY (`id_paciente`) REFERENCES `paciente`(`id`)
);