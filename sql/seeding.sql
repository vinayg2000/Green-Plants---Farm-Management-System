CREATE TABLE seeding (
    id int(11) PRIMARY KEY NOT NULL,
    year DATE,
    season VARCHAR (255),
    acres INT (10),
    crops VARCHAR(255),
    sprice INTEGER(10),
    fertilizer VARCHAR(255),
    fprice INTEGER (255),
    pesticide VARCHAR(255),
    pestprice INTEGER (255)
);