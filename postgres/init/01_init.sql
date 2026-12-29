CREATE TABLE employees (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name varchar(100) NOT NULL,
    position varchar(100) NOT NULL
);

INSERT INTO employees (name, position) VALUES
    ('Алексей Волков', 'devops-engineer'),
    ('Мария Соколова', 'backend-developer'),
    ('Иван Петров', 'qa-engineer');
