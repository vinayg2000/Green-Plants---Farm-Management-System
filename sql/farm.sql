CREATE TABLE farmer (
    user_id int(11) PRIMARY KEY AUTO_INCREMENT NOT NULL ,
    fname VARCHAR(255) NOT NULL ,
    lname VARCHAR(255) NOT NULL ,
    gender VARCHAR(255) NOT NULL ,
    age INTEGER NOT NULL ,
    phone INTEGER(10) NOT NULL ,
    street VARCHAR(255) NOT NULL ,
    city VARCHAR(255) NOT NULL  ,
    pincode INTEGER(10) NOT NULL ,
    state VARCHAR (255) NOT NULL ,
    country VARCHAR(255) NOT NULL 
);


CREATE TABLE land (
    id int(11) PRIMARY KEY AUTO_INCREMENT  NOT NULL ,
    farmername VARCHAR(255) NOT  NULL,
    land_own INTEGER(10) NOT NULL,
    district VARCHAR(255) NOT NULL ,
    taluk VARCHAR(255) NOT NULL ,
    zip INTEGER(10) NOT NULL ,
    state VARCHAR(255) NOT NULL 
);
CREATE TABLE seeding (
    id int(11) PRIMARY KEY AUTO_INCREMENT NOT NULL,
    year DATE NOT NULL,
    season VARCHAR (255) NOT NULL ,
    acres INT (10) NOT NULL ,
    crops VARCHAR(255) NOT NULL ,
    sprice INTEGER(10) NOT NULL ,
    fertilizer VARCHAR(255) NOT NULL ,
    fprice INTEGER (255) NOT NULL ,
    pesticide VARCHAR(255) NOT NULL ,
    pestprice INTEGER (255) NOT NULL 
);
CREATE TABLE logs (
    user_id int(11) PRIMARY KEY AUTO_INCREMENT NOT NULL ,
    username VARCHAR(255) NOT NULL ,
    email VARCHAR(255) NOT NULL ,
    pass VARCHAR(255) NOT NULL 
);



