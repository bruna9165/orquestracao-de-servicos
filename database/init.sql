CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    status VARCHAR(50),
    prioridade VARCHAR(50),
    usuario_id INT,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

INSERT INTO usuarios (nome, email) VALUES 
('Ana Silva', 'ana@exemplo.com'),
('Carlos Souza', 'carlos@exemplo.com'),
('Beatriz Lima', 'beatriz@exemplo.com');

INSERT INTO tickets (titulo, descricao, status, prioridade, usuario_id) VALUES 
('Problema no login', 'O sistema acusa senha inválida toda vez.', 'Aberto', 'Alta', 1),
('Troca de monitor', 'Meu monitor está com a tela piscando.', 'Em Andamento', 'Média', 2),
('Acesso à VPN', 'Preciso de acesso à VPN para home office.', 'Fechado', 'Baixa', 3);