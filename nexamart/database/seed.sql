-- Seeding Categories
INSERT INTO categories (name, slug) VALUES
('Electronics', 'electronics'),
('Fashion', 'fashion'),
('Gaming', 'gaming'),
('Home & Living', 'home-living'),
('Beauty', 'beauty'),
('Accessories', 'accessories');

-- Seeding Products (Example for a few, the final SQL should have more)
-- Seeding Products
INSERT INTO products (id, category_id, name, description, price, sku, featured) VALUES
(1, 1, 'iPhone 15 Pro', 'Experience the power of titanium. A-17 Pro chip, stunning camera system.', 999.00, 'iph15p', 1),
(2, 1, 'MacBook Air M2', 'Thinner, lighter, faster. The ultimate portable powerhouse.', 1199.00, 'mba-m2', 1),
(3, 2, 'Classic Denim Jacket', 'Timeless style with a modern fit. Perfect for any season.', 89.00, 'den-jkt', 1),
(4, 3, 'PS5 Console', 'Play Has No Limits. Experience lightning-fast loading and deeper immersion.', 499.00, 'ps5-con', 1),
(5, 4, 'Ergonomic Desk Chair', 'Work in comfort with adjustable support and breathable mesh.', 199.00, 'erg-chr', 1),
(6, 6, 'Smart Watch Series 9', 'The most powerful watch yet. Advanced health features and faster Siri.', 399.00, 'sw-s9', 1);

-- Seeding Product Images (Using Unsplash source URLs to ensure they work)
INSERT INTO product_images (product_id, image_url) VALUES
(1, 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?q=80&w=400'),
(2, 'https://images.unsplash.com/photo-1517336714460-4c9889a1f4c3?q=80&w=400'),
(3, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?q=80&w=400'),
(4, 'https://images.unsplash.com/photo-1606813907291-d86ebb9974ae?q=80&w=400'),
(5, 'https://images.unsplash.com/photo-1505797149-43b0069ec26b?q=80&w=400'),
(6, 'https://images.unsplash.com/photo-1434493566996-dffb4553f072?q=80&w=400');

-- Seeding Variants
INSERT INTO product_variants (product_id, color, size, stock_quantity, sku) VALUES
(1, 'Natural Titanium', '256GB', 50, 'IPH15P-NT-256'),
(1, 'Blue Titanium', '256GB', 30, 'IPH15P-BT-256'),
(2, 'Midnight', '13-inch', 20, 'MBA-M2-MID'),
(3, 'White', 'Large', 100, 'DEN-JKT-W-L'),
(3, 'Blue', 'Large', 50, 'DEN-JKT-B-L');

-- Seeding Users
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@nexamart.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), -- password: password
('John Doe', 'user@nexamart.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

-- Seeding Reviews
INSERT INTO reviews (user_id, product_id, rating, comment, status) VALUES
(2, 1, 5, 'Amazing phone! The camera is incredible.', 'approved'),
(2, 2, 4, 'Very fast and light. Battery life is great.', 'approved');
