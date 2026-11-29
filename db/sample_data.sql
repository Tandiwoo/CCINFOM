-- Sample data: at least 10 records per table. Run after schema.sql.
USE sari_sari_store;

INSERT INTO supplier (supplierID, supplierName, contactPerson, contactNumber, email, address, city, supplierType, paymentTerms, status, dateRegistered) VALUES
  (1, 'Golden Harvest Trading', 'Rosario Dela Vega', '0917 555 0101', 'goldenharvest@example.com', '12 Aurora Blvd', 'Quezon City', 'Wholesaler', '7-day', 'Active', '2025-01-05'),
  (2, 'Metro Snacks Distribution', 'Carlo Mendoza', '0917 555 0102', 'metrosnacks@example.com', '45 Taft Avenue', 'Manila', 'Distributor', 'Cash on delivery', 'Active', '2025-01-05'),
  (3, 'Pasig Beverage Depot', 'Jenny Lim', '0918 555 0103', 'pasigbev@example.com', '8 Ortigas Ext', 'Pasig', 'Distributor', '15-day', 'Active', '2025-01-06'),
  (4, 'Marikina Canned Goods Co.', 'Pedro Santiago', '0918 555 0104', 'marikinacans@example.com', '27 Shoe Avenue', 'Marikina', 'Wholesaler', '15-day', 'Active', '2025-01-06'),
  (5, 'Aling Nena''s Condiments', 'Nena Ramirez', '0919 555 0105', 'nena.condiments@example.com', '3 Sampaguita St', 'Marikina', 'Individual', 'Cash on delivery', 'Active', '2025-01-08'),
  (6, 'Bahay Kalinga Household Supply', 'Mylene Cruz', '0919 555 0106', 'bahaykalinga@example.com', '90 Rizal Avenue', 'Caloocan', 'Wholesaler', '7-day', 'Active', '2025-01-08'),
  (7, 'Tindahan Care Products', 'Rico Fernandez', '0920 555 0107', 'tindahancare@example.com', '15 Kalayaan Ave', 'Quezon City', 'Direct Supplier', 'Cash on delivery', 'Active', '2025-01-10'),
  (8, 'Sunrise Grocery Wholesale', 'Teresa Uy', '0920 555 0108', 'sunrisegrocery@example.com', '61 Ayala Avenue', 'Makati', 'Wholesaler', '30-day', 'Active', '2025-02-01'),
  (9, 'BlueBay Foods Corp.', 'Henry Tan', '0921 555 0109', 'bluebay@example.com', '22 Roxas Blvd', 'Pasay', 'Distributor', '30-day', 'Active', '2025-02-15'),
  (10, 'Kabayan Supply Hub', 'Lando Bautista', '0921 555 0110', 'kabayanhub@example.com', '5 Boni Avenue', 'Mandaluyong', 'Individual', 'Cash on delivery', 'Inactive', '2025-03-01');

INSERT INTO product (productID, productName, brandName, category, unitOfMeasure, unitPrice, unitCost, initialStock, stockQuantity, reorderLevel, supplierID, status, dateAdded) VALUES
  (1, 'Pancit Canton Original', 'Lucky Me', 'Noodles', 'pack', '16.00', '13.00', 60, 156, 20, 1, 'Active', '2025-01-10'),
  (2, 'Instant Cup Noodles Beef', 'Nissin', 'Noodles', 'cup', '28.00', '23.00', 40, 67, 15, 1, 'Active', '2025-01-10'),
  (3, 'Chippy BBQ', 'Jack ''n Jill', 'Snacks', 'pack', '10.00', '7.50', 80, 191, 25, 2, 'Active', '2025-01-10'),
  (4, 'Piattos Cheese', 'Jack ''n Jill', 'Snacks', 'pack', '18.00', '14.00', 50, 85, 20, 2, 'Active', '2025-01-10'),
  (5, 'Coke Mismo 200ml', 'Coca-Cola', 'Beverages', 'bottle', '15.00', '11.50', 60, 146, 24, 3, 'Active', '2025-01-10'),
  (6, 'C2 Green Tea 230ml', 'Universal Robina', 'Beverages', 'bottle', '20.00', '16.00', 40, 72, 15, 3, 'Active', '2025-01-10'),
  (7, 'Sardines in Tomato Sauce 155g', '555', 'Canned Goods', 'can', '24.00', '19.50', 50, 81, 20, 4, 'Active', '2025-01-10'),
  (8, 'Corned Beef 150g', 'Argentina', 'Canned Goods', 'can', '38.00', '31.00', 30, 56, 12, 4, 'Active', '2025-01-10'),
  (9, 'Soy Sauce 200ml', 'Silver Swan', 'Condiments', 'bottle', '14.00', '10.50', 35, 62, 12, 5, 'Active', '2025-01-10'),
  (10, 'Shampoo Sachet', 'Palmolive', 'Toiletries', 'sachet', '8.00', '6.00', 100, 161, 40, 6, 'Active', '2025-01-10'),
  (11, 'Laundry Powder 66g', 'Surf', 'Household', 'sachet', '9.00', '7.00', 90, 141, 30, 6, 'Active', '2025-01-10'),
  (12, 'Bar Soap 90g', 'Safeguard', 'Toiletries', 'piece', '35.00', '28.00', 25, 45, 10, 7, 'Active', '2025-01-10'),
  (13, 'Brown Coffee Sachet', 'Kopiko', 'Beverages', 'sachet', '7.00', '5.50', 70, 70, 30, 8, 'Discontinued', '2025-01-10');

