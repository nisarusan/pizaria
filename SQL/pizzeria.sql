
IF OBJECT_ID('User', 'U') IS NOT NULL
    DROP TABLE [User];

IF OBJECT_ID('ProductType', 'U') IS NOT NULL
    DROP TABLE ProductType;

IF OBJECT_ID('Ingredient', 'U') IS NOT NULL
    DROP TABLE Ingredient;

IF OBJECT_ID('Product', 'U') IS NOT NULL
    DROP TABLE Product;

IF OBJECT_ID('Product_Ingredient', 'U') IS NOT NULL
    DROP TABLE Product_Ingredient;

IF OBJECT_ID('Pizza_Order_Product', 'U') IS NOT NULL
    DROP TABLE Pizza_Order_Product;

IF OBJECT_ID('Pizza_Order', 'U') IS NOT NULL
    DROP TABLE Pizza_Order;


-- Tabel voor gebruikers
CREATE TABLE [User] (
  [username] NVARCHAR(255) PRIMARY KEY,
  [password] NVARCHAR(255) NOT NULL,
  [first_name] NVARCHAR(255) NOT NULL,
  [last_name] NVARCHAR(255) NOT NULL,
  [address] NVARCHAR(255),
  [role] NVARCHAR(50) NOT NULL
);

-- Tabel voor productsoorten
CREATE TABLE [ProductType] (
  [name] NVARCHAR(255) PRIMARY KEY
);

-- Tabel voor ingrediënten
CREATE TABLE [Ingredient] (
  [name] NVARCHAR(255) PRIMARY KEY
);

-- Tabel voor producten
CREATE TABLE [Product] (
  [name] NVARCHAR(255) PRIMARY KEY,
  [price] DECIMAL(10,2) NOT NULL,
  [type_id] NVARCHAR(255) NOT NULL
);

-- Koppeltabel: welk ingrediënt bij welk product hoort
CREATE TABLE [Product_Ingredient] (
  [product_name] NVARCHAR(255),
  [ingredient_name] NVARCHAR(255),
  PRIMARY KEY ([product_name], [ingredient_name])
);

CREATE TABLE [Pizza_Order] (
  [order_id] INT PRIMARY KEY IDENTITY(1, 1),
  [client_username] NVARCHAR(255),
  [client_name] NVARCHAR(255) NOT NULL,
  [personnel_username] NVARCHAR(255) NOT NULL,
  [datetime] DATETIME NOT NULL,
  [status] INT,
  [address] NVARCHAR(255)
)

-- Koppeltabel: welke producten in een bestelling zitten
CREATE TABLE [Pizza_Order_Product] (
  [order_id] INT,
  [product_name] NVARCHAR(255),
  [quantity] INT NOT NULL,
  PRIMARY KEY ([order_id], [product_name])
);

-- Koppelingen tussen de tabellen
ALTER TABLE [Product] ADD FOREIGN KEY ([type_id]) REFERENCES [ProductType] ([name]);
ALTER TABLE [Product_Ingredient] ADD FOREIGN KEY ([product_name]) REFERENCES [Product] ([name]);
ALTER TABLE [Product_Ingredient] ADD FOREIGN KEY ([ingredient_name]) REFERENCES [Ingredient] ([name]);
ALTER TABLE [Pizza_Order] ADD FOREIGN KEY ([client_username]) REFERENCES [User] ([username]);
ALTER TABLE [Pizza_Order] ADD FOREIGN KEY ([personnel_username]) REFERENCES [User] ([username]);
ALTER TABLE [Pizza_Order_Product] ADD FOREIGN KEY ([order_id]) REFERENCES [Pizza_Order] ([order_id]);
ALTER TABLE [Pizza_Order_Product] ADD FOREIGN KEY ([product_name]) REFERENCES [Product] ([name]);

-- De gebruikers (klanten en personeel)
INSERT INTO [User] (username, [password], first_name, last_name, [role]) VALUES
('jdoe', '$2y$12$g0quS4q7oDjGeDEOUNW43.d7EQ6va0zHtqJGzbQW9WpyqIrDNm0KG', 'John', 'Doe', 'Client'),
('mvermeer', '$2y$12$LlO4GqwG98c579qMYj0VSuocGxz4FyRGbUjC/hrApre/1Vp4R7UT6', 'Maria', 'Vermeer', 'Client'),
('fholwerda', '$2y$12$KV.KugUot4QB.8dYMOwxyuPpbY0/OdfOQmxpnUIhIPXk.v6QrUpMS', 'Fenna', 'Holwerda', 'Client'),
('alibaba', '$2y$12$ejh/CtjC.Uf3YQdOTSM9SuD2syByMNtWNxnXYgT4cSQ9.izT03BMK', 'Ali', 'Baba', 'Client'),
('rdeboer', '$2y$12$MQwvYRiuwyHuXkbtT.YA3u5S7IVVm.LhA/PhydUm3EJ988veJh53S', 'Rik', 'de Boer', 'Personnel'),
('sbakker', '$2y$12$5ARE4gmF.e2Kg3RuWQ93deX5SPj.MHSLm7.3CD/5ogFS4gtVMH78K', 'Sophie', 'Bakker', 'Personnel'),
('lheineken', '$2y$12$D5dTA/dQl1CcIVPAjJYgqOpbdXi5lqJbi7sQce1IxTLMJO3bE79FO', 'Lucas', 'Heineken', 'Personnel'),
('mvandam', '$2y$12$7gyA/VS4Xhv4vVUKf2YzW.8Std5AtMaKiVjYW2QYcyd2Q/6aOknUq', 'Mila', 'van Dam', 'Personnel');
-- De productsoorten
INSERT INTO ProductType ([name]) VALUES
('Pizza'),
('Maaltijd'),
('Specerij'),
('Voorgerecht'),
('Drank');

