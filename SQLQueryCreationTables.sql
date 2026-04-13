DROP DATABASE IF EXISTS gestionnaire_employes_entreprises;
CREATE DATABASE IF NOT EXISTS gestionnaire_employes_entreprises;
USE gestionnaire_employes_entreprises;

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(145) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `contact_message`;
CREATE TABLE `contact_message` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Nom` varchar(45) DEFAULT NULL,
  `Email` varchar(45) DEFAULT NULL,
  `Message` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `entreprise_entreprise`;
CREATE TABLE `entreprise_entreprise` (
  `EntrepriseID` int NOT NULL AUTO_INCREMENT,
  `EntrepriseName` varchar(45) DEFAULT NULL,
  `EntrepriseNote` varchar(145) DEFAULT NULL,
  `DateInscrit` varchar(45) DEFAULT NULL,
  `DateMod` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`EntrepriseID`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;



DROP TABLE IF EXISTS `employee_employee`;
CREATE TABLE `employee_employee` (
  `EmployeeID` int NOT NULL AUTO_INCREMENT,
  `EntrepriseID` int DEFAULT NULL,
  `FirstName` varchar(45) DEFAULT NULL,
  `MiddleName` varchar(45) DEFAULT NULL,
  `LastName` varchar(45) DEFAULT NULL,
  `Gender` varchar(45) DEFAULT NULL,
  `EmailAddress` varchar(45) DEFAULT NULL,
  `Titre` varchar(45) DEFAULT NULL,
  `Department` varchar(45) DEFAULT NULL,
  `ModifiedDate` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`EmployeeID`),
  KEY `EntrepriseID_idx` (`EntrepriseID`),
  CONSTRAINT `EntrepriseID` FOREIGN KEY (`EntrepriseID`) REFERENCES `entreprise_entreprise` (`EntrepriseID`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;



DROP TABLE IF EXISTS `employee_phonenumbertype`;
CREATE TABLE `employee_phonenumbertype` (
  `PhoneNumberTypeID` int NOT NULL AUTO_INCREMENT,
  `PhoneNumberType` varchar(45) DEFAULT NULL,
  `ModifiedDate` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`PhoneNumberTypeID`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;


DROP TABLE IF EXISTS `employee_phonenumber`;
CREATE TABLE `employee_phonenumber` (
  `EmployeeID` int NOT NULL,
  `PhoneNumberID` int NOT NULL AUTO_INCREMENT,
  `PhoneNumberTypeID` int NOT NULL,
  `PhoneNumber` varchar(45) DEFAULT NULL,
  `ModifiedDate` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`PhoneNumberID`),
  KEY `EmployeeID_idx` (`EmployeeID`),
  KEY `PhoneNumberTypeID_idx` (`PhoneNumberTypeID`),
  CONSTRAINT `EmployeeID` FOREIGN KEY (`EmployeeID`) REFERENCES `employee_employee` (`EmployeeID`),
  CONSTRAINT `PhoneNumberTypeID` FOREIGN KEY (`PhoneNumberTypeID`) REFERENCES `employee_phonenumbertype` (`PhoneNumberTypeID`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;



DROP TABLE IF EXISTS `entreprise_addresstype`;
CREATE TABLE `entreprise_addresstype` (
  `AddressTypeID` int NOT NULL AUTO_INCREMENT,
  `AddressType` varchar(45) DEFAULT NULL,
  `ModifiedDate` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`AddressTypeID`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;


DROP TABLE IF EXISTS `entreprise_address`;
CREATE TABLE `entreprise_address` (
  `AddressID` int NOT NULL AUTO_INCREMENT,
  `EntrepriseID` int NOT NULL,
  `AddressTypeID` int NOT NULL,
  `AddressLine1` varchar(45) DEFAULT NULL,
  `AddressLine2` varchar(45) DEFAULT NULL,
  `City` varchar(45) DEFAULT NULL,
  `Province` varchar(45) DEFAULT NULL,
  `Country` varchar(45) DEFAULT NULL,
  `PostalCode` varchar(45) DEFAULT NULL,
  `WebSiteURL` varchar(255) DEFAULT NULL,
  `ModifiedDate` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`AddressID`),
  KEY `EntrepriseID_idx` (`EntrepriseID`),
  KEY `AddressTypeID_idx` (`AddressTypeID`),
  CONSTRAINT `AddressTypeID` FOREIGN KEY (`AddressTypeID`) REFERENCES `entreprise_addresstype` (`AddressTypeID`),
  CONSTRAINT `EntrepriseID_Address` FOREIGN KEY (`EntrepriseID`) REFERENCES `entreprise_entreprise` (`EntrepriseID`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;


-- Création d'une entreprise de test
INSERT INTO `entreprise_entreprise` (`EntrepriseName`, `EntrepriseNote`, `DateInscrit`, `DateMod`) VALUES 
('Tech Zolutions', 'Entreprise de développement web', '1999-04-12', '');

-- Création d'un employé de test lié à l'entreprise
INSERT INTO `employee_employee` (`EntrepriseID`, `FirstName`,`MiddleName`, `LastName`, `Gender`, `EmailAddress`, `Titre`, `Department`, `ModifiedDate`) VALUES 
(1, 'John', 'A.','Doe', 'Masculin', 'john.doe@techzolutions.com', 'Développeur', 'TI', '');


