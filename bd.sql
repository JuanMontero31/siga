CREATE TABLE Usuarios (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100),
    correo VARCHAR(100) UNIQUE,
    contraseña VARCHAR(255),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Dispositivos (
    id_dispositivo INT PRIMARY KEY AUTO_INCREMENT,
    id_usuario INT,
    nombre_dispositivo VARCHAR(100),
    fecha_activacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario)
);

CREATE TABLE Lecturas_Flujo (
    id_lectura INT PRIMARY KEY AUTO_INCREMENT,
    id_dispositivo INT,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    litros DECIMAL(10, 2),
    FOREIGN KEY (id_dispositivo) REFERENCES Dispositivos(id_dispositivo)
);

CREATE TABLE Consumo (
    id_consumo INT PRIMARY KEY AUTO_INCREMENT,
    id_dispositivo INT,
    fecha DATE,
    total_litros DECIMAL(10, 2),
    precio_por_litro DECIMAL(10, 4),
    gasto_estimado DECIMAL(10, 2),
    FOREIGN KEY (id_dispositivo) REFERENCES Dispositivos(id_dispositivo)
);

CREATE TABLE Tarifas (
    id_tarifa INT PRIMARY KEY AUTO_INCREMENT,
    id_usuario INT,
    precio_por_litro DECIMAL(10, 4),
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario)
);
