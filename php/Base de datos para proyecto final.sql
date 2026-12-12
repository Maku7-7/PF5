create database bd
character set utf8mb4
collate utf8mb4_unicode_ci;

use bd;

create table usuario (
    id int auto_increment primary key,
    usuario varchar(50) not null unique,
    contra varchar(255) not null,
    rol varchar(20) not null default 'encuestado'
) engine=innodb;

create table aplicaciones (
    id_app int auto_increment primary key,
    nombre varchar(100) not null,
    categoria varchar(50) not null,
    desarrollador varchar(100) null,
    fecha_registro timestamp default current_timestamp
) engine=innodb;

create table respuestas_encuesta (
    id_respuesta int auto_increment primary key,
    id_usuario int not null,
    id_app int not null,
    edad int not null,
    genero varchar(30) not null,
    horas_diarias decimal(4,2) not null,
    fecha_respuesta timestamp default current_timestamp,

    constraint fk_usuario_encuesta
        foreign key (id_usuario) references usuario(id)
        on delete cascade
        on update cascade,
    constraint fk_app_encuesta
        foreign key (id_app) references aplicaciones(id_app)
        on delete cascade
        on update cascade
) engine=innodb;

create table reportes (
    id int auto_increment primary key,
    usuario_id int not null,
    horas_apps_general decimal(4,2) not null,
    horas_apps_productivas decimal(4,2) not null,
    horas_apps_no_productivas decimal(4,2) not null,
    horas_movil_grupo_edad decimal(4,2) not null,
    grupo_edad varchar(30),
    constraint fk_usuario_reporte
        foreign key (usuario_id) references usuario(id)
) engine=innodb;

insert into aplicaciones (nombre, categoria, desarrollador) values
('WhatsApp', 'No productiva', 'Meta'),
('TikTok', 'No productiva', 'ByteDance'),
('Google Classroom', 'Productiva', 'Google'),
('Duolingo', 'Productiva', 'Duolingo');

select * from respuestas_encuesta;

select u.usuario, a.nombre as aplicacion, r.edad,
r.genero, r.horas_diarias, r.fecha_respuesta from respuestas_encuesta r
inner join usuario u on r.id_usuario = u.id
inner join aplicaciones a on r.id_app = a.id_app;

select * from usuario;
select * from reportes;
select * from respuestas_encuesta;
select * from aplicaciones;

USE bd;
INSERT INTO usuario (usuario, contra, rol)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
SELECT * FROM usuario;