INSERT INTO restock (restockID, supplierID, productID, restockDate, quantityReceived, unitCost, totalCost, invoiceNumber, receivedBy, paymentStatus) VALUES
  (1, 1, 1, '2025-03-10', 50, '13.00', '650.00', 'INV-1001', 'Maria Santos', 'Paid'),
  (2, 2, 3, '2025-03-12', 60, '7.50', '450.00', 'INV-2001', 'Maria Santos', 'Paid'),
  (3, 3, 5, '2025-04-02', 48, '11.50', '552.00', 'INV-3001', 'Jose Reyes', 'Paid'),
  (4, 4, 7, '2025-05-15', 40, '19.50', '780.00', 'INV-4001', 'Jose Reyes', 'Paid'),
  (5, 6, 10, '2025-06-20', 80, '6.00', '480.00', 'INV-6001', 'Maria Santos', 'Paid'),
  (6, 2, 4, '2025-08-05', 40, '14.00', '560.00', 'INV-2002', 'Jose Reyes', 'Paid'),
  (7, 4, 8, '2025-09-18', 30, '31.00', '930.00', 'INV-4002', 'Maria Santos', 'Paid'),
  (8, 6, 11, '2025-11-03', 60, '7.00', '420.00', 'INV-6002', 'Jose Reyes', 'Paid'),
  (9, 1, 1, '2026-01-14', 60, '13.50', '810.00', 'INV-1002', 'Maria Santos', 'Paid'),
  (10, 3, 6, '2026-02-09', 36, '16.00', '576.00', 'INV-3002', 'Jose Reyes', 'Paid'),
  (11, 5, 9, '2026-03-25', 30, '10.50', '315.00', 'INV-5001', 'Maria Santos', 'Paid'),
  (12, 7, 12, '2026-05-12', 24, '28.00', '672.00', 'INV-7001', 'Jose Reyes', 'Unpaid'),
  (13, 2, 3, '2026-07-07', 60, '7.80', '468.00', 'INV-2003', 'Maria Santos', 'Paid'),
  (14, 3, 5, '2026-09-15', 48, '11.80', '566.40', 'INV-3003', 'Jose Reyes', 'Unpaid'),
  (15, 1, 2, '2026-10-06', 30, '23.00', '690.00', 'INV-1003', 'Maria Santos', 'Unpaid');

INSERT INTO salestransaction (transactionID, transactionDate, transactionTime, customerName, cashierName, paymentMethod, referenceNumber, totalAmount, amountPaid, changeAmount, transactionStatus) VALUES
  (1, '2025-02-14', '09:15:00', 'Walk-in', 'Ana Dela Cruz', 'Cash', NULL, '68.00', '68.00', '0.00', 'Completed'),
  (2, '2025-03-22', '14:40:00', 'Walk-in', 'Mark Villanueva', 'Cash', NULL, '148.00', '200.00', '52.00', 'Completed'),
  (3, '2025-04-18', '11:05:00', 'Mrs. Garcia', 'Ana Dela Cruz', 'GCash', 'GC20250418001', '90.00', '90.00', '0.00', 'Completed'),
  (4, '2025-06-30', '16:20:00', 'Walk-in', 'Liza Ramos', 'Cash', NULL, '94.00', '100.00', '6.00', 'Completed'),
  (5, '2025-08-12', '10:10:00', 'Mang Tonyo', 'Mark Villanueva', 'Utang', NULL, '188.00', '0.00', '0.00', 'Completed'),
  (6, '2025-10-09', '13:30:00', 'Walk-in', 'Liza Ramos', 'Maya', 'MY20251009044', '116.00', '116.00', '0.00', 'Completed'),
  (7, '2025-12-21', '18:45:00', 'Walk-in', 'Ana Dela Cruz', 'Cash', NULL, '204.00', '500.00', '296.00', 'Cancelled'),
  (8, '2026-01-30', '09:50:00', 'Walk-in', 'Mark Villanueva', 'Cash', NULL, '45.00', '50.00', '5.00', 'Completed'),
  (9, '2026-03-05', '15:25:00', 'Mrs. Garcia', 'Liza Ramos', 'GCash', 'GC20260305017', '148.00', '148.00', '0.00', 'Completed'),
  (10, '2026-04-17', '12:00:00', 'Walk-in', 'Ana Dela Cruz', 'Cash', NULL, '208.00', '300.00', '92.00', 'Completed'),
  (11, '2026-06-08', '17:10:00', 'Mang Tonyo', 'Mark Villanueva', 'Utang', NULL, '105.00', '0.00', '0.00', 'Completed'),
  (12, '2026-08-19', '10:35:00', 'Walk-in', 'Liza Ramos', 'Cash', NULL, '95.00', '100.00', '5.00', 'Cancelled'),
  (13, '2026-09-02', '08:55:00', 'Walk-in', 'Ana Dela Cruz', 'Maya', 'MY20260902101', '147.00', '147.00', '0.00', 'Completed'),
  (14, '2026-10-24', '19:05:00', 'Walk-in', 'Mark Villanueva', 'Cash', NULL, '138.00', '200.00', '62.00', 'Completed');

