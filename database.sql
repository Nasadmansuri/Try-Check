CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    published_date DATE NULL
);

INSERT INTO books (title, author, price, published_date) VALUES
('Muna Madan', 'Laxmi Prasad Devkota', 250.00, '1936-01-01'),
('Seto Bagh', 'Diamond Shumsher', 450.00, '1973-01-01'),
('Palpasa Cafe', 'Narayan Wagle', 395.00, '2005-01-01'),
('Karnali Blues', 'Buddhi Sagar', 500.00, '2010-01-01'),
('Clean Code', 'Robert C. Martin', 1200.00, NULL);
