CREATE TABLE IF NOT EXISTS CITATION (
    id INT auto_increment primary key,
    texte varchar(255) not null
);

CREATE TABLE IF NOT EXISTS ADMIN(
    id INT auto_increment primary key,
    email varchar(255) not null,
    mdp varchar(255) not null
);