INSERT INTO salesdetails (salesDetailID, transactionID, productID, lineNumber, quantitySold, unitPriceAtSale, unitCostAtSale, itemDiscount, subtotal, remarks) VALUES
  (1, 1, 1, 1, 3, '16.00', '13.00', '0.00', '48.00', NULL),
  (2, 1, 3, 2, 2, '10.00', '7.50', '0.00', '20.00', NULL),
  (3, 2, 5, 1, 4, '15.00', '11.50', '0.00', '60.00', NULL),
  (4, 2, 7, 2, 2, '24.00', '19.50', '0.00', '48.00', NULL),
  (5, 2, 10, 3, 5, '8.00', '6.00', '0.00', '40.00', NULL),
  (6, 3, 8, 1, 2, '38.00', '31.00', '0.00', '76.00', NULL),
  (7, 3, 9, 2, 1, '14.00', '10.50', '0.00', '14.00', NULL),
  (8, 4, 4, 1, 3, '18.00', '14.00', '0.00', '54.00', NULL),
  (9, 4, 6, 2, 2, '20.00', '16.00', '0.00', '40.00', NULL),
  (10, 5, 1, 1, 5, '16.00', '13.00', '0.00', '80.00', NULL),
  (11, 5, 7, 2, 3, '24.00', '19.50', '0.00', '72.00', NULL),
  (12, 5, 11, 3, 4, '9.00', '7.00', '0.00', '36.00', NULL),
  (13, 6, 12, 1, 2, '35.00', '28.00', '0.00', '70.00', NULL),
  (14, 6, 10, 2, 6, '8.00', '6.00', '2.00', '46.00', NULL),
  (15, 7, 8, 1, 3, '38.00', '31.00', '0.00', '114.00', NULL),
  (16, 7, 5, 2, 6, '15.00', '11.50', '0.00', '90.00', NULL),
  (17, 8, 3, 1, 3, '10.00', '7.50', '0.00', '30.00', NULL),
  (18, 8, 5, 2, 1, '15.00', '11.50', '0.00', '15.00', NULL),
  (19, 9, 2, 1, 2, '28.00', '23.00', '0.00', '56.00', NULL),
  (20, 9, 1, 2, 4, '16.00', '13.00', '0.00', '64.00', NULL),
  (21, 9, 9, 3, 2, '14.00', '10.50', '0.00', '28.00', NULL),
  (22, 10, 7, 1, 4, '24.00', '19.50', '0.00', '96.00', NULL),
  (23, 10, 8, 2, 2, '38.00', '31.00', '0.00', '76.00', NULL),
  (24, 10, 4, 3, 2, '18.00', '14.00', '0.00', '36.00', NULL),
  (25, 11, 11, 1, 5, '9.00', '7.00', '0.00', '45.00', NULL),
  (26, 11, 10, 2, 8, '8.00', '6.00', '4.00', '60.00', NULL),
  (27, 12, 6, 1, 3, '20.00', '16.00', '0.00', '60.00', NULL),
  (28, 12, 12, 2, 1, '35.00', '28.00', '0.00', '35.00', NULL),
  (29, 13, 5, 1, 5, '15.00', '11.50', '0.00', '75.00', NULL),
  (30, 13, 3, 2, 4, '10.00', '7.50', '0.00', '40.00', NULL),
  (31, 13, 1, 3, 2, '16.00', '13.00', '0.00', '32.00', NULL),
  (32, 14, 6, 1, 2, '20.00', '16.00', '0.00', '40.00', NULL),
  (33, 14, 12, 2, 2, '35.00', '28.00', '0.00', '70.00', NULL),
  (34, 14, 2, 3, 1, '28.00', '23.00', '0.00', '28.00', NULL);

-- Check: stockQuantity should equal initialStock + restocked - sold (completed sales only). Every row should show OK.
-- SELECT p.productID, p.stockQuantity,
--   p.initialStock
--   + COALESCE((SELECT SUM(quantityReceived) FROM restock r WHERE r.productID = p.productID), 0)
--   - COALESCE((SELECT SUM(d.quantitySold) FROM salesdetails d JOIN salestransaction t ON t.transactionID = d.transactionID
--               WHERE d.productID = p.productID AND t.transactionStatus = 'Completed'), 0) AS computedStock
-- FROM product p;
