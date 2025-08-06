CREATE TABLE IF NOT EXISTS categories (
                                          id SERIAL PRIMARY KEY,
                                          name TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
                                        id SERIAL PRIMARY KEY,
                                        name TEXT NOT NULL,
                                        category_id INTEGER REFERENCES categories(id)
    );

CREATE TABLE IF NOT EXISTS orders (
                                      id SERIAL PRIMARY KEY,
                                      product_id INTEGER REFERENCES products(id),
    purchased_at TIMESTAMP DEFAULT NOW()
    );

CREATE TABLE IF NOT EXISTS statistics (
                                          id SERIAL PRIMARY KEY,
                                          product_id INTEGER REFERENCES products(id),
    order_id INTEGER REFERENCES orders(id),
    info TEXT
    );

-- Наполнение тестовыми категориями и продуктами
INSERT INTO categories (name) VALUES ('Электроника'), ('Одежда'), ('Книги')
    ON CONFLICT DO NOTHING;

INSERT INTO products (name, category_id)
SELECT 'Продукт ' || g.i, ((RANDOM() * 3)::INTEGER % 3 + 1)
FROM generate_series(1, 10) AS g(i)
ON CONFLICT DO NOTHING;
