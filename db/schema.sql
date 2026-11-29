-- Sari-Sari Store Inventory and Sales Management System
-- Run this first, then sample_data.sql.

DROP DATABASE IF EXISTS sari_sari_store;
CREATE DATABASE sari_sari_store;
USE sari_sari_store;

CREATE TABLE supplier (
  supplierID      INT AUTO_INCREMENT PRIMARY KEY,
  supplierName    VARCHAR(100) NOT NULL,
  contactPerson   VARCHAR(100),
  contactNumber   VARCHAR(20),
  email           VARCHAR(100),
  address         VARCHAR(200),
  city            VARCHAR(60),
  supplierType    ENUM('Distributor','Wholesaler','Direct Supplier','Individual') NOT NULL,
  paymentTerms    VARCHAR(50),
  status          ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
  dateRegistered  DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE product (
  productID       INT AUTO_INCREMENT PRIMARY KEY,
  productName     VARCHAR(100) NOT NULL,
  brandName       VARCHAR(60),
  category        VARCHAR(50) NOT NULL,
  unitOfMeasure   VARCHAR(20) NOT NULL,
  unitPrice       DECIMAL(10,2) NOT NULL CHECK (unitPrice >= 0),
  unitCost        DECIMAL(10,2) NOT NULL CHECK (unitCost >= 0),
  initialStock    INT NOT NULL DEFAULT 0 CHECK (initialStock >= 0),
  stockQuantity   INT NOT NULL DEFAULT 0 CHECK (stockQuantity >= 0),
  reorderLevel    INT NOT NULL DEFAULT 0 CHECK (reorderLevel >= 0),
  supplierID      INT NOT NULL,
  status          ENUM('Active','Discontinued') NOT NULL DEFAULT 'Active',
  dateAdded       DATE NOT NULL,
  FOREIGN KEY (supplierID) REFERENCES supplier(supplierID)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE restock (
  restockID         INT AUTO_INCREMENT PRIMARY KEY,
  supplierID        INT NOT NULL,
  productID         INT NOT NULL,
  restockDate       DATE NOT NULL,
  quantityReceived  INT NOT NULL CHECK (quantityReceived > 0),
  unitCost          DECIMAL(10,2) NOT NULL CHECK (unitCost >= 0),
  totalCost         DECIMAL(12,2) NOT NULL CHECK (totalCost >= 0),
  invoiceNumber     VARCHAR(30),
  receivedBy        VARCHAR(100),
  paymentStatus     ENUM('Paid','Unpaid') NOT NULL DEFAULT 'Unpaid',
  FOREIGN KEY (supplierID) REFERENCES supplier(supplierID)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (productID) REFERENCES product(productID)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE salestransaction (
  transactionID      INT AUTO_INCREMENT PRIMARY KEY,
  transactionDate    DATE NOT NULL,
  transactionTime    TIME NOT NULL,
  customerName       VARCHAR(100) NOT NULL DEFAULT 'Walk-in',
  cashierName        VARCHAR(100) NOT NULL,
  paymentMethod      ENUM('Cash','GCash','Maya','Utang') NOT NULL,
  referenceNumber    VARCHAR(40),
  totalAmount        DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (totalAmount >= 0),
  amountPaid         DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (amountPaid >= 0),
  changeAmount       DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (changeAmount >= 0),
  transactionStatus  ENUM('Completed','Cancelled') NOT NULL DEFAULT 'Completed'
) ENGINE=InnoDB;

CREATE TABLE salesdetails (
  salesDetailID    INT AUTO_INCREMENT PRIMARY KEY,
  transactionID    INT NOT NULL,
  productID        INT NOT NULL,
  lineNumber       INT NOT NULL,
  quantitySold     INT NOT NULL CHECK (quantitySold > 0),
  unitPriceAtSale  DECIMAL(10,2) NOT NULL CHECK (unitPriceAtSale >= 0),
  unitCostAtSale   DECIMAL(10,2) NOT NULL CHECK (unitCostAtSale >= 0),
  itemDiscount     DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (itemDiscount >= 0),
  subtotal         DECIMAL(12,2) NOT NULL CHECK (subtotal >= 0),
  remarks          VARCHAR(200),
  UNIQUE (transactionID, lineNumber),
  FOREIGN KEY (transactionID) REFERENCES salestransaction(transactionID)
    ON UPDATE CASCADE ON DELETE CASCADE,
  FOREIGN KEY (productID) REFERENCES product(productID)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
