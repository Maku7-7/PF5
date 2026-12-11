create database bd;
use bd;
create table usuario (
    id int auto_increment primary key,
    usuario varchar(50) not null,
    contra varchar(255) not null
);
create table Reportes (
    id int auto_increment primary key,
    usuario_id int not null,
    horas_apps_general decimal(4, 2) not null,
    horas_apps_productivas decimal(4, 2) not null,
    horas_apps_no_productivas decimal(4, 2) not null,
    horas_movil_grupo_edad decimal(4, 2) not null,
    grupo_edad varchar(30) ,
    FOREIGN KEY (usuario_id) REFERENCES usuario(id)
);