-- De ingrediënten
INSERT INTO Ingredient ([name]) VALUES
('Tomaat'),
('Kaas'),
('Pepperoni'),
('Champignon'),
('Ui'),
('Sla'),
('Spek'),
('Saus');

-- De producten met hun prijs
INSERT INTO Product ([name], price, type_id) VALUES
('Margherita Pizza', 9.99, 'Pizza'),
('Pepperoni Pizza', 11.99, 'Pizza'),
('Vegetarische Pizza', 10.99, 'Pizza'),
('Hawaiian Pizza', 12.99, 'Pizza'),
('Combinatiemaaltijd', 15.99, 'Maaltijd'),
('Knoflookbrood', 4.99, 'Voorgerecht'),
('Coca Cola', 2.49, 'Drank'),
('Sprite', 2.49, 'Drank');

-- Welke ingrediënten bij welk product horen
INSERT INTO Product_Ingredient (product_name, ingredient_name) VALUES
('Margherita Pizza', 'Tomaat'),
('Margherita Pizza', 'Kaas'),
('Pepperoni Pizza', 'Tomaat'),
('Pepperoni Pizza', 'Kaas'),
('Pepperoni Pizza', 'Pepperoni'),
('Vegetarische Pizza', 'Tomaat'),
('Vegetarische Pizza', 'Kaas'),
('Vegetarische Pizza', 'Champignon'),
('Vegetarische Pizza', 'Ui'),
('Hawaiian Pizza', 'Tomaat'),
('Hawaiian Pizza', 'Kaas'),
('Hawaiian Pizza', 'Pepperoni'),
('Hawaiian Pizza', 'Ui'),
('Hawaiian Pizza', 'Sla'),
('Hawaiian Pizza', 'Spek'),
('Hawaiian Pizza', 'Saus'),
('Combinatiemaaltijd', 'Tomaat'),
('Combinatiemaaltijd', 'Kaas'),
('Combinatiemaaltijd', 'Pepperoni'),
(

-- De bestellingen
INSERT INTO [Pizza_Order] (client_username, client_name, personnel_username, datetime, status, address) VALUES
('jdoe', 'John Doe', 'rdeboer', '2024-06-12 18:45:00', 1, 'Bakkerstraat 1, 6811EG, Arnhem'),
('mvermeer', 'Maria Vermeer', 'sbakker', '2024-06-12 19:00:00', 2, 'Jansplein 2, 6811GD, Arnhem'),
('fholwerda', 'Fenna Holwerda', 'lheineken', '2024-06-12 19:15:00', 3, 'Willemsplein 3, 6811KD, Arnhem'),
('alibaba', 'Ali Baba', 'mvandam', '2024-06-12 19:30:00', 1, 'Kerkstraat 4, 6811DW, Arnhem'),
(NULL, 'Pieter Post', 'rdeboer', '2024-06-12 19:45:00', 2, 'Rijnkade 5, 6811HA, Arnhem'),
(NULL, 'Anna Smits', 'sbakker', '2024-06-12 20:00:00', 4, 'Grote Markt 6, 6511KB, Nijmegen');


-- Welke producten in welke bestelling zitten
INSERT INTO Pizza_Order_Product (order_id, product_name, quantity) VALUES
(1, 'Margherita Pizza', 2),
(1, 'Coca Cola', 3),
(2, 'Pepperoni Pizza', 1),
(2, 'Sprite', 2),
(3, 'Vegetarische Pizza', 1),
(3, 'Hawaiian Pizza', 1),
(4, 'Combinatiemaaltijd', 2),
(4, 'Knoflookbrood', 1),
(5, 'Pepperoni Pizza', 1),
(6, 'Margherita Pizza', 3),
(6, 'Hawaiian Pizza', 2);


-- pak de oudste en de nieuwste besteldatum
declare @date_start datetime;
declare @date_end datetime;

select @date_start = MIN(datetime) from Pizza_Order;
select @date_end   = max(datetime) from Pizza_Order;

-- Bereken aan de hand van het verschil de middelste datum tussen start en eind
declare @diff int;
set @diff = DATEDIFF(minute, @date_start, @date_end);

declare @middle_date datetime;
set @middle_date = DATEADD(minute, @diff/2, @date_start);

-- Bereken verschil middelste datum met nu (huidig tijdstip)
set @diff = DATEDIFF(minute, @middle_date, GETDATE());

-- schuif alle besteltijden naar nu, zodat de data vers lijkt
update Pizza_Order set [datetime] = DATEADD(minute, @diff, datetime);

go