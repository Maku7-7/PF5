create database bd;
use bd;
create table usuario (
    id int auto_increment primary key,
    usuario varchar(50) not null,
    contra varchar(255) not null,
    rol enum('admin', 'usuario') not null
);

create table respuestas_encuesta (
    id int auto_increment primary key,
    usuario_id int not null,
    genero varchar(20) not null,
    horas_apps_general decimal(4, 2) not null,
    horas_apps_productivas decimal(4, 2) not null,
    horas_apps_no_productivas decimal(4, 2) not null,
    horas_movil_grupo_edad decimal(4, 2) not null,
    edad varchar(30),
    FOREIGN KEY (usuario_id) REFERENCES usuario(id)
    on delete cascade 
	on update cascade
);