-- Create database and tables
CREATE DATABASE IF NOT EXISTS restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant_db;

-- MenuItems
CREATE TABLE IF NOT EXISTS MenuItems (
  MenuID INT AUTO_INCREMENT PRIMARY KEY,
  Name VARCHAR(100) NOT NULL,
  Description TEXT,
  Price DECIMAL(10,2) NOT NULL DEFAULT 0,
  ImagePath VARCHAR(255)
);

-- Customers
CREATE TABLE IF NOT EXISTS Customers (
  CustomerID INT AUTO_INCREMENT PRIMARY KEY,
  Name VARCHAR(100) NOT NULL,
  PhoneNumber VARCHAR(30) NOT NULL,
  Email VARCHAR(120),
  Address VARCHAR(255)
);

-- Orders (single item per order per brief schema)
CREATE TABLE IF NOT EXISTS Orders (
  OrderID INT AUTO_INCREMENT PRIMARY KEY,
  CustomerID INT NOT NULL,
  MenuID INT NOT NULL,
  Quantity INT NOT NULL DEFAULT 1,
  OrderDate DATETIME NOT NULL,
  Status VARCHAR(20) NOT NULL DEFAULT 'Pending',
  FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID) ON DELETE CASCADE,
  FOREIGN KEY (MenuID) REFERENCES MenuItems(MenuID) ON DELETE CASCADE
);

-- Seed menu items
INSERT INTO MenuItems (Name, Description, Price, ImagePath) VALUES
('Margherita Pizza', 'Classic tomatoes, mozzarella, basil.', 299.00, '/assets/images/menu/margherita.jpg'),
('Veggie Burger', 'Grilled veggie patty with fresh toppings.', 249.00, '/assets/images/menu/veggie-burger.jpg'),
('Pasta Alfredo', 'Creamy Alfredo sauce with parmesan.', 279.00, '/assets/images/menu/alfredo.jpg'),
('Masala Dosa', 'Crispy dosa with spicy potato filling.', 189.00, '/assets/images/menu/dosa.jpg'),
('Paneer Tikka', 'Marinated paneer cubes grilled to perfection.', 259.00, '/assets/images/menu/paneer.jpg');
