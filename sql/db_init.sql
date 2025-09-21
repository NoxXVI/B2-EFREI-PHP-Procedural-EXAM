CREATE DATABASE IF NOT EXISTS RPGGameDB;
USE RPGGameDB;

create table class
(
    id   int auto_increment
        primary key,
    name varchar(50) not null
);

create table player
(
    id       int auto_increment
        primary key,
    username varchar(50)   not null,
    XP       int default 0 not null,
    PV       int           not null,
    ATK      int           not null,
    class_id int           null,
    constraint player_class___fk
        foreign key (class_id) references class (id)
);



