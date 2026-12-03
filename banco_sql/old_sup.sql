-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema mydb
-- -----------------------------------------------------
-- -----------------------------------------------------
-- Schema old_sup
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema old_sup
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `old_sup` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci ;
USE `old_sup` ;

-- -----------------------------------------------------
-- Table `old_sup`.`CARRINHO`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `old_sup`.`CARRINHO` (
  `CPF` VARCHAR(11) NULL DEFAULT NULL,
  `ID_PRODUTO` INT NULL DEFAULT NULL,
  `NOME` VARCHAR(100) NULL DEFAULT NULL,
  `PRECO` DECIMAL(10,2) NULL DEFAULT NULL,
  `IMAGEM` VARCHAR(255) NULL DEFAULT NULL,
  `QUANTIDADE` INT NOT NULL)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_0900_ai_ci;


-- -----------------------------------------------------
-- Table `old_sup`.`CLIENTE`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `old_sup`.`CLIENTE` (
  `NOME` VARCHAR(100) NOT NULL,
  `CPF` CHAR(11) NOT NULL,
  `LOGIN` VARCHAR(100) NULL DEFAULT NULL,
  `SENHA` CHAR(255) NULL DEFAULT NULL,
  `FOTO_PERFIL` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`CPF`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_0900_ai_ci;


-- -----------------------------------------------------
-- Table `old_sup`.`ENDERECO`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `old_sup`.`ENDERECO` (
  `ID_ENDERECO` INT NOT NULL AUTO_INCREMENT,
  `CPF` CHAR(11) NOT NULL,
  `BAIRRO` VARCHAR(50) NOT NULL,
  `CIDADE` VARCHAR(50) NOT NULL,
  `ESTADO` VARCHAR(50) NOT NULL,
  `CEP` CHAR(8) NOT NULL,
  `RUA` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`ID_ENDERECO`),
  INDEX `CPF` (`CPF` ASC) VISIBLE,
  CONSTRAINT `ENDERECO_ibfk_1`
    FOREIGN KEY (`CPF`)
    REFERENCES `old_sup`.`CLIENTE` (`CPF`))
ENGINE = InnoDB
AUTO_INCREMENT = 11
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_0900_ai_ci;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
